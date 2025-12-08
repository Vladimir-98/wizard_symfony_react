import {useCallback} from "react";
import {useDispatch, useSelector} from "react-redux";

import MainAlert from "./MainAlert";
import Condition from "./Condition";
import PrevNextButtons from "./PrevNextButtons";
import ButtonNewCondition from "./ButtonNewCondition";

import {
    addNewConditionAction,
    updateConditionAction,
    deleteConditionAction,
    editOrCreateConditionsAction
} from "../../actions/wizardConditionActions";

import {setCurrentStepAction} from "../../actions/wizardActions";

import {
    TYPE_GROUP_BY,
    TYPE_GROUP_COND,
    TYPE_CHART_NAME,
    TYPE_CHART_SELECT, TYPE_DISTINCT
} from "../../constants/conditionTypes";

const FormConditions = () => {
    const dispatch = useDispatch();
    const {conditionKeys, conditions, mainErrors} = useSelector(states => states.conditions);

    const distinctKey = conditionKeys?.find(c => conditions[c]?.type === TYPE_DISTINCT) ?? null;
    const chartNameExists = conditionKeys?.some(c => conditions[c]?.type === TYPE_CHART_NAME);
    const chartSelectExists = conditionKeys?.some(c => conditions[c]?.type === TYPE_CHART_SELECT);

    /** Update Or Create Conditions */
    const handleSubmit = useCallback(() => {
        dispatch(editOrCreateConditionsAction());
    }, [])

    /** Prev Button */
    const handlePrevStep = useCallback(() => {
        dispatch(setCurrentStepAction(false))
    }, [])

    /** Add Condition */
    const handleAddCondition = useCallback((type, parentId = null) => {
        dispatch(addNewConditionAction(type, parentId));
    }, []);

    /** Update Condition */
    const handleOnChangeValue = useCallback((conditionKey, fieldKey, value) => {
        dispatch(updateConditionAction(conditionKey, fieldKey, value));
    }, []);

    /** Delete Condition */
    const handleDeleteCondition = useCallback((key) => {
        dispatch(deleteConditionAction(key));
    }, []);

    const renderConditions = (type) => conditionKeys
        .filter(c => type.includes(conditions[c]?.type))
        .map(key => (
            <Condition
                key={key}
                conditionKey={key}
                handleAddCondition={handleAddCondition}
                handleOnChangeValue={handleOnChangeValue}
                handleDeleteCondition={handleDeleteCondition}
            />
        ));

    return (
        <>
            {/*Cond*/}
            <div className={'wizard__content-item'}>
                <div className="title">Условия</div>
                {renderConditions([TYPE_GROUP_COND])}
            </div>

            {/*GroupBy*/}
            <div className={'wizard__content-item'}>
                <div className="title">Группировка</div>
                {renderConditions([TYPE_GROUP_BY])}
                <div className="wizard__condition-buttons">
                    <ButtonNewCondition
                        name="группировка"
                        onClick={() => handleAddCondition(TYPE_GROUP_BY)}
                    />
                </div>
            </div>

            {/*Select*/}
            <div className={'wizard__content-item'}>
                <div className="title">Настройки вывода</div>
                {renderConditions([TYPE_CHART_NAME, TYPE_CHART_SELECT])}

                <div className="wizard__condition-buttons">
                    {!chartNameExists && (
                        <ButtonNewCondition
                            name="название"
                            onClick={() => handleAddCondition(TYPE_CHART_NAME)}
                        />
                    )}
                    {!chartSelectExists && (
                        <ButtonNewCondition
                            name="вывод"
                            onClick={() => handleAddCondition(TYPE_CHART_SELECT)}
                        />
                    )}
                </div>
            </div>

            {/*Distinct*/}
            <div className={'wizard__content-item'}>
                <div className="title">Уникальность</div>
                <div className="wizard__condition-buttons">
                    <ButtonNewCondition
                        classes={distinctKey ? 'danger' : ''}
                        name={!distinctKey ? 'добавить' : 'удалить'}
                        onClick={() => !distinctKey
                            ? handleAddCondition(TYPE_DISTINCT)
                            : handleDeleteCondition(distinctKey)
                        }
                    />
                </div>
            </div>

            {mainErrors.length > 0 && (
                <div className={'mt-3'}>
                    <MainAlert errors={mainErrors}/>
                </div>
            )}

            <PrevNextButtons handlePrevStep={handlePrevStep} handleSubmit={handleSubmit}/>
        </>
    );
};

export default FormConditions;
