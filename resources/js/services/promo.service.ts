import { AxiosResponse } from 'axios'
import axiosClient from "@bs/core/axiosClient";
import {BaseService} from "@bs/core/services/base.service";

class PromoService extends BaseService{
    protected BASE_URL = 'clients.promo'

    public async store(data) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('store'), data)
        return response.data
    }

    public async update(id, data) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('update', {promo_id: id}), data)
        return response.data
    }
}
export const promoService= new PromoService()
