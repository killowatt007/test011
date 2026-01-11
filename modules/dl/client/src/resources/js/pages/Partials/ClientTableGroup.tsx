import React, {useMemo} from "react";
import Table from "@bs/core/components/ui/table/Table";
import {TableProps} from "antd";

type PropsType = {
    data: any
    total: number
    setSorter: Function
    setPage: Function
    grouping: string
    rowSelection?: TableProps['rowSelection']
}

const ClientTableGroup: React.FC<PropsType> = ({data, total, setSorter, setPage, grouping, rowSelection}) => {
    const columnsGroup = {
        district: [
            {dataIndex: 'district', title: 'Район'}
        ],
        street: [
            // {dataIndex: 'district', title: 'Район'}, // @@1
            {dataIndex: 'street', title: 'Улица'}
        ],
        building: [
            // {dataIndex: 'district', title: 'Район'}, // @@1
            {dataIndex: 'street', title: 'Улица'},
            {dataIndex: 'house_number', title: 'Дом'},
            {dataIndex: 'entrance', title: 'Подъезд'}
        ]
    }

    const dataSource = useMemo(() => (
        data.map((row) => {
            const { district, street, house_number, entrance } = row
            const result: any = { district }

            if (grouping === 'street' || grouping === 'building') {
                result.street = street
            }
            if (grouping === 'building') {
                result.house_number = house_number
                result.entrance = entrance
            }

            return result
        })
    ), [data])

    const handleChange = (pagination, filters, sorter) => setSorter(sorter.field ? {field: sorter.field, order: sorter.order} : null)
    const handlePaginationChange = (page, pageSize) => setPage({number: page, size: pageSize})

    return (<>
        <Table
            rowSelection={rowSelection}
            name="list"
            dataSource={dataSource}
            columns={columnsGroup[grouping]}
            onChange={handleChange}
            pagination={{
                total: total,
                onChange: handlePaginationChange
            }}
        />
    </>)
}

export default ClientTableGroup
