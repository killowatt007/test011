import { AxiosResponse, AxiosRequestConfig } from 'axios'
import axiosClient from "@bs/core/axiosClient";
import {BaseService} from "@bs/core/services/base.service";

class ClientReceiptService extends BaseService{
    protected BASE_URL = 'client.receipt'

    public async search(page) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('search'), {page})
        return response.data
    }

    public async print(fieldsGroupData) {
        const config: AxiosRequestConfig = { responseType: "arraybuffer" }
        const response: AxiosResponse = await axiosClient.post(this.getUrl('print'), {fieldsGroupData}, config)

        return response.data
    }
}
export const clientReceiptService= new ClientReceiptService()
