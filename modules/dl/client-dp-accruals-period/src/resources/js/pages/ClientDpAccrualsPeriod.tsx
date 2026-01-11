import {Head} from '@inertiajs/react';
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import {Col, Divider, Row} from "antd";
import PageTitle from "@/components/PageTitle";
import React from "react";
import Card from "@bs/core/components/ui/card/Card";
import Button from "@bs/core/components/ui/button/Button";
import {LuReceiptText} from "react-icons/lu";
import InfoItem from "@/components/InfoItem";
import {useNotification} from "@bs/core/hooks/useNotification";
import NumberFormat from "@bs/core/components/ui/NumberFormat";
import FilterInfo from "@/pages/Client/Dp/Partials/FilterInfo";
import {tabRouter} from "@bs/core/tabRouter";
import {clientDpAccrualsPeriod} from "@dl/client-dp-accruals-period/services/clientDpAccrualsPeriod.service";

type Props = {
    period: string
    countClients: number
    totalSum: number
    filterData: {
        type: 'selection' | 'filter'
        data?: any
    }
}

export default function ClientDpAccrualsPeriod({ period, totalSum, countClients, filterData }: Props) {
    const pageTitle = 'Начисления абонплаты'
    const spans = [12, 12]
    const notification = useNotification()

    const handleAccrualsStore = () => {
        clientDpAccrualsPeriod.process().then(() => {
            notification.success({
                message: 'Начисление абонентской платы успешно выполнено',
                pauseOnHover: true,
                duration: 3
            })

            tabRouter().close()
        })
    }

    return (<>
        <Head title={pageTitle} />
        <AuthenticatedLayout>
            <PageTitle>
                {pageTitle}
            </PageTitle>
            <Card>
                <Row gutter={30}>
                    <Col span={12}>
                        <Divider style={{ margin: '0 0 16px 0' }} orientation="left">Общая информация</Divider>
                        <InfoItem spans={spans} title="Период" content={period}/>
                        <InfoItem spans={spans} title="Кол-во абонентов" content={<NumberFormat value={countClients}/>}/>
                        <InfoItem spans={spans} title="Общая сумма начисления" content={<NumberFormat value={totalSum} money/>}/>
                    </Col>
                    <Col span={12}>
                        <Divider orientation="left">Фильтр</Divider>
                        <FilterInfo filterData={filterData}/>
                    </Col>
                </Row>
                <Divider/>
                <Button onClick={handleAccrualsStore} type="default" size="large" icon={<LuReceiptText className="LuReceiptText"/>}>Сделать начисления</Button>
            </Card>
        </AuthenticatedLayout>
    </>)
}
