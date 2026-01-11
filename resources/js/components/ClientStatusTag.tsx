import {Tag} from "antd";
import clsx from "clsx";
import app from "@bs/core/Config";

type PropsType = {
    statusId: number
}

const ClientStatusTag: React.FC<PropsType> = ({ statusId }) => {
    const statusEnum = app.enums.status
    let color = 'default';

    if ([statusEnum.Enabled, statusEnum.Completed].includes(statusId)) {
        color = 'success';
    } else if (statusId === statusEnum.InProgress) {
        color = 'primary';
    } else if ([statusEnum.Disabled, statusEnum.Canceled, statusEnum.NoCall].includes(statusId)) {
        color = 'error';
    }

    return (
        <Tag
            className={clsx('status', color)}
        >
            {statusEnum.label(statusId)}
        </Tag>
    )
}

export default ClientStatusTag
