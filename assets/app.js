import 'bootstrap/dist/css/bootstrap.min.css';

import './styles/app.css';

import { Provider } from 'react-redux';
import store from "./react/redux/wizardStore";
import Wizard from "./react/components/Wizard";
import {createRoot} from 'react-dom/client';

const wizardComponent = document.getElementById('wizard');

createRoot(wizardComponent)
    .render(
        <Provider store={store}>
            <Wizard wizardId={wizardComponent.dataset.id}/>
        </Provider>
    )
