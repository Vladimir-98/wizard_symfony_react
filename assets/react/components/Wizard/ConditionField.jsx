import Input from "../Form/Input";
import Select from "../Form/Select";
import InputDate from "../Form/InputDate";
import {TYPE_BOOLEAN, TYPE_CHART_SELECT, TYPE_DATE, TYPE_SELECT} from "../../constants/conditionTypes";

const ConditionField = (props) => {
    const {value, valueType = 'select', errors, type, onChange, choices, fieldKey, mode} = props;

    const renderFieldValue = () => {
        const props = {
            flexColumn: true,
            type: valueType,
            value,
            errors,
            onChange,
            choices
        };

        switch (valueType) {
            case TYPE_SELECT:
            case TYPE_BOOLEAN:
            case TYPE_CHART_SELECT:
                return <Select key={`${type}_${fieldKey}`} {...props} />;
            case TYPE_DATE:
                return <InputDate mode={mode} key={`${type}_${fieldKey}`} {...props} />;
            default:
                return <Input key={`${type}_${fieldKey}`} {...props} />;
        }
    };

    return renderFieldValue();
};

export default ConditionField;
