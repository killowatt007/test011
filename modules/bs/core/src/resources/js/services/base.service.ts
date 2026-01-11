import {route} from "ziggy-js";

export class BaseService {
    protected BASE_URL: string | undefined

    protected getUrl(action: string, params = {}) {
        const path = (this.BASE_URL ? this.BASE_URL+'.' : '') + action
        return route(path, params)
    }
}
