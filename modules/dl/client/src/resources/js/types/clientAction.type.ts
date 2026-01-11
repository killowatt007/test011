import {ClientFilterType, ClientListGroupingType} from "@dl/client/types/client.type";
import {TableSorterType} from "@bs/core/components/ui/table/Table";
import {MenuItemType} from "@bs/core/types/menu";
import React from "react";

export type ClientActionRequestDataType = {
    idsSelection: number[]
    filter: ClientFilterType,
    sorter: TableSorterType,
    grouping: ClientListGroupingType
}

export type ClientActionRequestProps = {
    requestData?: Record<string, any>
}

export type ClientActionLinkProps = {
    onClick: () => void
};

export type ClientActionCustomItemProps = {
    itemData: MenuItemType
    onRequest: (props?: ClientActionRequestProps) => void
    requestData: ClientActionRequestDataType
    MenuItem: React.ComponentType<ClientActionLinkProps>
};
