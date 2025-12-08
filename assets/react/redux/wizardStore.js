import {combineReducers, createStore, applyMiddleware} from "redux";
import {thunk} from "redux-thunk";

import wizardReducer from "../reducers/wizardReducer";
import wizardFormReducer from "../reducers/wizardFormReducer";
import wizardChartReducer from "../reducers/wizardChartReducer";
import wizardSettingsReducer from "../reducers/wizardSettingsReducer";
import wizardConditionReducer from "../reducers/wizardConditionReducer";

const reducers = combineReducers({
    wizard: wizardReducer,
    chart: wizardChartReducer,
    wizardForm: wizardFormReducer,
    settings: wizardSettingsReducer,
    conditions: wizardConditionReducer
});

const store = createStore(
    reducers,
    applyMiddleware(thunk)
);

export default store;
