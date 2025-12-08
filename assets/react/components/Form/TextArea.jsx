import Label from "./Label";
import Errors from "./Errors";
import {v4 as uuid} from "uuid";

const TextArea = (props) => {
    const {
        type, name,
        label, errors, classes,
        required, readOnly, disabled,
        onChange, value, rows = 5,
    } = props;

    const id = `textarea-${uuid().slice(0, 12)}`;

    return (
        <div className={'form-group'}>
            {label && (
                <Label label={label} type={type} id={id} required={required}/>
            )}

            <textarea
                id={id}
                rows={rows}
                name={name}
                readOnly={readOnly}
                disabled={disabled}
                defaultValue={value || ''}
                className={classes || 'form-control'}
                onChange={e => onChange(e.target.value)}
            />

            <Errors errors={errors}/>
        </div>
    );
}

export default TextArea;
