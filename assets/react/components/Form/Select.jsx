import Label from "./Label";
import {useEffect, useRef} from "react";
import {v4 as uuid} from "uuid";

import Errors from "./Errors";

import TomSelect from "tom-select";
import "tom-select/dist/css/tom-select.min.css";

const Select = (props) => {
    const {
        label, name,
        value, errors = [], classes,
        choices, multiple, readOnly,
        disabled, onChange, required
    } = props;

    const id = `select-${uuid().slice(0, 12)}`;
    const tomRef = useRef(null);
    const selectRef = useRef(null);

    useEffect(() => {

        if (tomRef.current) tomRef.current.destroy();

        tomRef.current = new TomSelect(selectRef.current, {
            create: false,
            options: choices,
            maxOptions: null,
            allowEmptyOption: false,
            maxItems: multiple ? null : 1,
            onChange: (val) => onChange(val),
            items: Array.isArray(value) && value.length > 0 ? value : [value],
        });

        return () => {
            tomRef.current?.destroy();
            tomRef.current = null;
        };
    }, [choices, value])

    return (
        <div className={'form-group'}>
            {label && (
                <Label label={label} id={id} required={required}/>
            )}

            <select
                id={id}
                name={name}
                ref={selectRef}
                multiple={multiple}
                readOnly={readOnly}
                defaultValue={value || ''}
                className={classes || 'p-0'}
                disabled={disabled || false}
            />

            <Errors errors={errors}/>
        </div>
    );
};

export default Select;
