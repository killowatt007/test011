import {
    Col, Divider, Flex, Row
} from "antd";
import Input from "@bs/core/components/ui/form/field/Input";
import Select from "@bs/core/components/ui/form/field/Select";
import DatePicker from "@bs/core/components/ui/form/field/DatePicker";
import {useMemo, useState} from "react";
import dayjs from "dayjs";
import {ClientFormType} from "@dl/client/types/client.type";
import Lang from "@bs/core/Lang";
import FormRecord from "@/components/FormRecord";
import {clientService} from "@dl/client/services/client.service";
import SearchOptionsSelect from "@/components/ui/form/field/SearchOptionsSelect";
import {OptionProps} from "@/types/global.type";
import {DATE_FORMAT_DB} from "@/constants/base.constants";
import Button from "@bs/core/components/ui/button/Button";
import {SaveOutlined} from "@ant-design/icons";
import FormInfo from "@bs/core/components/ui/form/FormInfo";

export type ClientFormProps = {
    values?: ClientFormType,
    status_id?: number
    options: {
        building_id?: OptionProps[]
        rate_id: OptionProps[]
    },
    nextAccountNumber: string
}

type Props = {
    data: ClientFormProps
}

const ClientForm: React.FC<Props> = ({ data  }) => {
    const [submit, setSubmit] = useState(null)

    const initialValues = useMemo(() => {
        const values = {
            ...data?.values,
            connection_at: dayjs(data?.values?.connection_at)
        }

        if (!data?.values?.id) {
            values.account_number = data.nextAccountNumber
        }

        return values
    }, [])

    const transformFinishValue = (values) => {
        return {
            ...values,
            connection_at: values.connection_at.format(DATE_FORMAT_DB),
            submit
        }
    }

    const handleSubmit = (submit) => setSubmit(submit)

    const getActions = () => {
        let actions

        if (!data.values?.id) {
            actions = <>
                <Button onClick={() => handleSubmit('enabled')} type="default" size="large" htmlType="submit" label="Включить" icon={<SaveOutlined />}/>
                <Button onClick={() => handleSubmit('draft')} color="default" type="default" size="large" htmlType="submit" label="В черновик" icon={<SaveOutlined />}/>
            </>
        }
        else {
            actions = <>
                <Button type="default" size="large" htmlType="submit" label="Сохранить" icon={<SaveOutlined />}/>
            </>
        }

        return actions
    }

    return (
        <FormRecord
            name="main"
            labelCol={{ span: 6 }}
            wrapperCol={{ span: 18 }}
            initialValues={initialValues}
            id={data?.values?.id}
            service={clientService}
            transformFinishValue={transformFinishValue}
            actions={
                <Flex gap={10}>{getActions()}</Flex>
            }
        >
            <Row>
                <Col span={12}>
                    {!data?.values?.id ? (
                        <Input wrapperCol={{ span: 9 }} label={Lang.get('model.Client.account_number')} name="account_number"/>
                    ) : (
                        <FormInfo label={Lang.get('model.Client.account_number')} control={data.values?.account_number}/>
                    )}
                    <Input label={Lang.get('model.Client.name')} name="name"/>
                    <Input label={Lang.get('model.Client.surname')} name="surname"/>
                    <Input label={Lang.get('model.Client.patronymic')} name="patronymic"/>
                </Col>
                <Col span={12}>
                    <Input wrapperCol={{ span: 12 }} label={Lang.get('model.Client.phone')} name="phone"/>
                    <Input wrapperCol={{ span: 12 }} label={Lang.get('model.Client.email')} name="email"/>
                </Col>
            </Row>
            <Divider />
            <Row>
                <Col span={12}>
                    <SearchOptionsSelect options={data.options?.building_id} label={Lang.get('model.Client.building_id')} service="building" placeholder="введите адрес" name="building_id"/>
                    <Input wrapperCol={{ span: 3 }} label={Lang.get('model.Client.flat_number')} name="flat_number"/>
                </Col>
                <Col span={12}>
                    <Select wrapperCol={{ span: 6 }} label={Lang.get('model.Client.rate_id')} name="rate_id" options={data.options.rate_id}/>
                </Col>
            </Row>
            <Divider />
            <Row>
                <Col span={12}>
                    <DatePicker label={Lang.get('model.Client.connection_at')} name="connection_at"/>
                </Col>
            </Row>
        </FormRecord>
    )
}

export default ClientForm
