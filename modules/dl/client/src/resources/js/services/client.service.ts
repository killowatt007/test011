import { AxiosResponse } from 'axios'
import axiosClient from "@bs/core/axiosClient";
import {BaseService} from "@bs/core/services/base.service";

export type ClientServiceUpdateStatusDataType = {
    statusId: number
}

class ClientService extends BaseService{
    protected BASE_URL = 'client'

    public async store(data) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('store'), data)
        return response.data
    }

    public async update(id: number, data) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('update', {client_id: id}), data)
        return response.data
    }

    public async search(data) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('search'), data)
        return response.data
    }

    public async updateStatus(client_id: number, data: ClientServiceUpdateStatusDataType) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('updateStatus', {client_id}), data)
        return response.data
    }

    public async leaveDisabled(client_id: number) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('leaveDisabled', {client_id}))
        return response.data
    }
}
export const clientService= new ClientService()
