import Table from "@bs/core/components/ui/table/Table";
import React, {useMemo} from "react";
import Lang from "@bs/core/Lang";
import {Flex, TableColumnProps} from "antd";
import Select from "@bs/core/components/ui/form/field/Select";
import {OptionProps} from "@/types/global.type";
import InputNumber from "@bs/core/components/ui/form/field/InputNumber";
import useStateTabStorage from "@bs/core/hooks/useStateTabStorage";
import ClientPromoItemsActions from "@/pages/Client/Promo/Partials/ClientPromoItemsActions";
import {FormInstanceProps} from "@bs/core/components/ui/form/hooks/useForm";

type PropsType = {
    rates: OptionProps[]
    items: any[]
    setItems: Function
    form: FormInstanceProps
}

const ClientPromoItemsTable: React.FC<PropsType> = (props) => {
    const { items, setItems, form, ...otherProps} = props
    const [rates, setRates] = useStateTabStorage('rates', otherProps.rates.map(item => ({
        ...item,
        disabled: items.includes(item.value)
    })))

    const addItems = (id) => {
        const rate = rates.find(item => item.value === id)

        setRates(prev => prev.map(item => ({
            value: item.value,
            label: item.label,
            disabled: item.value === id ? true : item?.disabled
        })))

        setItems(prev => ([rate.value, ...prev]))
    }

    const handleRemove = (id) => {
        setRates(prev => prev.map(item => ({
            value: item.value,
            label: item.label,
            disabled: item.value === id ? false : item?.disabled
        })))

        setItems(prev => prev.filter(item => item !== id))

        form.setFieldValue(['items', id, 'required_payment'], undefined)
        form.setFieldValue(['items', id, 'promo_amount'], undefined)
    }

    const handleChangeRate = (value) => addItems(value)

    const columns: TableColumnProps[] = [
        {dataIndex: 'rate', title: Lang.get('model.PromoItem.rate_id'), width: 200},
        {dataIndex: 'required_payment', title: Lang.get('model.PromoItem.required_payment'), width: 150},
        {dataIndex: 'promo_amount', title: Lang.get('model.PromoItem.promo_amount'), width: 150},
        {dataIndex: 'actions'}
    ]

    const dataSource = useMemo(() => (items.map(rateId => ({
        rate: rates.find(item => item.value === rateId).label,
        required_payment: <InputNumber labelCol={0} wrapperCol={24} name={['items', rateId.toString(), 'required_payment']}/>,
        promo_amount: <InputNumber labelCol={0} wrapperCol={24} name={['items', rateId.toString(), 'promo_amount']}/>,
        actions: <Flex justify="flex-end"><ClientPromoItemsActions rateId={rateId} onRemove={handleRemove}/></Flex>
    }))), [items])

    return (<>
        <Select
            onChange={handleChangeRate}
            allowClear={false}
            placeholder="Добавить абонплату"
            style={{width: 250}}
            value={null}
            options={rates}
        />
        <Table
            name="list"
            dataSource={dataSource}
            columns={columns}
            className="input-control-margin-none"
        />
    </>)
}

export default ClientPromoItemsTable
