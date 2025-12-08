const SET_CONDITIONS = "SET_CONDITIONS";
const UPDATE_CONDITION = "UPDATE_CONDITION";
const ADD_CONDITION_KEY = "ADD_CONDITION_KEY";
const SET_CONDITION_KEYS = "SET_CONDITION_KEYS";
const UPDATE_MAIN_ERRORS = "UPDATE_MAIN_ERRORS";
const CLEAR_ERRORS_BY_KEY = "CLEAR_ERRORS_BY_KEY";
const UPDATE_ERRORS_BY_KEY = "UPDATE_ERRORS_BY_KEY";
const REMOVE_CONDITION_KEY = "REMOVE_CONDITION_KEY";

const initialState = {
    conditions: {},
    mainErrors: [],
    errorsByKey: {},
    conditionKeys: [],
};

export const wizardConditionReducer = (state = initialState, action) => {
    switch (action.type) {

        case ADD_CONDITION_KEY: {
            return {
                ...state,
                conditionKeys: [...state.conditionKeys, action.key]
            };
        }

        case REMOVE_CONDITION_KEY: {
            return {
                ...state,
                conditionKeys: state.conditionKeys.filter(k => k !== action.key)
            };
        }

        case SET_CONDITION_KEYS: {
            return {
                ...state,
                conditionKeys: action.conditionKeys
            };
        }

        case SET_CONDITIONS: {
            return {
                ...state,
                conditions: action.conditions
            };
        }

        case UPDATE_CONDITION: {
            const {key, condition} = action;

            return {
                ...state,
                conditions: {
                    ...state.conditions,
                    [key]: condition
                }
            };
        }

        case UPDATE_MAIN_ERRORS: {
            return {
                ...state,
                mainErrors: action.mainErrors
            };
        }

        case UPDATE_ERRORS_BY_KEY: {
            return {
                ...state,
                errorsByKey: action.errorsByKey
            };
        }

        case CLEAR_ERRORS_BY_KEY: {

            const {key, fieldName} = action;

            const newErrorByKey = state.errorsByKey?.[key];
            if (!newErrorByKey) return state;

            return {
                ...state,
                errorsByKey: {
                    ...state.errorsByKey,
                    [key]: {...newErrorByKey, [fieldName]: []}
                }
            };
        }

        default:
            return state;
    }
};

export const addConditionKey = (key) => ({type: ADD_CONDITION_KEY, key});
export const removeConditionKey = (key) => ({type: REMOVE_CONDITION_KEY, key});
export const setConditions = (conditions) => ({type: SET_CONDITIONS, conditions});
export const updateCondition = (key, condition) => ({type: UPDATE_CONDITION, key, condition});
export const updateMainErrors = (mainErrors) => ({type: UPDATE_MAIN_ERRORS, mainErrors});
export const updateErrorsByKey = (errorsByKey) => ({type: UPDATE_ERRORS_BY_KEY, errorsByKey});
export const setConditionKeys = (conditionKeys) => ({type: SET_CONDITION_KEYS, conditionKeys});
export const clearErrorsByKey = (key, fieldName = null) => ({type: CLEAR_ERRORS_BY_KEY, key, fieldName});

export default wizardConditionReducer;
