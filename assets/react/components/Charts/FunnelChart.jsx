import {useMemo} from "react";

import ReactECharts from "echarts-for-react";

export default function FunnelChart(props) {

    const {data = [], isPercent = false, title = 'Воронка'} = props;

    const titles = data.map(d => d?.chartName)
    const maxValue = Math.max(...data.map(d => d?.chartSelect));
    const newData = data.map(d => ({value: d?.chartSelect, name: d?.chartName}));
    const percent = isPercent ? '%' : '';

    const option = useMemo(() => ({
        title: {text: title},
        tooltip: {
            trigger: "item",
            formatter: `{b}: {c}${percent}`
        },
        legend: {data: titles},
        series: [
            {
                max: maxValue,
                data: newData,
                name: "Этапы",
                type: "funnel",
                left: "10%",
                top: 60,
                bottom: 60,
                width: "80%",
                min: 0,
                minSize: "0%",
                maxSize: "100%",
                sort: "descending",
                gap: 2,
                label: {
                    show: true,
                    position: "inside",
                },
            },
        ],
    }), [data]);

    return data.length > 0 ? <ReactECharts option={option} style={{height: 400}}/> : null;
}
