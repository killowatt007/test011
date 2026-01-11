import {Head} from '@inertiajs/react';
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import {Col, Divider, Row} from "antd";
import PageTitle from "@/components/PageTitle";
import React from "react";
import Card from "@bs/core/components/ui/card/Card";
import InfoItem from "@/components/InfoItem";
import NumberFormat from "@bs/core/components/ui/NumberFormat";
import Button from "@bs/core/components/ui/button/Button";
import {LuReceiptText} from "react-icons/lu";
import {useNotification} from "@bs/core/hooks/useNotification";
import FilterInfo from "@/pages/Client/Dp/Partials/FilterInfo";
import app from "@bs/core/Config";
import {tabRouter} from "@bs/core/tabRouter";
import {clientDpChangeStatus} from "@dl/client-dp-change-status/services/clientDpChangeStatus.service";

type Props = {
    statusId: number
    countClients: number
    filterData: {
        type: 'selection' | 'filter'
        data?: any
    }
    openPanel: {
        label: string
    }
}

export default function ClientChangeStatus({ statusId, countClients, filterData, openPanel }: Props) {
    const pageTitle = openPanel.label
    const spans = [12, 12]
    const notification = useNotification()
    const btnLabel = (statusId == app.enums.status.Disabled ? 'Отключить' : 'Включить') + ' абонентов'
    const countLabel = 'Кол-во абонентов на ' + (statusId == app.enums.status.Disabled ? 'отключение' : 'включение')

    const handleAccrualsStore = () => {
        clientDpChangeStatus.process(statusId).then(() => {
            notification.success({
                message: `${openPanel.label} успешно выполнено`,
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
                        <Divider orientation="left">Общая информация</Divider>
                        <InfoItem spans={spans} title={countLabel} content={<NumberFormat value={countClients}/>}/>
                    </Col>
                    <Col span={12}>
                        <Divider orientation="left">Фильтр</Divider>
                        <FilterInfo filterData={filterData}/>
                    </Col>
                </Row>
                <Divider/>
                <Button disabled={!countClients} onClick={handleAccrualsStore} type="default" size="large" icon={<LuReceiptText className="LuReceiptText"/>}>{btnLabel}</Button>
            </Card>
        </AuthenticatedLayout>
    </>)
}
