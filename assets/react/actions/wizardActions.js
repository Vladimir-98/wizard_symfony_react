import useWizardAxios from "../utils/useWizardAxios";
import {setCurrentStep} from "../reducers/wizardReducer";
import {setSettings} from "../reducers/wizardSettingsReducer";
import {setConditionsAction} from "./wizardConditionActions";
import {setId, setWizard, updateFieldError, updateFieldValue} from "../reducers/wizardFormReducer";

const {getWizard, editOrCreateWizard, getSettings} = useWizardAxios();

export const setWizardAction = (wizardId) => async (dispatch, getState) => {

    const {id} = getState().wizardForm;

    if (id) return;

    const response = await getWizard(wizardId)

    const {wizard, status = false, choices = false} = response;

    if (!status) return;

    dispatch(setWizard(wizard, choices))
}

export const updateFieldValueAction = (fieldType, value) => (dispatch) => {
    dispatch(updateFieldValue(fieldType, value, []));
}

export const submitFormAction = () => async (dispatch, getState) => {

    const {id: wizardId, entity, name, description} = getState().wizardForm;

    const wizard = {
        name: name.value,
        entity: entity.value,
        description: description.value
    };

    const {id = null, status = false, details = []} = await editOrCreateWizard(wizardId, wizard);

    if (details.length > 0) {
        details.map(({field, message}) => {
            dispatch(updateFieldError(field, [message]))
        });
        return;
    }

    if (!status && !id) return;

    dispatch(setId(id))
    dispatch(setCurrentStepAction(true));
    window.history.replaceState(null, '', `/wizard/edit/${id}`);

    const {status: statusSettings, settings, conditions} = await getSettings(id);

    if (!statusSettings) return;

    dispatch(setSettings(settings));
    dispatch(setConditionsAction(conditions));
}

export const setCurrentStepAction = (step = true) => (dispatch, getState) => {
    const {currentStep} = getState().wizard;

    dispatch(setCurrentStep(step ? currentStep + 1 : currentStep - 1));
}
