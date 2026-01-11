import { notification } from 'antd';
import app from "@bs/core/Config";

export const errorAlert = (data) =>
{
    notification.error({
        message: `Код ${data.code}`,
        description: data.msg,
        duration: 8,
        placement: 'top'
    })
}

export const enumOptions = (name, values: any[]) => {
    return values.map(value => ({
        value: value,
        label: app.enums[name].label(value)
    }))
}
