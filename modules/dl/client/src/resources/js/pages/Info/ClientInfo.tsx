import {Head} from '@inertiajs/react';
import Card from "@bs/core/components/ui/card/Card";
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import PageTitle from "@/components/PageTitle";
import {Col, Popover, Row} from "antd";
import {
    FormOutlined,
    PlayCircleOutlined,
    PoweroffOutlined, WarningOutlined
} from "@ant-design/icons";
import ClientFinance from "@dl/client/pages/Info/Partials/ClientFinance";
import useStateTabStorage from "@bs/core/hooks/useStateTabStorage";
import Tabs from "@bs/core/components/ui/tabs/Tabs";
import {ClientInfoType} from "@dl/client/types/client.type";
import React from "react";
import ClientStatusTag from "@/components/ClientStatusTag";
import ClientBalance from "@/components/ClientBalance";
import {AccrualListType} from "@dl/accrual/types/accrual.type";
import {PaymentListType} from "@dl/payment/types/payment.type";
import Lang from "@bs/core/Lang";
import Button from "@bs/core/components/ui/button/Button";
import Modal from "@bs/core/components/ui/modal/Modal";
import NumberFormat from "@bs/core/components/ui/NumberFormat";
import InfoItem from "@/components/InfoItem";
import NoteContainer from "@dl/note/components/NoteContainer";
import JournalEventSingleModelContainer from "@/containers/JournalEventSingleModelContainer";
import {clientService} from "@dl/client/services/client.service";
import {tabRouter} from "@bs/core/tabRouter";
import Taggable from "@/components/Taggable";
import app from "@bs/core/Config";
const ClientRequestItem = $I('@dl/request/components/ClientRequestItem');

const tabItems = [
    {
        key: 'finance',
        label: 'Финансы'
    },
    {
        key: 'request',
        label: 'Заявки'
    },
    {
        key: 'note',
        label: 'Заметки'
    },
    {
        key: 'journal_event',
        label: 'Журнал событий'
    }
].filter(Boolean)

type PropsType = {
    client: ClientInfoType
    accruals: AccrualListType[]
    payments: PaymentListType[]
    warningNote: {
        note: string
    } | null
}

export default function ClientInfo({client, payments, accruals, warningNote}: PropsType) {
    const pageTitle = client.fio
    const [activeSubTab, setActiveSubTab] = useStateTabStorage('main.activeTab', 'finance')
    const spans = [6, 18]
    const statusEnum = app.enums.status
    const month = new Date().toLocaleString('ru-RU', { month: 'long' });
    const capitalized = month.charAt(0).toUpperCase() + month.slice(1);

    const updateStatus = (statusId: number) => {
        clientService.updateStatus(client.id, { statusId }).then(() => {
            tabRouter().reload()
        })
    }

    const handleChangeTabs = (activeSubTab: string) => setActiveSubTab(activeSubTab)
    const handleEditClient = () => {
        tabRouter().get(['client.edit', {client_id: client.id}], {
            target: 'next'
        })
    }
    const handleUpdateStatus = (statusId: number) => {
        Modal.confirm({
            title: 'Подтвердите действие',
            content: (statusEnum.Disabled == statusId ? 'Отключить' : 'Включить') + ' абонента?',
            onOk: () => updateStatus(statusId)
        })
    }
    const handleLeaveDisabled = () => {
        clientService.leaveDisabled(client.id).then(() => {
            tabRouter().reload()
        })
    }

    return (<>
        <Head title={pageTitle}/>
        <AuthenticatedLayout>
            <PageTitle actions={(<>
                {client.status_id == app.enums.status.Enabled
                    ? <Button onClick={() => handleUpdateStatus(statusEnum.Disabled)} icon={<PoweroffOutlined/>} size="large" color="error" type="default">Отключить</Button>
                    : <Button onClick={() => handleUpdateStatus(statusEnum.Enabled)} icon={<PlayCircleOutlined/>} size="large" color="saccess" type="default">Включить</Button>
                }
                {client.isDebtPay && (
                    <Button onClick={() => handleLeaveDisabled()} icon={<PoweroffOutlined/>} size="large" color="error" type="default">Оставить отключеным</Button>
                )}
                <Button type="default" onClick={handleEditClient} icon={<FormOutlined/>} size="large">Редактировать</Button>
            </>)}>
                {warningNote && (
                    <Popover placement="topRight" content={warningNote.note} title="Заметка">
                        <WarningOutlined style={{marginRight: 10}} className="color-warning" />
                    </Popover>
                )}
                {pageTitle}
            </PageTitle>
            <Card>
                <Row gutter={30}>
                    <Col style={{borderRight: '1px solid #e5e7eb'}} span={12}>
                        <InfoItem spans={spans} title={Lang.get('model.Client.account_number')} content={client.account_number}/>
                        <InfoItem spans={spans} title={Lang.get('model.Client.rate_id')} content={client.rate}/>
                        <InfoItem spans={spans} title="Адрес" content={client.address}/>
                        <InfoItem spans={spans} title={Lang.get('model.Client.phone')} content={client.phone}/>
                        <InfoItem spans={spans} title={Lang.get('model.Client.status_id')} content={<ClientStatusTag statusId={client.status_id}/>}/>
                        {client.isDebtPay && (
                            <InfoItem spans={spans} title="Теги" content={<Taggable name={app.enums.tags.ClientDebtPay} color="warning"/>}/>
                        )}
                    </Col>
                    <Col span={12}>
                        <InfoItem spans={spans} title="Начислено" content={<NumberFormat value={client.financeTotal.accrual} money/>}/>
                        <InfoItem spans={spans} title="Оплачено" content={<NumberFormat value={client.financeTotal.payment} money/>}/>
                        <InfoItem spans={spans} title="Баланс" content={<ClientBalance balance={client.balance}/>}/>
                        <InfoItem spans={spans} title="Текущий месяц" content={capitalized}/>
                    </Col>
                </Row>
            </Card>
            <Tabs
                onChange={handleChangeTabs}
                style={{marginTop: '30px', marginBottom: '25px'}}
                defaultActiveKey={activeSubTab}
                type="card"
                items={tabItems}
            />
            {activeSubTab == 'finance' && <ClientFinance clientId={client.id} payments={payments} accruals={accruals} />}
            {activeSubTab == 'request' && <ClientRequestItem clientId={client.id} />}
            {activeSubTab == 'note' && <NoteContainer model="client" modelId={client.id}/>}
            {activeSubTab == 'journal_event' && <JournalEventSingleModelContainer model={app.enums.model.Client} modelId={client.id} />}
        </AuthenticatedLayout>
    </>)
}
