import Label from "./Label";
import Errors from "./Errors";
import {v4 as uuid} from "uuid";

const Input = (props) => {
    const {
        type, name,
        label, errors, classes,
        required, readOnly, disabled,
        onChange, value
    } = props;

    const id = `input-${uuid().slice(0, 12)}`;

    return (
        <div className={'form-group'}>
            {label && (
                <Label label={label} type={type} id={id} required={required}/>
            )}

            {type === 'text' || type === 'number' || type === 'date' ? (
                <input
                    id={id}
                    min={0}
                    type={type}
                    name={name}
                    value={value ?? ''}
                    required={required}
                    readOnly={readOnly}
                    disabled={disabled || false}
                    className={classes || 'form-control'}
                    onChange={(e) => onChange(e.target.value)}
                />

            ) : type === 'hidden' ? (

                <input
                    id={id}
                    type={type}
                    name={name}
                    value={value}
                    className={''}
                />

            ) : null}

            <Errors errors={errors}/>

        </div>
    );
}

export default Input;
