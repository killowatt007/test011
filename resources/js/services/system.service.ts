import { AxiosResponse } from 'axios'
import axiosClient from "@bs/core/axiosClient";
import {BaseService} from "@bs/core/services/base.service";

class SystemService extends BaseService {
    protected BASE_URL = 'system'

    public async searchOptions(service, value) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('searchOptions'), {service, value})
        return response.data
    }

    public async delete(model, id) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('delete'), {model, id})
        return response.data
    }
}
export const systemService= new SystemService()
