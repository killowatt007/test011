import {Col, Row, Space} from "antd";
import Input from "@bs/core/components/ui/form/field/Input";
import Select from "@bs/core/components/ui/form/field/Select";
import DatePicker from "@bs/core/components/ui/form/field/DatePicker";
import FormFilter from "@/components/FormFilter";
import {FormInstanceProps} from "@bs/core/components/ui/form/hooks/useForm";
import {DATE_FORMAT_DB} from "@/constants/base.constants";
import Lang from "@bs/core/Lang";
import {ClientFilterProps} from "@dl/client/pages/Client";
import {enumOptions} from "@bs/core/func";

export const clientFilterLabels = {
    fio: 'ФИО',
    account_number: Lang.get('model.Client.account_number'),
    status_id: Lang.get('model.Client.status_id'),
    district: Lang.get('model.Building.district_id'),
    street: Lang.get('model.Building.street_id'),
    house_number: Lang.get('model.Building.house_number'),
    entrance: 'Под',
    flat_number: Lang.get('model.Client.flat_number'),
    date_period: {
        options: {
            created_at: 'Создания',
            connection_at: 'Включения',
            disabled_at: 'Отключения'
        },
        from: 'С',
        to: 'По',
    },
    balance: {
        options: {
            plus: 'Переплата',
            minus: 'Долг'
        },
        from: 'От',
        to: 'До',
    }
}

const dateColumnOptions = Object.entries(clientFilterLabels.date_period.options)
    .map(([value, label]) => ({value, label}))

const balanceOptions = Object.entries(clientFilterLabels.balance.options)
    .map(([value, label]) => ({value, label}))

type PropsType = {
    setFilter: Function
    setPage: Function
    form: FormInstanceProps
    data: ClientFilterProps
}

const ClientFilter: React.FC<PropsType> = ({ setFilter, form, setPage, data }) => {
    const transformFinishValue = (values) => ({
        ...values,
        date_from: values.date_from?.format(DATE_FORMAT_DB),
        date_to: values.date_to?.format(DATE_FORMAT_DB)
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
                <Row gutter={30}>
                    <Col md={24} lg={12}>
                        <Input prefixGray={clientFilterLabels.fio} name="fio" allowClear/>
                        <Row gutter={20}>
                            <Col span={12}><Input prefixGray={clientFilterLabels.account_number} name="account_number" allowClear/></Col>
                            <Col span={12}>
                                <Select
                                    prefixGray={clientFilterLabels.status_id}
                                    name="status_id"
                                    showSearch={false}
                                    allowClear
                                    options={enumOptions('status', data.options.status)}
                                />
                            </Col>
                        </Row>
                    </Col>
                    <Col md={24} lg={12}>
                        <Row gutter={20}>
                            {/*<Col span={12}><Input prefixGray={clientFilterLabels.district} name="district" allowClear/></Col> // @@1*/}
                            <Col span={12}><Input prefixGray={clientFilterLabels.street} name="street" allowClear/></Col>
                            <Col span={6}><Input prefixGray={clientFilterLabels.house_number} name="house_number" allowClear/></Col>
                            <Col span={6}><Input prefixGray={clientFilterLabels.flat_number} name="flat_number" allowClear/></Col>
                        </Row>
                        <Row gutter={20}>
                            {/*<Col span={6}><Input prefixGray={clientFilterLabels.house_number} name="house_number" allowClear/></Col>*/}
                            {/*<Col span={6}><Input prefixGray={clientFilterLabels.entrance} name="entrance" allowClear/></Col>*/}
                            {/*<Col span={6}><Input prefixGray={clientFilterLabels.flat_number} name="flat_number" allowClear/></Col>*/}
                        </Row>
                    </Col>
                </Row>
            )}
            advanced={(
                <Row gutter={30}>
                    <Col md={24} lg={12}>
                        <Row gutter={20}>
                            <Col span={24}>
                                <Space direction="vertical" style={{width: '100%'}}>
                                    <Space.Compact block>
                                        <DatePicker styleItem={{width: '150px'}} name={['date_period', 'from']} prefixGray={clientFilterLabels.date_period.from} placeholder=""/>
                                        <DatePicker styleItem={{width: '150px'}} name={['date_period', 'to']} prefixGray={clientFilterLabels.date_period.to} placeholder=""/>
                                        <Select
                                            showSearch={false}
                                            defaultValue="created_at"
                                            name={['date_period', 'option']}
                                            allowClear={false}
                                            placeholder="Статус"
                                            options={dateColumnOptions}
                                            styleItem={{width: '130px'}}
                                        />
                                    </Space.Compact>
                                </Space>
                            </Col>
                        </Row>
                    </Col>
                    <Col md={24} lg={12}>
                        <Row gutter={20}>
                            <Col span={24}>
                                <Space direction="vertical" style={{width: '100%'}}>
                                    <Space.Compact block>
                                        <Input allowClear styleItem={{width: '130px'}} prefixGray={clientFilterLabels.balance.from} name={['balance', 'from']}/>
                                        <Input allowClear styleItem={{width: '130px'}} prefixGray={clientFilterLabels.balance.to} name={['balance', 'to']}/>
                                        <Select
                                            showSearch={false}
                                            defaultValue="plus"
                                            name={['balance', 'option']}
                                            allowClear={false}
                                            placeholder="Статус"
                                            options={balanceOptions}
                                            styleItem={{width: '130px'}}
                                        />
                                    </Space.Compact>
                                </Space>
                            </Col>
                        </Row>
                    </Col>
                </Row>
            )}
        />
    )
}

export default ClientFilter
