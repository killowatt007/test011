import {Tag} from "antd";
import {TagOutlined} from "@ant-design/icons";
import React from "react";
import app from "@bs/core/Config";

type PropsType = {
    name: string
    color?: 'warning' | 'success' | 'primary' | 'error' | 'default'
}

const Taggable: React.FC<PropsType> = ({ name, color = 'default' }) => {
    return (
        <Tag
            className={color}
        >
            <TagOutlined /> {app.enums.tags.label(name)}
        </Tag>
    )
}

export default Taggable
