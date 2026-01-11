import React, {useMemo, useRef} from "react";
import {Card, TableProps} from "antd";
import ClientTable from "@dl/client/pages/Partials/ClientTable";
import {ClientPropsType} from "@dl/client/pages/Client";
import Select from "@bs/core/components/ui/form/field/Select";
import ClientTableGroup from "@dl/client/pages/Partials/ClientTableGroup";
import Declination from "@bs/core/components/ui/Declination/Declination";
import {RECORD_DECL} from "@/constants/declination.constants";
import {useEffectRender} from "@bs/core/hooks/useEffectRender";
import windowHelper from "@bs/core/helpers/scroll.helper";
import NumberFormat from "@bs/core/components/ui/NumberFormat";

type PropsType = {
    client: ClientPropsType
    setSorter: Function
    setPage: Function
    setGrouping: Function
    rowSelectionKeys: []
    setRowSelectionKeys: Function
    grouping_labels: []
}

const ClientCard: React.FC<PropsType> = (props) => {
    const {client, setSorter, setPage, rowSelectionKeys, setRowSelectionKeys, grouping_labels, setGrouping, filter} = props

    const refContainer = useRef<HTMLDivElement>(null)

    const rowSelection: TableProps['rowSelection'] = {
        onChange: (selectedRowKeys: React.Key[], selectedRows) => {
            setRowSelectionKeys(selectedRowKeys)
        },
        type: 'checkbox',
        selectedRowKeys: rowSelectionKeys
    };

    const handleGroupingChange = (value) => setGrouping(value)

    const groupingOptions = useMemo(() => (
        Object.entries(grouping_labels).map(([value, label]) => ({
            value,
            label
        }))
    ), [])

    useEffectRender(() => {
        windowHelper.smoothScroll({
            target: refContainer.current,
            offset: 70,
            allowScrollDown: false
        })
    }, [props.client.items])

    const title = (
        <div style={{display: 'flex', alignItem: 'center', justifyContent: 'space-between'}}>
            <div><Declination int={<NumberFormat value={client.total}/>} words={RECORD_DECL}/></div>
            <Select
                style={{width: 250}}
                name="grouping"
                placeholder="Группировать"
                defaultValue=""
                options={groupingOptions}
                allowClear={false}
                showSearch={false}
                onChange={handleGroupingChange}
            />
        </div>
    )

    return (<>
        <Card ref={refContainer} style={{marginTop: '20px'}} className="card-table" title={title}>
            {!client.grouping ? (
                <ClientTable
                    data={client.items}
                    total={client.total}
                    setSorter={setSorter}
                    setPage={setPage}
                    rowSelection={rowSelection}
                />
            ) : (
                <ClientTableGroup
                    data={client.items}
                    total={client.total}
                    setSorter={setSorter}
                    setPage={setPage}
                    grouping={client.grouping}
                    rowSelection={rowSelection}
                />
            )}
        </Card>
    </>);
}

export default ClientCard
