import {memo} from "react";

const PrevNextButtons = ({handlePrevStep, handleSubmit}) => {
    return (
        <>
            <div className="wizard__buttons">
                {handlePrevStep && <div className="wizard__btn" onClick={handlePrevStep}>Назад</div>}
                {handleSubmit && <div className="wizard__btn next" onClick={handleSubmit}>Далее</div>}
            </div>
        </>
    );
}

export default memo(PrevNextButtons);