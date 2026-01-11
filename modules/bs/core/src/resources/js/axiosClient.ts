import axios from 'axios'
import NProgress from "nprogress";
import {errorAlert} from "@bs/core/func";
import app from "@bs/core/Config";
import {route} from "ziggy-js";

const axiosClient = axios.create({
    baseURL: ''
})

axiosClient.interceptors.request.use((config) => {
      NProgress.start()
      return config
})

axiosClient.interceptors.response.use(
    (response) => {
        NProgress.done()
        return response
    },
    (error) => {
        NProgress.done()

        if (error.status == 401) {
            window.location.href = route('login')
        }

        if (!app.config.app.debug && error.status !== 422) {
            errorAlert(error.response.data)
        }

        return Promise.reject(error);
    }
)

export default axiosClient
