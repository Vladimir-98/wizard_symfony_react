import useWizardAxios from "../utils/useWizardAxios";
import {setChartData, updateChartType} from "../reducers/wizardChartReducer";

const {getChartData, editChartType} = useWizardAxios();

export const getChartDataAction = () => async (dispatch, getState) => {
    const {id} = getState().wizardForm;

    const {status = false, chart} = await getChartData(id);

    if (!status) return

    const {type, percent, data} = chart;

    dispatch(setChartData(data, type, percent))
}

export const updateChartTypeAction = (chartType) => async (dispatch, getState) => {
    const {id: wizardId} = getState().wizardForm;

    const {status = false, id} = await editChartType(wizardId, chartType);

    if (!status) return;

    dispatch(updateChartType(chartType));
}
