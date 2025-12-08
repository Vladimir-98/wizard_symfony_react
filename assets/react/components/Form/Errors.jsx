const Errors = ({errors}) => {

    return (
        <div className={'wizard__input-error'}>
            {errors.length > 0
                ? errors.map((e, i) => <span key={i}>{e}</span> ): null
            }
        </div>
    );
}

export default Errors;