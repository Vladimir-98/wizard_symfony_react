import axios from 'axios'

import {
    WIZARD,
    WIZARD_GET,
    WIZARD_SAVE,
    WIZARD_UPDATE,
    WIZARD_CHART_DATA,
    WIZARD_GET_SETTINGS,
    WIZARD_EDIT_CONDITIONS,
    WIZARD_EDIT_CHART_TYPE,
    WIZARD_CONDITION_DELETE,
} from "../constants/wizardRoutes";

const instance = axios.create({});

const useWizardAxios = () => {

    const getWizard = async (wizardId = null) => {
        let url = `/${WIZARD}/${WIZARD_GET}` + (wizardId ? `/${wizardId}` : '');

        return await handleRequest(async () => {
            const response = await instance.post(url);

            return response?.data;
        }, 'Не удалось получить отчёт!');
    }

    const editOrCreateWizard = async (wizardId = null, wizard) => {
        let url = `/${WIZARD}/` + (wizardId ? `${WIZARD_UPDATE}/${wizardId}` : `${WIZARD_SAVE}`);

        return await handleRequest(async () => {
            const response = await instance.post(url, wizard);

            return response?.data;
        }, 'Не удалось обновить отчет!');
    }

    const getSettings = async (wizardId = null) => {
        let url = `/${WIZARD}/${WIZARD_GET_SETTINGS}/${wizardId}`;

        return await handleRequest(async () => {
            const response = await instance.post(url, {
                wizardId
            });

            return response?.data;
        }, 'Не удалось получить настройки!');
    }

    const editOrCreateConditions = async (wizardId = null, conditions) => {
        const url = `/${WIZARD}/${WIZARD_EDIT_CONDITIONS}`;

        return await handleRequest(async () => {
            const response = await instance.post(url, {
                conditions,
                wizard: wizardId
            });

            return response?.data;
        }, 'Не удалось обновить условия!');
    }

    const removeCondition = async (conditionId = null) => {
        const url = `/${WIZARD}/${WIZARD_CONDITION_DELETE}/${conditionId}`;

        return await handleRequest(async () => {
            const response = await instance.post(url);
            return response.data;
        }, 'Не удалось удалить условие!');
    }

    const getChartData = async (wizardId = null) => {
        const url = `/${WIZARD}/${WIZARD_CHART_DATA}/${wizardId}`;

        return await handleRequest(async () => {
            const response = await instance.post(url);

            return response.data;
        }, 'Не удалось получить данные диаграммы!');
    }

    const editChartType = async (wizardId = null, type) => {
        const url = `/${WIZARD}/${WIZARD_EDIT_CHART_TYPE}`;

        return await handleRequest(async () => {
            return await instance.post(url, {
                type,
                wizard: wizardId
            });
        }, 'Не удалось обновить данные диаграммы!');
    }

    const handleRequest = async (request, errorMessage) => {
        return request().then((response) => {
            return response;
        }).catch(({response, status}) => {
            console.warn(`${errorMessage}`);
            return status === 422 ? response?.data : {status: false};
        });
    }

    return {
        getWizard,
        getSettings,
        getChartData,
        editChartType,
        removeCondition,
        editOrCreateWizard,
        editOrCreateConditions,
    };
}

export default useWizardAxios;
