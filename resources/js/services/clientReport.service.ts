import { AxiosResponse } from 'axios'
import axiosClient from "@bs/core/axiosClient";
import {BaseService} from "@bs/core/services/base.service";

class ClientReportService extends BaseService{
    protected BASE_URL = 'clients.report'

    public async paymentAnalysisSearch(data) {
        const response: AxiosResponse = await axiosClient.post(this.getUrl('paymentAnalysis.search'), data)
        return response.data
    }
}

export const clientReportService = new ClientReportService()
