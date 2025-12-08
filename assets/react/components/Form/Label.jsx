const Label = ({label, type = '', id, required}) => {

    if (type === 'submit') return null;

    return (
        <div className={`form-label`}>
            <label className={required ? 'required' : ''} htmlFor={id}>
                {label}
            </label>
        </div>
    );
};

export default Label;
