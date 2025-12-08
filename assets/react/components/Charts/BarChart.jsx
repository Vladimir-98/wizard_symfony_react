import { useMemo } from "react";
import ReactECharts from "echarts-for-react";

export default function BarChart({data = [], isPercent = false, title = 'Столбцы'}) {

    const source = data;
    const percent = isPercent ? '%' : '';

    const option = useMemo(() => ({
        title: {text: title, left: 'center'},
        tooltip: {
            trigger: 'axis',
            axisPointer: { type: 'shadow' },
            formatter: params => {
                const p = params[0];
                return `${p.data?.chartName}: ${p.data?.chartSelect}${percent}`;
            }
        },

        dataset: [
            {
                dimensions: ['chartName', 'chartSelect'],
                source
            },
            {
                transform: {
                    type: 'sort',
                    config: { dimension: 'chartSelect', order: 'desc' }
                }
            }
        ],

        xAxis: {
            type: 'category',
            axisLabel: { interval: 0, rotate: 30 }
        },

        yAxis: {
            axisLabel: {
                formatter: value => `${value}${percent}`
            }
        },

        series: {
            type: 'bar',
            encode: { x: 'chartName', y: 'chartSelect' },
            datasetIndex: 1,
            label: {
                show: true,
                formatter: params =>
                    `${params.data?.chartSelect}${percent}`
            }
        }
    }), [data, isPercent]);

    return data.length > 0
        ? <ReactECharts option={option} style={{ height: 400 }} />
        : null;
}
