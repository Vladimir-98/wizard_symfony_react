import {useEffect, useRef} from "react";
import {v4 as uuid} from "uuid";

import Label from "./Label";
import Errors from "./Errors";

import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";
import {Russian} from "flatpickr/dist/l10n/ru";

const InputDate = (props) => {
    const {
        label, classes,
        required = false, name, errors = [],
        onChange, value,
        mode = 'single'
    } = props;

    const fp = useRef(null);
    const inputRef = useRef(null);
    const id = `input-data-${uuid().slice(0, 12)}`;

    useEffect(() => {

        fp.current = flatpickr(inputRef.current, {
            mode,
            enableTime: true,
            time_24hr: true,
            locale: Russian,
            altInput: false,
            defaultDate: value || null,
            dateFormat: "Y-m-d H:i",
            onChange: (selectedDates, dateStr) => onChange(dateStr),
        });

        return () => fp.current.destroy();
    }, [mode]);

    useEffect(() => {
        if (fp.current) {
            fp.current.setDate(value || null, false);
        }
    }, [value]);

    return (
        <div className={'form-group'}>
            {label && (
                <Label label={label} type={'text'} id={id} required={required}/>
            )}

            <input
                id={id}
                name={name}
                type={'text'}
                ref={inputRef}
                className={classes || 'form-control'}
            />

            <Errors errors={errors}/>
        </div>
    );
}

export default InputDate;
