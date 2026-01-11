import {
    Col, Flex, Row
} from "antd";
import Input from "@bs/core/components/ui/form/field/Input";
import DatePicker from "@bs/core/components/ui/form/field/DatePicker";
import {useEffect, useMemo} from "react";
import Lang from "@bs/core/Lang";
import FormRecord from "@/components/FormRecord";
import RadioGroup from "@bs/core/components/ui/form/field/RadioGroup";
import {PromoFormType} from "@/types/promo.type";
import {promoService} from "@/services/promo.service";
import ClientPromoItemsTable from "@/pages/Client/Promo/Partials/ClientPromoItemsTable";
import Card from "@bs/core/components/ui/card/Card";
import useStateTabStorage from "@bs/core/hooks/useStateTabStorage";
import {DATE_FORMAT_DB} from "@/constants/base.constants";
import {useForm} from "@bs/core/components/ui/form/hooks/useForm";
import {useNotification} from "@bs/core/hooks/useNotification";
import lodash from 'lodash'

type Props = {
    data: PromoFormType
}

const ClientPromoForm: React.FC<Props> = ({ data  }) => {
    const form = useForm('main')
    const [items, setItems] = useStateTabStorage('items', lodash.map(data?.values?.items, (_, rate_id) => parseInt(rate_id)))
    const notification = useNotification()

    const transformFinishValue = (values) => {
        return {
            ...values,
            starts_at: values?.starts_at?.format(DATE_FORMAT_DB),
            expires_at: values?.expires_at?.format(DATE_FORMAT_DB),
            is_active: values.is_active === 1
        }
    }

    useEffect(() => {
        form.addEvent('validate', (error) => {
            if (error?.items) {
                notification.warning({
                    message: 'Необходимо добавить абонплату',
                    pauseOnHover: true,
                    duration: 5
                })
            }
        })
    }, []);

    return (
        <FormRecord
            form={form}
            labelCol={{ span: 6 }}
            wrapperCol={{ span: 18 }}
            initialValues={data?.values}
            id={data?.values?.id}
            service={promoService}
            transformFinishValue={transformFinishValue}
            actions={(saveBtn, backBtn) => (
                <Card style={{marginTop: 20}}>
                    <Flex justify="space-between">
                        {saveBtn}
                        {backBtn}
                    </Flex>
                </Card>
            )}
        >
            <Card>
                <Row>
                    <Col span={12}>
                        <Input label={Lang.get('model.Promo.name')} name="name"/>
                        <DatePicker label={Lang.get('model.Promo.starts_at')} name="starts_at"/>
                        <DatePicker label={Lang.get('model.Promo.expires_at')} name="expires_at"/>
                        <RadioGroup
                            label={Lang.get('model.Promo.is_active')}
                            name="is_active"
                            optionType="button"
                            defaultValue={1}
                            options={[
                                {value: 1, label: 'Да'},
                                {value: 0, label: 'Нет'}
                            ]}
                        />
                    </Col>
                </Row>
            </Card>
            <Card style={{marginTop: 20}}>
                <Row>
                    <Col span={24}>
                        <ClientPromoItemsTable
                            rates={data.options.rates}
                            items={items}
                            setItems={setItems}
                            form={form}
                        />
                    </Col>
                </Row>
            </Card>
        </FormRecord>
    )
}

export default ClientPromoForm
