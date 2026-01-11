import {Drawer, List} from "antd";
import React, {useEffect, useState} from "react";
import Button from "@bs/core/components/ui/button/Button";
import {MenuOutlined} from "@ant-design/icons";
import {ClientFilterType, ClientListGroupingType, ClientListType} from "@dl/client/types/client.type";
import {tabRouter} from "@bs/core/tabRouter";
import {menuRegistry} from "@bs/core/menuBuilder";
import {MenuItemType} from "@bs/core/types/menu";
import {AxiosRequestConfig} from "axios";
import axiosClient from "@bs/core/axiosClient";
import {route} from "ziggy-js";
import {TableSorterType} from "@bs/core/components/ui/table/Table";
import {
    ClientActionLinkProps,
    ClientActionRequestDataType,
    ClientActionRequestProps
} from "@dl/client/types/clientAction.type";

type PropsType = {
    items: ClientListType[]
    rowSelectionKeys: []
    filter: ClientFilterType,
    sorter: TableSorterType,
    grouping: ClientListGroupingType
}

const ClientActions: React.FC<PropsType> = ({items, rowSelectionKeys, filter, sorter, grouping}) => {
    const listsData = menuRegistry.getGroupedByCategory('dl/client:actions')
    const [isCloseDrawer, setIsCloseDrawer] = useState(false)
    const [requestData, setRequestData] = useState<ClientActionRequestDataType>()

    useEffect(() => {
        setRequestData({
            idsSelection: rowSelectionKeys.map((key: number) => items[key].id),
            filter,
            sorter,
            grouping
        })
    }, [rowSelectionKeys, items, filter, sorter, grouping])

    const handleClickActions = () => setIsCloseDrawer(!isCloseDrawer)
    const handleCloseDrawer = () => setIsCloseDrawer(false)

    const handleRequest = (item: MenuItemType, extra: ClientActionRequestProps = {}) => {
        const data = extra.requestData ?? requestData

        if (item.type == 'export') {
            if (item.options?.format === 'csv') {
                const config: AxiosRequestConfig = { responseType: "arraybuffer" }

                axiosClient.post(route(item.route!), data, config).then(response => {
                    const blob = new Blob([response.data], { type: 'text/csv;charset=utf-8' })
                    const url = URL.createObjectURL(blob)
                    const link = document.createElement('a')

                    link.href = url
                    link.download = (item.options?.filename ?? 'file') + '.csv'
                    link.click()

                    URL.revokeObjectURL(url)
                })
            }
        }
        else if (item.type === 'blank') {
            const link = document.createElement('a')

            link.href = route(item.route!, {...data})
            link.target = '_blank'
            link.click()
        }
        else {
            tabRouter().post(item.route, {data})
        }
    }

    return (<>
        <Button onClick={handleClickActions} color="default" type="default" size="large" icon={<MenuOutlined/>}>
            Действия
        </Button>
        <Drawer
            title="Действия"
            mask={false}
            onClose={handleCloseDrawer}
            open={isCloseDrawer}
        >
            {listsData.map((listData, i) => (
                <List
                    key={i}
                    header={listData.category.label}
                    dataSource={listData.items}
                    size="small"
                    renderItem={(item) => {
                        const BaseMenuItem: React.FC<ClientActionLinkProps> = ({ onClick }) => (
                            <List.Item>
                                <a onClick={onClick}>{item.title}</a>
                            </List.Item>
                        );

                        if (item.component) {
                            return <item.component
                                itemData={item}
                                onRequest={(extra: ClientActionRequestProps) => handleRequest(item, extra)}
                                requestData={requestData}
                                MenuItem={BaseMenuItem}
                            />
                        }
                        else {
                            return <BaseMenuItem
                                onClick={() => handleRequest(item)}
                            />
                        }
                    }}
                />
            ))}
        </Drawer>
    </>);
}

export default ClientActions
