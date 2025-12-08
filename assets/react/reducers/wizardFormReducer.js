const SET_ID = 'SET_ID';
const SET_WIZARD = 'SET_WIZARD';
const UPDATE_FIELD_VALUE = 'UPDATE_FIELD_VALUE';
const UPDATE_FIELD_ERROR = 'UPDATE_FIELD_ERROR';

import {WIZARD_DESCRIPTION, WIZARD_ENTITY, WIZARD_NAME} from "../constants/wizardTypes";

const initialState = {

    id: null,

    name: {
        value: '',
        errors: [],
        type: 'text'
    },
    description: {
        value: '',
        errors: [],
        type: 'textarea'
    },
    entity: {
        value: '',
        errors: [],
        type: 'choice'
    },

    choices: [],
};

const wizardFormReducer = (state = initialState, action) => {

    switch (action.type) {

        case SET_ID: {
            return {...state, id: action.id};
        }

        case SET_WIZARD: {
            const {wizard, choices} = action;

            return {
                ...state,
                id: wizard.id ?? state.id,

                name: {
                    ...state.name,
                    value: wizard.name
                },

                description: {
                    ...state.description,
                    value: wizard.description
                },

                entity: {
                    ...state.entity,
                    value: wizard.entity
                },

                choices: choices ?? state.choices

            };
        }

        case UPDATE_FIELD_VALUE: {
            const {fieldType, value, errors} = action;

            switch (fieldType) {

                case WIZARD_NAME:
                    return {
                        ...state,
                        name: {
                            ...state.name, value,
                            ...state.errors, errors
                        },
                    };

                case WIZARD_DESCRIPTION:
                    return {
                        ...state,
                        description: {
                            ...state.description, value,
                            ...state.errors, errors
                        },
                    };

                case WIZARD_ENTITY:
                    return {
                        ...state,
                        entity: {
                            ...state.entity, value,
                            ...state.errors, errors
                        },
                    };
                default:
                    return state;
            }
        }

        case UPDATE_FIELD_ERROR: {
            const {fieldType, errors} = action;

            switch (fieldType) {
                case WIZARD_NAME:
                    return {
                        ...state,
                        name: {...state.name, errors},
                    };

                case WIZARD_DESCRIPTION:
                    return {
                        ...state,
                        description: {...state.description, errors},
                    };

                case WIZARD_ENTITY:
                    return {
                        ...state,
                        entity: {...state.entity, errors},
                    };

                default:
                    return state;
            }
        }

        default:
            return state;
    }
};

export const setId = (id) => ({type: SET_ID, id});
export const setWizard = (wizard, choices) => ({type: SET_WIZARD, wizard, choices});
export const updateFieldValue = (fieldType, value, errors) => ({type: UPDATE_FIELD_VALUE, fieldType, value, errors});
export const updateFieldError = (fieldType, errors) => ({type: UPDATE_FIELD_ERROR, fieldType, errors});

export default wizardFormReducer;
