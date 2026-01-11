import {Head} from '@inertiajs/react';
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import {Steps} from "antd";
import PageTitle from "@/components/PageTitle";
import React from "react";
import {
    LoadingOutlined
} from '@ant-design/icons';

type PropsType = {
}

export default function ClientReportReconciliation(props: PropsType) {
    const pageTitle = 'Акт сверки'

    const description = 'This is a description.';

    return (<>
        <Head title={pageTitle} />
        <AuthenticatedLayout>
            <PageTitle>
                {pageTitle}
            </PageTitle>
            <Steps
                current={1}
                items={[
                    {
                        title: 'Фильтр',
                        description: '9560 абонентов',
                    },
                    {
                        title: 'Действие',
                        description: 'Квартильные начисления'
                    },
                    {
                        title: 'Детализация',
                        status: 'process',
                        icon: <LoadingOutlined />
                    }
                ]}
            />
        </AuthenticatedLayout>
    </>)
}
