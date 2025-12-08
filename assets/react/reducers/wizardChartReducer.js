const SET_CHART_DATA = "SET_CHART_DATA";
const UPDATE_CHART_TYPE = "UPDATE_CHART_TYPE";

const initialState = {
    data: '',
    chartType: '',
    isPercent: false,
};

export const wizardChartReducer = (state = initialState, action) => {

    switch (action.type) {

        case SET_CHART_DATA :
            const {data, chartType, isPercent} = action;
            return {...state, data, chartType, isPercent}

        case UPDATE_CHART_TYPE :
            return {...state, chartType: action.chartType}

        default:
            return state;
    }
};

export const setChartData = (data, chartType, isPercent) => ({
    type: SET_CHART_DATA,
    data,
    chartType,
    isPercent
})

export const updateChartType = (chartType) => ({type: UPDATE_CHART_TYPE, chartType})

export default wizardChartReducer;
