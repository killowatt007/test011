import {Head} from '@inertiajs/react';
import Card from "@bs/core/components/ui/card/Card";
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import PageTitle from "@/components/PageTitle";
import {ReceiptTemplateFormType} from "@/types/receiptTemplate.type";
import ReceiptTemplateForm from "@/pages/Settings/ReceiptTemplate/Partials/ReceiptTemplateForm";

type PropsType = {
    data: ReceiptTemplateFormType
}

const RegistryFormatEdit: React.FC<PropsType> = ({ data }) => {
    const pageTitle = 'Редактировать шаблон квитанции'

    return (<>
        <Head title={pageTitle} />
        <AuthenticatedLayout>
            <PageTitle>{pageTitle}</PageTitle>
            <ReceiptTemplateForm
                data={data}
            />
        </AuthenticatedLayout>
    </>)
}

export default RegistryFormatEdit
