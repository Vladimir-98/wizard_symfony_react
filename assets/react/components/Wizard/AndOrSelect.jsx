import Select from "../Form/Select";

const AndOrSelect = ({groups}) => {
    const choices = groups.map(({id, label}) => ({value: id, text: label}))
    return (
        <>
            <Select
                name={'single[group]'}
                choices={choices} onChange={() => {}} value={groups[0]?.id} flexColumn={true}/>
        </>
    );
}

export default AndOrSelect;