import Table from "@bs/core/components/ui/table/Table";
import React, {useMemo} from "react";
import LinkTab from "@bs/core/components/LinkTab";
import Lang from "@bs/core/Lang";
import {TableColumnProps} from "antd";
import Date from "@/components/Date";
import {ReceiptTemplateListType} from "@/types/receiptTemplate.type";

type PropsType = {
    data: ReceiptTemplateListType[]
}

const ReceiptTemplateTable: React.FC<PropsType> = (props) => {
    const { data} = props

    const columns: TableColumnProps[] = [
        {dataIndex: 'name', title: Lang.get('model.ReceiptTemplate.name')},
        {dataIndex: 'created_at', title: Lang.get('model.ReceiptTemplate.created_at')}
    ]

    const dataSource = useMemo(() => (data.map((row) => ({
        name: <LinkTab path={['settings.receiptTemplate.edit', {receipt_template_id: row.id}]} isCopy={false}>{row.name}</LinkTab>,
        created_at: <Date value={row.created_at}/>
    }))), [data])

    return (
        <Table
            name="list"
            dataSource={dataSource}
            columns={columns}
        />
    )
}

export default ReceiptTemplateTable
