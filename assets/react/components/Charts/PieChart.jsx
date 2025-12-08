import {useMemo} from "react";

import ReactECharts from "echarts-for-react";

export default function PieChart(props) {

    const {data = [], isPercent = false, title = 'Пирог'} = props;

    const percent = isPercent ? '%' : '';

    const option = useMemo(() => ({
        title: {text: title, left: 'center'},
        tooltip: {
            trigger: "item",
            formatter: `{b}: {c}${percent}`
        },
        legend: {orient: 'vertical', left: 'left'},
        series: [{
            type: 'pie',
            radius: '70%',
            data: data.map(d => ({value: d?.chartSelect, name: d?.chartName})),
            emphasis: {
                itemStyle: {
                    shadowBlur: 10,
                    shadowOffsetX: 0,
                    shadowColor: 'rgba(0, 0, 0, 0.5)'
                }
            }
        }]
    }), [data]);

    return data.length > 0 ? <ReactECharts option={option} style={{height: 400}}/> : null;
}
