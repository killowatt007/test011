import { AxiosResponse } from 'axios'
import axiosClient from "@bs/core/axiosClient";
import {BaseService} from "@bs/core/services/base.service";

class OpenPanelService extends BaseService {
    protected BASE_URL = 'openpanel'

    public async closeTab(data) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('closeTab'), data)
        return response.data
    }
}

export const openPanelService= new OpenPanelService()
