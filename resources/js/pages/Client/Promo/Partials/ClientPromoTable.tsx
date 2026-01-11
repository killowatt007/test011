import Table from "@bs/core/components/ui/table/Table";
import React, {useMemo} from "react";
import LinkTab from "@bs/core/components/LinkTab";
import Lang from "@bs/core/Lang";
import {Card, Flex, notification, TableColumnProps} from "antd";
import {PromoListType} from "@/types/promo.type";
import Date from "@/components/Date";
import ClientTableActions from "@dl/client/pages/Partials/ClientTableActions";
import ClientPromoTableActions from "@/pages/Client/Promo/Partials/ClientPromoTableActions";
import Modal from "@bs/core/components/ui/modal/Modal";
import {systemService} from "@/services/system.service";
import app from "@bs/core/Config";
import {tabRouter} from "@bs/core/tabRouter";

type PropsType = {
    data: PromoListType[]
}

const ClientPromoTable: React.FC<PropsType> = (props) => {
    const { data} = props

    const handleRemove = (id) => {
        Modal.confirm({
            title: 'Подтвердите действие',
            content: "Удалить акцию?",
            onOk: () => systemService.delete(app.enums.model.Promo, id).then(() => {
                notification.success({
                    message: 'Акция успешна удалена',
                    pauseOnHover: true,
                    duration: 3
                })

                tabRouter().reload()
            })
        })
    }

    const columns: TableColumnProps[] = [
        {dataIndex: 'name', title: Lang.get('model.Promo.name')},
        {dataIndex: 'starts_at', title: Lang.get('model.Promo.starts_at')},
        {dataIndex: 'expires_at', title: Lang.get('model.Promo.expires_at')},
        {dataIndex: 'is_active', title: Lang.get('model.Promo.is_active')},
        {dataIndex: 'created_at', title: Lang.get('model.Promo.created_at')},
        {dataIndex: 'actions'}
    ]

    const dataSource = useMemo(() => (data.map((row) => ({
        name: <LinkTab path={['clients.promo.edit', {promo_id: row.id}]} isCopy={false}>{row.name}</LinkTab>,
        starts_at: <Date value={row.starts_at}/>,
        expires_at: <Date value={row.expires_at}/>,
        is_active: row.is_active ? 'Да' : 'Нет',
        created_at: <Date value={row.created_at}/>,
        actions: <Flex justify="flex-end"><ClientPromoTableActions id={row.id} onRemove={handleRemove}/></Flex>
    }))), [data])

    return (
        <Card className="card-table">
            <Table
                name="list"
                dataSource={dataSource}
                columns={columns}
            />
        </Card>
    )
}

export default ClientPromoTable
