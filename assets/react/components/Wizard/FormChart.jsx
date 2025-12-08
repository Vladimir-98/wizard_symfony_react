import {useCallback, useEffect} from "react";
import {useDispatch, useSelector} from "react-redux";

import PrevNextButtons from "./PrevNextButtons";
import barImg from '../../../images/wizard/bar.webp';
import pieImg from '../../../images/wizard/pie.webp';
import funnelImg from '../../../images/wizard/funnel.webp';

import {setCurrentStepAction} from "../../actions/wizardActions";
import {CHART_BAR, CHART_FUNNEL, CHART_PIE} from "../../constants/chartTypes";
import {getChartDataAction, updateChartTypeAction} from "../../actions/wizardChartActions";
import ChartRender from "../Charts/ChartRender";

const FormChart = () => {
    const dispatch = useDispatch();
    const chart = useSelector(state => state.chart);

    const {data, chartType, isPercent, title} = chart;

    /** Get Chart Data */
    useEffect(() => {
        dispatch(getChartDataAction())
    }, [])

    /** Prev Step */
    const handlePrevStep = useCallback(() => {
        dispatch(setCurrentStepAction(false))
    }, [])

    const handleOnClick = useCallback((type) => {
        dispatch(updateChartTypeAction(type));
    }, [chart])

    const isBar = chartType === CHART_BAR;
    const isPie = chartType === CHART_PIE;
    const isFunnel = chartType === CHART_FUNNEL;

    return (
        <>
            <div className="wizard__chart">
                <div className="row justify-content-center wizard__chart-lists">
                    <div
                        className={`col-md-3 wizard__chart-list${isBar ? ' active' : ''}`}
                        onClick={() => handleOnClick(CHART_BAR)}>
                        <img src={barImg} alt="Bar chart" className="img-fluid"/>
                    </div>
                    <div
                        className={`col-md-3 wizard__chart-list${isPie ? ' active' : ''}`}
                        onClick={() => handleOnClick(CHART_PIE)}>
                        <img src={pieImg} alt="Pie chart" className="img-fluid"/>
                    </div>
                    <div
                        className={`col-md-3 wizard__chart-list${isFunnel ? ' active' : ''}`}
                        onClick={() => handleOnClick(CHART_FUNNEL)}>
                        <img src={funnelImg} alt="Funnel chart" className="img-fluid"/>
                    </div>
                </div>

                <ChartRender data={data} type={chartType} isPercent={isPercent} title={title}/>

                <PrevNextButtons handlePrevStep={handlePrevStep}/>
            </div>
        </>
    );
}

export default FormChart;
