import {Table as AntTable, TableProps} from "antd";
import {useMemo} from "react";
import useOpenPanel from "@bs/core/components/openPanel/hooks/useOpenPanel";

export type TableSorterType = {
    field: string
    order: 'ascend' | 'descend'
} | null

interface PropsType extends TableProps {
    name?: string
    setSorter?: Function
    setPage?: Function
}

export default function Table(props: PropsType) {
    const {
        name,
        setSorter,
        setPage,

        onChange,
        pagination,
        dataSource,
        columns,
        onData,
        ...otherProps
    } = props

    const {storage} = useOpenPanel().getTab()
    const pageStorage = storage.get(name+'.page')

    const paginationProps = useMemo(() => {
        if (pagination) {
            const {onChange} = pagination

            if (pageStorage) {
                pagination.current = pageStorage.number
                pagination.defaultPageSize = pageStorage.size
            }

            pagination.onChange = (page, pageSize) => {
                if (name) {
                    storage.set(name+'.page', {number: page, size: pageSize})
                }

                if (setPage) {
                    setPage({number: page, size: pageSize})
                }

                onChange?.(page, pageSize)
            }

            pagination.locale = pagination.locale ?? { items_per_page: 'записей' }
            pagination.showSizeChanger = pagination.showSizeChanger ?? true

            return pagination
        }

        return false
    }, [pageStorage, pagination])

    const _dataSource = useMemo(() => dataSource?.map((item, i) => {
        item.key = i
        Object.entries(item).forEach(([key, value]) => item[key + "_raw"] = value)

        return item
    }), [dataSource])

    const _columns = useMemo(() => columns?.map(column => {
        const dataIndex = column.dataIndex

        if (setSorter) {
            if (column.sorter === undefined || column.sorter === true) {
                column.sorter = true
                column.showSorterTooltip = false
            }

            if (name) {
                const sorterStorage = storage.get(name+'.sorter')

                if (sorterStorage) {
                    if (dataIndex === sorterStorage.field) {
                        column.defaultSortOrder = sorterStorage.order
                    }
                }
            }
        }

        return column
    }), [columns])

    const _onChange = (pagination, filters, sorter) => {
        if (name) {
            storage.set(name+'.sorter', sorter.field ? { field: sorter.field, order: sorter.order } : null)
        }

        if (setSorter) {
            setSorter(sorter.field ? { field: sorter.field, order: sorter.order } : null)
        }

        onChange?.(pagination, filters, sorter)
    }

    return (<>
        <AntTable
            {...otherProps}
            onChange={_onChange}
            columns={_columns}
            dataSource={_dataSource}
            pagination={paginationProps}
        />
    </>);
}
