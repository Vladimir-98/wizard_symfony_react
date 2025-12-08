import {memo} from "react";
import {useSelector} from "react-redux";

import MainAlert from "./MainAlert";
import Select from "../Form/Select";
import ConditionField from "./ConditionField";
import ButtonNewCondition from "./ButtonNewCondition";

import CondService from "../../services/conditionService";

import {
    TYPE_COND,
    TYPE_FIELD,
    TYPE_VALUE,
    TYPE_OPERATOR,
    TYPE_GROUP_COND, TYPE_LOGIC
} from "../../constants/conditionTypes";
import {Trash, Trash2Fill} from "react-bootstrap-icons";

const Condition = (props) => {

    const {
        conditionKey: key,
        handleAddCondition,
        handleOnChangeValue,
        handleDeleteCondition,
    } = props;

    const settings = useSelector(states => states.settings);
    const condition = useSelector(state => state.conditions.conditions[key]);
    const errorsByKey = useSelector(state => state.conditions.errorsByKey[key]);

    if (!condition) return null;

    const fieldErrors = errorsByKey?.field ?? [];
    const valueErrors = errorsByKey?.value ?? [];
    const logicErrors = errorsByKey?.logic ?? [];
    const operatorErrors = errorsByKey?.operator ?? [];
    const conditionErrors = errorsByKey?.condition ?? [];

    const condService = new CondService(settings, condition);

    const {id, parentId, field, operator, value, type, logic, conditions: children} = condition;

    return (
        <div className={`wizard__conditions ${type ?? ''}`}>

            {conditionErrors?.length > 0 && <MainAlert errors={conditionErrors}/>}

            {/*Fields*/}
            {!condService.isGroup && (
                <div className="wizard__condition-group">
                    <ConditionField
                        type={TYPE_FIELD}
                        value={field}
                        errors={fieldErrors}
                        choices={condService.fieldChoices}
                        fieldKey={key}
                        onChange={(val) => handleOnChangeValue(key, TYPE_FIELD, val)}
                    />

                    {condService.isShowOperator && (
                        <>
                            <ConditionField
                                type={TYPE_OPERATOR}
                                value={operator}
                                fieldKey={key}
                                errors={operatorErrors}
                                choices={condService.operatorChoices}
                                onChange={(val) => handleOnChangeValue(key, TYPE_OPERATOR, val)}
                            />

                            {condService.isShowValue && (
                                <ConditionField
                                    type={TYPE_VALUE}
                                    mode={condService.mode}
                                    value={value}
                                    errors={valueErrors}
                                    valueType={condService.valueType}
                                    choices={condService.valueChoices}
                                    fieldKey={key}
                                    onChange={(val) => handleOnChangeValue(key, TYPE_VALUE, val)}
                                />
                            )}

                        </>
                    )}

                    <span className="trash" onClick={() => handleDeleteCondition(key)}>
                        <Trash2Fill/>
                    </span>

                </div>
            )}

            {/*Children*/}
            {children?.map(key => (
                <Condition
                    key={key}
                    conditionKey={key}
                    handleAddCondition={handleAddCondition}
                    handleOnChangeValue={handleOnChangeValue}
                    handleDeleteCondition={handleDeleteCondition}
                />
            ))}

            {/*For groups*/}
            {condService.isGroup && (
                <div className="wizard__condition-buttons">
                    <ButtonNewCondition
                        name={'группа'}
                        onClick={() => handleAddCondition(TYPE_GROUP_COND, key)}
                    />

                    <ButtonNewCondition
                        name={'условие'}
                        onClick={() => handleAddCondition(TYPE_COND, key)}
                    />

                    {parentId !== null && (
                        <ButtonNewCondition
                            classes={'danger'}
                            name={'удалить'}
                            onClick={() => handleDeleteCondition(key)}
                        />
                    )}

                    <div className="wizard__condition-buttons-select">
                        <Select
                            id={key}
                            key={key}
                            choices={condService.logicChoices}
                            value={logic}
                            errors={logicErrors}
                            onChange={(val) => handleOnChangeValue(key, TYPE_LOGIC, val)}
                        />
                    </div>
                </div>
            )}

        </div>
    );
};

export default memo(Condition);
