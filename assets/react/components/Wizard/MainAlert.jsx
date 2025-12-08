const MainAlert = ({errors}) => {
    return (
        <>
            <div className={'wizard__main-errors'}>
                {
                    errors.map((error, index) => (
                        <div key={index} className={'wizard__main-error'}>{error}</div>
                    ))
                }
            </div>
        </>
    );
}

export default MainAlert;