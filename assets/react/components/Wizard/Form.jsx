import {useEffect, useCallback} from "react";
import {useDispatch, useSelector} from "react-redux";

import Input from "../Form/Input";
import Select from "../Form/Select";
import TextArea from "../Form/TextArea";
import PrevNextButtons from "./PrevNextButtons";

import {
    setWizardAction,
    submitFormAction,
    updateFieldValueAction
} from "../../actions/wizardActions";

import {WIZARD_DESCRIPTION, WIZARD_ENTITY, WIZARD_NAME} from "../../constants/wizardTypes";

const Form = (({wizardId}) => {
        const dispatch = useDispatch();
        const {choices, name, description, entity} = useSelector(state => state.wizardForm);

        useEffect(() => {
            dispatch(setWizardAction(wizardId))
        }, []);

        /** Update Field Value */
        const onChange = useCallback((fieldType, value) => {
            dispatch(updateFieldValueAction(fieldType, value));
        }, []);

        /** Update Or Create Wizard */
        const handleSubmit = useCallback(async () => {
            dispatch(submitFormAction())
        }, [])

        return (
            <>
                <Input
                    onChange={(val) => onChange(WIZARD_NAME, val)}
                    required={true}
                    value={name.value}
                    errors={name.errors}
                    type={name.type}
                    label={'Название'}
                />

                <Select
                    onChange={(val) => onChange(WIZARD_ENTITY, val)}
                    choices={choices}
                    required={true}
                    value={entity.value}
                    errors={entity.errors}
                    type={entity.type}
                    label={'Модель'}
                />

                <TextArea
                    onChange={(val) => onChange(WIZARD_DESCRIPTION, val)}
                    value={description.value}
                    errors={description.errors}
                    type={description.type}
                    label={'Описание'}
                />
                <PrevNextButtons handleSubmit={handleSubmit}/>
            </>
        );
    }
);

export default Form;
