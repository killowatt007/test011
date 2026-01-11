import Table from "@bs/core/components/ui/table/Table";
import React, {useMemo} from "react";
import Lang from "@bs/core/Lang";
import {TableColumnProps} from "antd";
import {PaymentListAnalysisType} from "@dl/payment/types/payment.type";
import Date from "@/components/Date";
import LinkTab from "@bs/core/components/LinkTab";
import app from "@bs/core/Config";

type PropsType = {
    data: PaymentListAnalysisType[]
    total: number
    setSorter: Function
    setPage: Function
}

const PaymentAnalysisTable: React.FC<PropsType> = (props) => {
    const { data, total, setSorter, setPage} = props

    const columns: TableColumnProps[] = [
        {dataIndex: 'address', title: 'Адрес'},
        {dataIndex: 'amount', title: Lang.get('model.Payment.amount')},
        {dataIndex: 'method_id', title: Lang.get('model.Payment.method_id')},
        {dataIndex: 'type', title: Lang.get('model.Payment.type')},
        {dataIndex: 'payment_at', title: Lang.get('model.Payment.payment_at')}
    ]

    const dataSource = useMemo(() => (data.map((row) => ({
        address: <LinkTab path={['clients.info.index', {client_id: row.client_id}]} isCopy={false}>{row.address}</LinkTab>,
        amount: row.amount,
        method_id: row.method_id,
        type: app.enums.paymentType.label(row.type),
        payment_at: <Date value={row.payment_at}/>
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
        />
    )
}

export default PaymentAnalysisTable
