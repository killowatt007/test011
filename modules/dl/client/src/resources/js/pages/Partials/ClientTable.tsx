import Table from "@bs/core/components/ui/table/Table";
import React, {useMemo} from "react";
import LinkTab from "@bs/core/components/LinkTab";
import {ClientListType} from "@dl/client/types/client.type";
import ClientStatusTag from "@/components/ClientStatusTag";
import ClientBalance from "@/components/ClientBalance";
import Lang from "@bs/core/Lang";
import {Flex, notification, TableColumnProps, TableProps} from "antd";
import Modal from "@bs/core/components/ui/modal/Modal";
import ClientTableActions from "@dl/client/pages/Partials/ClientTableActions";
import {systemService} from "@/services/system.service";
import {tabRouter} from "@bs/core/tabRouter";
import app from "@bs/core/Config";

type PropsType = {
    data: ClientListType[]
    total: number
    setSorter: Function
    setPage: Function
    rowSelection?: TableProps['rowSelection']
}

const ClientTable: React.FC<PropsType> = (props) => {
    const { data, total, setSorter, setPage, rowSelection} = props

    const handleRemove = (id) => {
        Modal.confirm({
            title: 'Подтвердите действие',
            content: "Удалить абонента? Все его начисления, платежи и заявки будут также удалены.",
            onOk: () => systemService.delete(app.enums.model.Client, id).then(() => {
                notification.success({
                    message: 'Абонент успешно удален',
                    pauseOnHover: true,
                    duration: 3
                })

                tabRouter().reload()
            })
        })
    }

    const columns: TableColumnProps[] = [
        {dataIndex: 'fio', title: 'ФИО'},
        {dataIndex: 'account_number', title: Lang.get('model.Client.account_number')},
        // {dataIndex: 'district', title: Lang.get('model.Building.district_id')}, // @@@-
        {dataIndex: 'street', title: Lang.get('model.Building.street_id')},
        {dataIndex: 'house_number', title: Lang.get('model.Building.house_number')},
        {dataIndex: 'entrance', title: 'Под.'},
        {dataIndex: 'flat_number', title: Lang.get('model.Client.flat_number')},
        {dataIndex: 'status', title: Lang.get('model.Client.status_id')},
        {dataIndex: 'balance', title: Lang.get('model.Client.balance')},
        {dataIndex: 'actions', sorter: false}
    ]

    const dataSource = useMemo(() => (data.map((row) => ({
        fio: <LinkTab path={['client.info.index', {client_id: row.id}]} isCopy={false}>{row.fio}</LinkTab>,
        account_number: row.account_number,
        // district: row.building.district.name, // @@@-
        street: row.building.street.name,
        house_number: row.building.house_number,
        entrance: row.building.entrance,
        flat_number: row.flat_number,
        status: <ClientStatusTag statusId={row.status_id}/>,
        balance: <ClientBalance balance={row.balance}/>,
        actions: <Flex justify="flex-end"><ClientTableActions id={row.id} onRemove={handleRemove}/></Flex>
    }))), [data])

    return (
        <Table
            name="list"
            dataSource={dataSource}
            columns={columns}
            setSorter={setSorter}
            setPage={setPage}
            pagination={{
                total: total
            }}
            rowSelection={rowSelection}
        />
    )
}

export default ClientTable
