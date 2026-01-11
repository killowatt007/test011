import {Head} from '@inertiajs/react';
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import PageTitle from "@/components/PageTitle";
import {Card, Col, Divider, Row} from "antd";
import React, {useRef} from "react";
import PaymentAnalysisFilter from "@/pages/Client/Report/PaymentAnalysis/Partials/PaymentAnalysisFilter";
import PaymentAnalysisTable from "@/pages/Client/Report/PaymentAnalysis/Partials/PaymentAnalysisTable";
import FilterInfo from "@/pages/Client/Dp/Partials/FilterInfo";
import InfoItem from "@/components/InfoItem";
import NumberFormat from "@bs/core/components/ui/NumberFormat";
import {PaymentListAnalysisType} from "@dl/payment/types/payment.type";
import {useForm} from "@bs/core/components/ui/form/hooks/useForm";
import {useSearch} from "@/hooks/useSearch";
import Declination from "@bs/core/components/ui/Declination/Declination";
import {RECORD_DECL} from "@/constants/declination.constants";
import {useEffectRender} from "@bs/core/hooks/useEffectRender";
import windowHelper from "@bs/core/helpers/scroll.helper";
import {clientReportService} from "@/services/clientReport.service";
import {OptionProps} from "@/types/global.type";

export type PaymentAnalysisFilterType = {
    options: {
        method_id: OptionProps[]
    }
}

type PropsType = {
    data: {
        items: PaymentListAnalysisType[]
        total: number
    }
    filter: PaymentAnalysisFilterType,
    filterData: {
        type: 'selection' | 'filter'
        data?: any
    },
    amountSum: number
}

export default function ClientReportPaymentAnalysis(props: PropsType) {
    const pageTitle = 'Анализ платежей'
    const spans = [12, 12]
    const formFilter = useForm('filter')
    const refContainer = useRef<HTMLDivElement>(null)
    const {data, filter, sorter, page} = useSearch(clientReportService, {
        initialData: props.data,
        default: {filter: formFilter.getFieldsValue()},
        searchMethod: 'paymentAnalysisSearch'
    })

    useEffectRender(() => {
        windowHelper.smoothScroll({
            target: refContainer.current,
            offset: 70,
            allowScrollDown: false
        })
    }, [data.items])


    return (<>
        <Head title={pageTitle} />
        <AuthenticatedLayout>
            <PageTitle>
                {pageTitle}
            </PageTitle>

            <Card>
                <PaymentAnalysisFilter
                    form={formFilter}
                    setFilter={filter.set}
                    setPage={page.set}
                    data={props.filter}
                />
            </Card>

            <Card style={{marginTop: '20px'}}>
                <Row gutter={30}>
                    <Col span={16}>
                        <Divider style={{ marginTop: 0 }} orientation="left">Общая информация</Divider>
                        <InfoItem spans={spans} title="Кол-во платежей" content={<NumberFormat value={data.total}/>}/>
                        <InfoItem spans={spans} title="Общая сумма платежей" content={<NumberFormat value={data.amountSum} money/>}/>
                    </Col>
                    <Col span={8}>
                        <Divider style={{ marginTop: 0 }} orientation="left">Фильтр абонентов</Divider>
                        <FilterInfo filterData={props.filterData}/>
                    </Col>
                </Row>
            </Card>

            <Card ref={refContainer} style={{marginTop: '20px'}} className="card-table">
                <PaymentAnalysisTable
                    data={data.items}
                    setSorter={sorter.set}
                    setPage={page.set}
                    total={data.total}
                />
            </Card>

        </AuthenticatedLayout>
    </>)
}
