import {DeleteOutlined} from "@ant-design/icons";
import PopoverActions, {PopoverActionsItemsProps} from "@bs/core/components/ui/PopoverActions";
import React from "react";

type Props = {
    id: number
    onRemove: Function
}

const ClientPromoTableActions: React.FC<Props> = ({id, onRemove}) => {
    const actionItems: PopoverActionsItemsProps[] = [
        {
            title: 'Удалить',
            icon: <DeleteOutlined/>,
            action: () => onRemove(id),
            color: 'error'
        }
    ]
    return (
        <PopoverActions items={actionItems}/>
    )
}

export default ClientPromoTableActions
