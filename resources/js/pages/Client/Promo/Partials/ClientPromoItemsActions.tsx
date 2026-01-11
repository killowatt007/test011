import {DeleteOutlined} from "@ant-design/icons";
import PopoverActions, {PopoverActionsItemsProps} from "@bs/core/components/ui/PopoverActions";
import React from "react";

type Props = {
    rateId: number
    onRemove: Function
}

const ClientPromoItemsActions: React.FC<Props> = ({rateId, onRemove}) => {
    const actionItems: PopoverActionsItemsProps[] = [
        {
            title: 'Удалить',
            icon: <DeleteOutlined/>,
            action: () => onRemove(rateId),
            color: 'error'
        }
    ]
    return (
        <PopoverActions items={actionItems}/>
    )
}

export default ClientPromoItemsActions
