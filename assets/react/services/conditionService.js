import {v4 as uuid} from "uuid";

import {
    TYPE_FIELD,
    TYPE_NUMBER,
    RELATIVE_DAYS,
    TYPE_DISTINCT,
    TYPE_GROUP_BY,
    TYPE_CHART_NAME,
    TYPE_GROUP_COND,
    OPERATOR_BETWEEN,
    TYPE_CHART_SELECT,
    IS_NOT_SHOW_VALUE, TYPE_CONDITION,
} from "../constants/conditionTypes";

export default class CondService {

    constructor(settings, condition = {}) {
        this.settings = settings;
        this.condition = {...condition};
    }

    get _fieldType() {
        const {condition, settings} = this;

        if (condition.type === TYPE_CHART_SELECT) {
            return TYPE_CHART_SELECT;
        }

        return settings?.fields.find(f => Number(f.id) === Number(condition.field))?.type ?? null;
    }

    get valueType() {

        if (this.condition.operator === RELATIVE_DAYS) {
            return TYPE_NUMBER;
        }

        return this._fieldType;
    }

    get logicChoices() {

        if (this.condition?.type !== TYPE_GROUP_COND) {
            return [];
        }

        return this.settings?.logics.map(g => ({value: g.value, text: g.label}));
    }

    get fieldChoices() {

        if ([TYPE_DISTINCT, TYPE_GROUP_COND].includes(this.condition?.type)) {
            return [];
        }

        return this.settings?.fields.map(f => ({value: f.id, text: f.label}));
    }

    get operatorChoices() {

        if ([TYPE_DISTINCT, TYPE_GROUP_COND, TYPE_GROUP_BY, TYPE_CHART_NAME].includes(this.condition?.type)) {
            return [];
        }

        return this.settings?.operators
            .filter(op => op.type === this._fieldType)
            .map(op => ({value: op.value, text: op.label}));
    }

    get valueChoices() {

        if (!this.operatorChoices) {
            return [];
        }

        return this.settings?.values
            .filter(v => v.type === this._fieldType)
            .map(v => ({value: v.value, text: v.label}));
    }

    get mode() {
        return this.condition.operator === OPERATOR_BETWEEN ? 'range' : 'single';
    }

    get isShowOperator() {
        return ![TYPE_GROUP_BY, TYPE_CHART_NAME].includes(this.condition.type);
    }

    get isShowValue() {
        return !IS_NOT_SHOW_VALUE.includes(this.condition.operator);
    }

    get isGroup() {
        return this.condition.type === TYPE_GROUP_COND;
    };

    setNewCondition(type, parentId) {
        this.condition.id = null;
        this.condition.type = type;
        this.condition.conditions = [];
        this.condition.parentId = parentId;
        this.condition.field = this.settings.fields[0]?.id ?? null;
        this.condition.logic = this.logicChoices[0]?.value ?? null;
        this.condition.operator = this.operatorChoices[0]?.value ?? null;
        this.condition.value = this.valueChoices[0]?.value ?? null;
    }

    updateConditionFields(typeField, valueField) {
        if (typeField === TYPE_FIELD) {
            this.condition.field = valueField;
            this.condition.operator = this.operatorChoices[0]?.value ?? null;
            this.condition.value = this.valueChoices[0]?.value ?? null;
        } else {
            this.condition[typeField] = valueField;
        }
    }

    static buildConditionsTree(key, conditions) {
        const condition = conditions[key];

        if (!condition) return null;

        return {
            key: key,
            id: condition.id,
            type: condition.type,
            field: condition.field,
            value: condition.value,
            logic: condition.logic,
            operator: condition.operator,
            conditions: condition.conditions.map(childKey => this.buildConditionsTree(childKey, conditions))
        };
    }

    static getDetailErrors(details, conditionsData) {

        const errorsByKey = {};
        const mainErrors = [];

        for (const {field, message} of details) {
            const {indexes, fieldName} = this._parseConditionPath(field);
            const key = this._getNestedConditionKey(conditionsData, indexes);

            if (!key) {
                mainErrors.push(message);
                continue;
            }

            errorsByKey[key] ??= {};
            errorsByKey[key][fieldName] ??= [];
            errorsByKey[key][fieldName].push(message);
        }

        return {errorsByKey, mainErrors};
    }

    static _getNestedConditionKey(conditions, indexes) {
        let current = {conditions};

        for (const index of indexes) {
            if (!current.conditions || !current.conditions[index]) {
                return null;
            }

            current = current.conditions[index];
        }

        return current.key ?? null;
    }

    static _parseConditionPath(path) {
        const parts = path.split(".");
        const indexes = [];
        let fieldName = null;

        parts.forEach(part => {
            const match = part.match(/(\w+)(?:\[(\d+)\])?/);

            if (!match) return;

            const [, key, index] = match;

            if (index !== undefined) {
                indexes.push(Number(index));
            } else {
                fieldName = key;
            }
        });

        return {indexes, fieldName: fieldName ? fieldName : TYPE_CONDITION};
    }

    static flattenConditionsTree(conditions) {
        const newConditions = {};
        const conditionKeys = [];

        const traverse = (condition, parentId = null) => {
            const key = uuid().slice(0, 8);

            newConditions[key] = {...condition, parentId};

            if (parentId) {
                newConditions[parentId].conditions.push(key)
            } else {
                conditionKeys.push(key);
            }

            if (condition.conditions.length > 0) {
                newConditions[key].conditions = [];
                condition.conditions.forEach(childCondition => {
                    traverse(childCondition, key)
                })
            }
        };

        conditions.forEach(condition => traverse(condition));

        return {newConditions, conditionKeys};
    };

    static deleteConditionBranch(key, conditions) {

        const condition = conditions[key];

        if (!condition) return;

        let newConditions = {...conditions};

        condition.conditions.forEach(childKey => {
            newConditions = this.deleteConditionBranch(childKey, newConditions);
        });

        if (condition.parentId && newConditions[condition.parentId]) {
            const parent = {...newConditions[condition.parentId]};
            parent.conditions = parent.conditions.filter(k => k !== key);
            newConditions[condition.parentId] = parent;
        }

        delete newConditions[key];
        return newConditions;
    }
}
