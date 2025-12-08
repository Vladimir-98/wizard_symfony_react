const Button = (props) => {
    const {id, type, name, label, classes, disabled} = props;

    return (
        <button
            type={type || 'button'}
            id={id}
            name={name}
            disabled={disabled}
            className={classes}
        >
            {label}
        </button>
    );
};

export default Button;
