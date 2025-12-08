import { Provider } from 'react-redux';
import store from "./redux/wizardStore";
import Wizard from "./components/Wizard";
import {createRoot} from 'react-dom/client';

const wizardComponent = document.getElementById('wizard');

createRoot(wizardComponent)
    .render(
        <Provider store={store}>
            <Wizard wizardId={wizardComponent.dataset.id}/>
        </Provider>
    )