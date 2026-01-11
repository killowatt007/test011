import { AxiosResponse } from 'axios'
import axiosClient from "@bs/core/axiosClient";
import {BaseService} from "@bs/core/services/base.service";

class AuthService extends BaseService {
    protected BASE_URL = ''

    public async login(data) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('login'), data)
        return response.data
    }

    public async logout() {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('logout'))
        return response.data
    }
}

export const authService= new AuthService()
