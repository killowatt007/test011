import React, {useState} from "react";
import {Popover as AntPopover} from "antd";
import {EllipsisOutlined} from "@ant-design/icons";
import Button from "@bs/core/components/ui/button/Button";

export type PopoverActionsItemsProps = {
    title: string
    icon: any
    action: () => void
    color?: string
}

type Props = {
    items: PopoverActionsItemsProps[]
}

export default function PopoverActions({items}: Props) {
    const [openPopover, setOpenPopover] = useState(false)

    const handleOpenPopover = () => setOpenPopover(prev => !prev)
    const handleClick = (action) => {
        action()
        setOpenPopover(false)
    }

    const content = (
        <div className="notes-actions-popover">
            {items.map((item, i) => (
                <Button
                    key={i}
                    onClick={() => handleClick(item.action)}
                    color={item?.color}
                    type="link"
                    icon={item.icon}
                >
                    {item.title}
                </Button>
            ))}
        </div>
    )


    return (
        <AntPopover
            className="popover-actions"
            onOpenChange={handleOpenPopover}
            open={openPopover}
            placement="left"
            content={content}
        >
            <EllipsisOutlined style={{padding: 5}}/>
        </AntPopover>
    )
}
