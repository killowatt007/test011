import {Head} from '@inertiajs/react';
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import PageTitle from "@/components/PageTitle";
import {PromoFormType} from "@/types/promo.type";
import ClientPromoForm from "@/pages/Client/Promo/Partials/ClientPromoForm";

type Props = {
    data: PromoFormType
}

const ClientPromoEdit: React.FC<Props> = ({ data }) => {
    const pageTitle = 'Редактировать акцию'

    return (<>
        <Head title={pageTitle} />
        <AuthenticatedLayout>
            <PageTitle>{pageTitle}</PageTitle>
            <ClientPromoForm data={data}/>
        </AuthenticatedLayout>
    </>)
}

export default ClientPromoEdit
