import React from "react";
import LinkTab from "@bs/core/components/LinkTab";
import NumberFormat from "@bs/core/components/ui/NumberFormat";

type Props = {
    data: any,
    label: string
}

const ClientDebtNotificationType: React.FC<Props> = ({data, label}) => {
    return (<>
        {label} —&nbsp;
        <NumberFormat value={data.extra.amount} money/>&nbsp;&nbsp;
        <LinkTab path={['clients.info.index', {client_id: data.model_id}]} isCopy={false}>
            {data.modelData.fio}
        </LinkTab>
    </>);
}

export default ClientDebtNotificationType
