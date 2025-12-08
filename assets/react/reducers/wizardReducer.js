const SET_CURRENT_STEP = 'SET_CURRENT_STEP';

const initialState = {
    currentStep: 0,
    steps: [
        {title: 'Детали'},
        {title: 'Условия'},
        {title: 'Диаграмма'},
    ]
};

const wizardReducer = (state = initialState, action) => {

    switch (action.type) {

        case SET_CURRENT_STEP: {
            const {currentStep} = action;
            return {...state, currentStep};
        }

        default:
            return state;
    }
};

export const setCurrentStep = (currentStep = 0) => ({
    type: SET_CURRENT_STEP,
    currentStep
});

export default wizardReducer;
