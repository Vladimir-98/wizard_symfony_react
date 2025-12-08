const SET_SETTINGS = "SET_SETTINGS";

const initialState = {
    types: [],
    fields: [],
    groups: [],
    values: [],
    operators: [],
};

export const wizardSettingsReducer = (state = initialState, action) => {

    switch (action.type) {

        case SET_SETTINGS: {
            return {...state, ...action.settings};
        }

        default:
            return state;
    }
};

export const setSettings = (settings) => ({type: SET_SETTINGS, settings});

export default wizardSettingsReducer;
