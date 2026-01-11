import axios from 'axios';
import {getLocalStorage} from "@bs/core/components/openPanel/config";

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

(function () {
    const open = XMLHttpRequest.prototype.open
    const setRequestHeader = XMLHttpRequest.prototype.setRequestHeader
    const send = XMLHttpRequest.prototype.send

    XMLHttpRequest.prototype.open = function (method, url, ...rest) {
        this.customHeaders = {} // Храним заголовки
        return open.apply(this, [method, url, ...rest])
    }

    XMLHttpRequest.prototype.setRequestHeader = function (header, value) {
        this.customHeaders[header] = value // Сохраняем заголовки
        return setRequestHeader.apply(this, [header, value])
    }

    XMLHttpRequest.prototype.send = function (body) {
        if (!this.customHeaders["Active-Tab-Id"]) {
            this.setRequestHeader("Active-Tab-Id", getLocalStorage('activeTab'))
        }

        return send.apply(this, [body])
    }
})()
