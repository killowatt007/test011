import {AxiosResponse} from 'axios'
import axiosClient from "@bs/core/axiosClient";
import {BaseService} from "@bs/core/services/base.service";

class ReceiptTemplateService extends BaseService {
    protected BASE_URL = 'settings.receiptTemplate'

    public async store(data) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('store'), data)
        return response.data
    }

    public async update(receipt_template_id, data) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('update', {receipt_template_id}), data)
        return response.data
    }
}
export const receiptTemplateService= new ReceiptTemplateService()
