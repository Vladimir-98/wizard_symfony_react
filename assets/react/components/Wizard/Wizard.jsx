import './Wizard.scss';
import Header from "./Header";
import Content from "./Content";

const Wizard = ({wizardId = null}) => {
    return (
        <div className="wizard">
            <Header/>
            <Content wizardId={wizardId}/>
        </div>
    );
};
export default Wizard;
