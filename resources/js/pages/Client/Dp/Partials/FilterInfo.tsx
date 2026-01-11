import {Flex} from "antd";
import React, {useMemo} from "react";
import ClientStatusTag from "@/components/ClientStatusTag";
import InfoItem from "@/components/InfoItem";
import NumberFormat from "@bs/core/components/ui/NumberFormat";
import {clientFilterLabels} from "@dl/client/pages/Partials/ClientsFilter";
import Date from "@/components/Date";

export type FilterDataProps = {
    type: 'selection' | 'filter'
    data?: any
}

type Props = {
    filterData: FilterDataProps
}

export default function FilterInfo({ filterData }: Props) {
    const spans = [8, 16]

    return useMemo(() => {
        let info = 'Без фильтра'

        if (filterData.type == 'filter') {
            const filterInfo = Object.entries(filterData.data).map(([name, data]) => {
                let title = clientFilterLabels[name]
                let content

                if (name == 'status_id') {
                    content = <ClientStatusTag statusId={data}/>
                }
                else if (name == 'date_period' || name == 'balance') {
                    if (data.from || data.to) {
                        const titles = clientFilterLabels[name]

                        if (!data.option) {
                            if (name == 'date_period')
                                data.option = 'created_at'
                            else if (name == 'balance')
                                data.option = 'plus'
                        }

                        title = titles.options[data.option] // @@@ fix_filter_def
                        content = (
                            <Flex>
                                {data.from && <>{titles.from} {name == 'date_period' ? <Date value={data.from}/> : <NumberFormat value={Number(data.from)} money/>}</>}
                                {data.from && data.to && <> - </>}
                                {data.to && <>{titles.to} {name == 'date_period' ? <Date value={data.to}/> : <NumberFormat value={Number(data.to)} money/>}</>}
                            </Flex>
                        )
                    }
                }
                else if (typeof data === 'string') {
                    content = data
                }

                return content && (<InfoItem key={name} spans={spans} title={title} content={content}/>)
            }).filter(Boolean)

            if (filterInfo.length) {
                info = filterInfo
            }
        }
        else if (filterData.type == 'selection') {
            info = 'Выбранны вручную'
        }

        return info
    }, [])
}
