import {Head} from '@inertiajs/react';
import {
    Card
} from "antd";
import {
    PlusCircleOutlined
} from '@ant-design/icons';
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import LinkTab from "@bs/core/components/LinkTab";
import ClientFilter from "@dl/client/pages/Partials/ClientsFilter";
import Button from "@bs/core/components/ui/button/Button";
import {ClientListType} from "@dl/client/types/client.type";
import PageTitle from "@/components/PageTitle";
import ClientCard from "@dl/client/pages/Partials/ClientCard";
import ClientActions from "@dl/client/pages/Partials/ClientActions";
import useStateTabStorage from "@bs/core/hooks/useStateTabStorage";
import {useEffectRender} from "@bs/core/hooks/useEffectRender";
import {useSearch} from "@/hooks/useSearch";
import {clientService} from "@dl/client/services/client.service";
import {useForm} from "@bs/core/components/ui/form/hooks/useForm";
import {OptionProps} from "@/types/global.type";
import useStateTabStorageRead from "@bs/core/hooks/useStateTabStorageRead";
import React from "react";

export type ClientPropsType = {
    items: ClientListType[]
    total: number
    grouping: string | null
}

export type ClientFilterProps = {
    options: {
        status: OptionProps[]
    }
}

type Props = {
    data: ClientPropsType
    filter: ClientFilterProps
    grouping_labels: []
}

export default function ClientIndex(props: Props) {
    const pageTitle = 'Абоненты'
    const formFilter = useForm('filter')
    const [grouping, setGrouping] = useStateTabStorageRead('grouping.__value__', '') // @@@ забирать значение у компонента
    const [rowSelectionKeys, setRowSelectionKeys] = useStateTabStorage('rowSelectionKeys', [])
    const {data, filter, sorter, page} = useSearch(clientService, {
        initialData: props.data,
        default: {filter: formFilter.getFieldsValue()},
        request: {data: {grouping}}
    })

    useEffectRender(() => setRowSelectionKeys([]), [filter.data, sorter.data, grouping, page.data]);
    useEffectRender(() => page.set(prevState => ({...prevState, number: 1})), [grouping])

    return (<>
        <Head title={pageTitle}/>
        <AuthenticatedLayout>
            <PageTitle
                affix={true}
                actions={(<>
                    <ClientActions
                        items={data.items}
                        rowSelectionKeys={rowSelectionKeys}
                        filter={filter.data}
                        sorter={sorter.data}
                        grouping={data.grouping}
                    />
                    <LinkTab path="client.create" target="new">
                        <Button type="default" size="large" icon={<PlusCircleOutlined/>}>
                            Добавить абонента
                        </Button>
                    </LinkTab>
                </>)}
            >
                {pageTitle}
            </PageTitle>
            <Card>
                <ClientFilter
                    form={formFilter}
                    setFilter={filter.set}
                    setPage={page.set}
                    data={props.filter}
                />
            </Card>
            <ClientCard
                client={data}
                setSorter={sorter.set}
                setPage={page.set}
                setGrouping={setGrouping}
                rowSelectionKeys={rowSelectionKeys}
                setRowSelectionKeys={setRowSelectionKeys}
                grouping_labels={props.grouping_labels}
            />
        </AuthenticatedLayout>
    </>)
}
