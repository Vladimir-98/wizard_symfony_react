import {
    setConditions,
    updateCondition,
    addConditionKey,
    updateMainErrors,
    clearErrorsByKey,
    setConditionKeys,
    updateErrorsByKey,
    removeConditionKey,
} from "../reducers/wizardConditionReducer";

import {v4 as uuid} from "uuid";
import useWizardAxios from "../utils/useWizardAxios";
import CondService from "../services/conditionService";
import {setCurrentStep} from "../reducers/wizardReducer";

const {editOrCreateConditions, removeCondition} = useWizardAxios();

import {TYPE_GROUP_COND, TYPE_CONDITION} from "../constants/conditionTypes";

export const addNewConditionAction = (type, parentId = null) => (dispatch, getState) => {

    const key = uuid().slice(0, 8);
    const {conditions} = getState().conditions;

    const condService = new CondService(getState().settings);
    condService.setNewCondition(type, parentId);

    const newConditions = {...conditions, [key]: condService.condition};

    if (parentId) {
        newConditions[parentId] = {
            ...newConditions[parentId],
            conditions: [...newConditions[parentId].conditions, key]
        }
        dispatch(clearErrorsByKey(parentId, TYPE_CONDITION));
    } else {
        dispatch(addConditionKey(key))
    }

    dispatch(setConditions(newConditions))
};

export const updateConditionAction = (key, typeField, valueField) => (dispatch, getState) => {

    const settings = getState().settings;
    const {conditions} = getState().conditions;

    const condition = conditions[key];

    const condService = new CondService(settings, condition);
    condService.updateConditionFields(typeField, valueField);

    dispatch(updateCondition(key, condService.condition));
    dispatch(clearErrorsByKey(key, typeField));
};

export const editOrCreateConditionsAction = () => async (dispatch, getState) => {

    const {currentStep} = getState().wizard;
    const {conditions: oldConditions, conditionKeys} = getState().conditions;

    const conditionsData = conditionKeys.map(key => {
        return CondService.buildConditionsTree(key, oldConditions);
    });

    const {id} = getState().wizardForm;

    const {
        status,
        details = [],
        conditions = []
    } = await editOrCreateConditions(id, conditionsData);

    if (details && details.length > 0) {
        const {errorsByKey, mainErrors} = CondService.getDetailErrors(details, conditionsData);

        dispatch(updateMainErrors(mainErrors));
        dispatch(updateErrorsByKey(errorsByKey));
    }

    if (!status) return;

    dispatch(updateMainErrors([]));
    dispatch(setConditionsAction(conditions))
    dispatch(setCurrentStep(currentStep + 1));
};

export const deleteConditionAction = (key) => async (dispatch, getState) => {

    const {conditions} = getState().conditions;

    const condition = conditions[key];

    if (!condition) return;

    const id = condition.id;

    if (id) {
        const {status} = await removeCondition(id);

        if (!status) return;
    }

    const newConditions = CondService.deleteConditionBranch(key, conditions);
    dispatch(setConditions(newConditions));
    dispatch(removeConditionKey(key))
}

export const setConditionsAction = (conditions) => (dispatch) => {

    if (!conditions || conditions.length === 0) {
        dispatch(addNewConditionAction(TYPE_GROUP_COND));
        return;
    }

    const {newConditions, conditionKeys} = CondService.flattenConditionsTree(conditions);

    dispatch(setConditions(newConditions));
    dispatch(setConditionKeys(conditionKeys));
}
