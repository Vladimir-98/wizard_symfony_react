import {useSelector} from "react-redux";

const Header = () => {
    const {steps, currentStep} = useSelector(state => state.wizard);

    return (
        <div className="wizard__header">
            {steps.length > 0 && steps.map(({title}, index) => {
                let stepClass = index <= currentStep ? 'finished' : '';
                return (
                    <div key={index} className={`wizard__header-step ${stepClass}`}>
                        <div className="wizard__header-step-title">
                            <span className="first-title">{index + 1}</span>
                            <span className="last-title">{title}</span>
                        </div>
                    </div>
                );
            })}
        </div>
    );
};

export default Header;
