import { AxiosResponse } from 'axios'
import {BaseService} from "@bs/core/services/base.service";
import axiosClient from "@bs/core/axiosClient";

class ClientDpAccrualsPeriod extends BaseService {
    protected BASE_URL = 'client.dp.accrualsPeriod'

    public async process() {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('process'))
        return response.data
    }
}
export const clientDpAccrualsPeriod = new ClientDpAccrualsPeriod()
