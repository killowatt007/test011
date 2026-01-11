import {Col, Row} from "antd";
import {PaymentListType} from "@dl/payment/types/payment.type";
import {AccrualListType} from "@dl/accrual/types/accrual.type";
import React from "react";
import ClientAccrualList from '@dl/accrual/components/ClientAccrualList'
import ClientPaymentList from '@dl/payment/components/ClientPaymentList'

type Props = {
    clientId: number
    accruals: AccrualListType[]
    payments: PaymentListType[]
}

const ClientFinance: React.FC<Props> = ({clientId, accruals, payments}) => {
    return (
        <Row gutter={30}>
            <Col span={12} className="col-border-right">
                <ClientAccrualList accruals={accruals} clientId={clientId}/>
            </Col>
            <Col span={12}>
                <ClientPaymentList payments={payments} clientId={clientId}/>
            </Col>
        </Row>
    )
}

export default ClientFinance
