import {Head} from '@inertiajs/react';
import Card from "@bs/core/components/ui/card/Card";
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import ClientForm, {ClientFormProps} from "@dl/client/pages/Partials/ClientForm";
import PageTitle from "@/components/PageTitle";

type Props = {
    data: ClientFormProps
}

const ClientEdit: React.FC<Props> = ({ data }) => {
    const pageTitle = 'Редактирование абонента'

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

export default ClientEdit
