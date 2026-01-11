import { AxiosResponse } from 'axios'
import {BaseService} from "@bs/core/services/base.service";
import axiosClient from "@bs/core/axiosClient";

class ClientDpChangeStatus extends BaseService {
    protected BASE_URL = 'client.dp.changeStatus'

    public async process(statusId: number) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('process'), {statusId})
        return response.data
    }
}
export const clientDpChangeStatus = new ClientDpChangeStatus()
