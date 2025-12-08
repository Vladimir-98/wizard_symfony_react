import {memo} from "react";
// import {Dash, Plus} from "react-bootstrap-icons";

const ButtonNewCondition = ({onClick, name, classes = ''}) => {

    // const icon = classes === 'danger' ? <Dash/> : <Plus/>;

    return (
        <>
            <div className={`wizard__btn small ${classes}`} onClick={onClick}>
                <span>{name}</span>
            </div>
        </>
    );
}

export default memo(ButtonNewCondition);
