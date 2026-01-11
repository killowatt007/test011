import {Head} from '@inertiajs/react';
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import PageTitle from "@/components/PageTitle";
import React from "react";
import ClientPromoTable from "@/pages/Client/Promo/Partials/ClientPromoTable";
import {PromoListType} from "@/types/promo.type";
import LinkTab from "@bs/core/components/LinkTab";
import Button from "@bs/core/components/ui/button/Button";
import {PlusCircleOutlined} from "@ant-design/icons";
import Tabs from "@bs/core/components/ui/tabs/Tabs";
import useStateTabStorage from "@bs/core/hooks/useStateTabStorage";

const tabItems = [
    {
        key: 'open',
        label: 'Открытые'
    },
    {
        key: 'completed',
        label: 'Завершенные'
    }
]

type PropsType = {
    data: {
        open: PromoListType[]
        completed: PromoListType[]
    }
}

export default function ClientPromo(props: PropsType) {
    const pageTitle = 'Акции'
    const [activeSubTab, setActiveSubTab] = useStateTabStorage('main.activeTab', 'open')

    const handleChangeTabs = (activeSubTab) => setActiveSubTab(activeSubTab)

    return (<>
        <Head title={pageTitle} />
        <AuthenticatedLayout>
            <PageTitle actions={(
                <LinkTab path="clients.promo.create" target="new">
                    <Button type="default" size="large" icon={<PlusCircleOutlined/>}>
                        Добавить акцию
                    </Button>
                </LinkTab>
            )}>
                {pageTitle}
            </PageTitle>
            <Tabs
                onChange={handleChangeTabs}
                style={{marginTop: 10, marginBottom: 25}}
                defaultActiveKey={activeSubTab}
                type="card"
                items={tabItems}
            />
            {activeSubTab == 'open' && <ClientPromoTable data={props.data.open}/>}
            {activeSubTab == 'completed' && <ClientPromoTable data={props.data.completed}/>}
        </AuthenticatedLayout>
    </>)
}
