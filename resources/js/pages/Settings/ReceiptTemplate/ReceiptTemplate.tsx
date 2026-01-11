import {Head} from '@inertiajs/react';
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import React from "react";
import PageTitle from "@/components/PageTitle";
import {Card} from "antd";
import {ReceiptTemplateListType} from "@/types/receiptTemplate.type";
import ReceiptTemplateTable from "@/pages/Settings/ReceiptTemplate/Partials/ReceiptTemplateTable";

type PropsType = {
    data: ReceiptTemplateListType[]
}

export default function ReceiptTemplate({data}: PropsType) {
    const pageTitle = 'Шаблоны квитации'

    return (<>
        <Head title={pageTitle}/>
        <AuthenticatedLayout>
            <PageTitle affix={true}>
                {pageTitle}
            </PageTitle>
            <Card style={{marginTop: '10px'}} className="card-table"> {/* @@@ отступ до тайтл в 10px */}
                <ReceiptTemplateTable
                    data={data}
                />
            </Card>
        </AuthenticatedLayout>
    </>)
}
