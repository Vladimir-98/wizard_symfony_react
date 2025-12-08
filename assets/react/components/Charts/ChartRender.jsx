import {CHART_BAR, CHART_FUNNEL, CHART_PIE} from "../../constants/chartTypes";
import BarChart from "./BarChart";
import PieChart from "./PieChart";
import FunnelChart from "./FunnelChart";

const ChartRender = ({data, type, isPercent, title}) => {

    switch (type) {
        case CHART_BAR:
            return <BarChart isPercent={isPercent} data={data} title={title}/>;

        case CHART_PIE:
            return <PieChart isPercent={isPercent} data={data} title={title}/>;

        case CHART_FUNNEL:
            return <FunnelChart isPercent={isPercent} data={data} title={title}/>;

        default:
            return null;
    }
};

export default ChartRender;