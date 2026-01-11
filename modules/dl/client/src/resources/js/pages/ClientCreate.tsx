import {Head} from '@inertiajs/react';
import Card from "@bs/core/components/ui/card/Card";
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import ClientForm, {ClientFormProps} from "@dl/client/pages/Partials/ClientForm";
import PageTitle from "@/components/PageTitle";

type Props = {
    data: ClientFormProps
}

const ClientCreate: React.FC<Props> = ({ data }) => {
    const pageTitle = 'Новый абонент'

    return (<>
        <Head title={pageTitle} />
        <AuthenticatedLayout>
            <PageTitle>{pageTitle}</PageTitle>
            <Card>
                <ClientForm data={data}/>
            </Card>
        </AuthenticatedLayout>
    </>)
}

export default ClientCreate
