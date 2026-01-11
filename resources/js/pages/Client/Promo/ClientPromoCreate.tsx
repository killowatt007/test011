import {Head} from '@inertiajs/react';
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import PageTitle from "@/components/PageTitle";
import ClientPromoForm from "@/pages/Client/Promo/Partials/ClientPromoForm";
import {PromoFormType} from "@/types/promo.type";

type Props = {
    data: PromoFormType
}

const ClientPromoCreate: React.FC<Props> = ({ data }) => {
    const pageTitle = 'Новая акция'

    return (<>
        <Head title={pageTitle} />
        <AuthenticatedLayout>
            <PageTitle>{pageTitle}</PageTitle>
            <ClientPromoForm data={data}/>
        </AuthenticatedLayout>
    </>)
}

export default ClientPromoCreate
