import {Col, Row, Space} from "antd";
import Select from "@bs/core/components/ui/form/field/Select";
import DatePicker from "@bs/core/components/ui/form/field/DatePicker";
import FormFilter from "@/components/FormFilter";
import {FormInstanceProps} from "@bs/core/components/ui/form/hooks/useForm";
import Lang from "@bs/core/Lang";
import enumHelper from "@bs/core/helpers/enum.helper";
import {PaymentAnalysisFilterType} from "@/pages/Client/Report/PaymentAnalysis/ClientReportPaymentAnalysis";
import {DATE_FORMAT_DB} from "@/constants/base.constants";

type PropsType = {
    form: FormInstanceProps
    setFilter: Function
    setPage: Function
    data: PaymentAnalysisFilterType
}

const PaymentAnalysisFilter: React.FC<PropsType> = ({form, setFilter, setPage, data}) => {
    const transformFinishValue = (values) => ({
        ...values,
        date_period: {
            from: values.date_period.from?.format(DATE_FORMAT_DB),
            to: values.date_period.to?.format(DATE_FORMAT_DB)
        }
    })

    return (
        <FormFilter
            setPage={setPage}
            form={form}
            setFilter={setFilter}
            transformFinishValue={transformFinishValue}
            defaults={{
                date_period: {option: 'created_at'},
                balance: {option: 'plus'}
            }}
            main={(
                <Row gutter={20}>
                    <Col md={24} lg={6}>
                        <Select
                            prefixGray={Lang.get('model.Payment.method_id')}
                            name="method_id"
                            showSearch={false}
                            allowClear
                            options={data.options.method_id}
                        />
                    </Col>
                    <Col md={24} lg={6}>
                        <Select
                            prefixGray={Lang.get('model.Payment.type')}
                            name="type"
                            showSearch={false}
                            allowClear
                            options={enumHelper.getOptions('paymentType')}
                        />
                    </Col>
                    <Col md={12}>
                        <Space direction="vertical" style={{width: '100%'}}>
                            <Space.Compact block>
                                <DatePicker style={{width: '200px'}} name={['date_period', 'from']} prefixGray="Оплата с" placeholder=""/>
                                <DatePicker style={{width: '150px'}} name={['date_period', 'to']} prefixGray="По" placeholder=""/>
                            </Space.Compact>
                        </Space>
                    </Col>
                </Row>
            )}
        />
    )
}

export default PaymentAnalysisFilter
