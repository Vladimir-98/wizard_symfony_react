import {useSelector} from "react-redux";

import Form from "./Form";
import FormChart from "./FormChart";
import FormConditions from "./FormConditions";
import { Fragment } from "react";

const Content = ({wizardId}) => {
    const {currentStep} = useSelector(state => state.wizard);

    return (
        <Fragment>
            <div className="wizard__content">

                {currentStep === 0 && (
                    <Form currentStep={currentStep} wizardId={wizardId}/>
                )}

                {currentStep === 1 && (
                    <FormConditions currentStep={currentStep}/>)
                }

                {currentStep === 2 && (
                    <FormChart currentStep={currentStep}/>
                )}

            </div>
        </Fragment>
    );
};

export default Content;