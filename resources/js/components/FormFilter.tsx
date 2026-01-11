import React from "react";
import {FormInstanceProps, FormProps} from "@bs/core/components/ui/form/hooks/useForm";
import {useIsFirstRender} from "@bs/core/hooks/useIsFirstRender";
import useStateTabStorage from "@bs/core/hooks/useStateTabStorage";
import Form from "@bs/core/components/ui/form/Form";
import TweenOne from "rc-tween-one";
import {Col, Divider, Flex, Row} from "antd";
import Button from "@bs/core/components/ui/button/Button";
import {ClearOutlined, DownOutlined, FilterOutlined, UpOutlined} from "@ant-design/icons";

export interface Props extends FormProps {
    form: FormInstanceProps
    setFilter: Function
    main: any
    advanced?: any
    setPage: Function
    transformFinishValue?: (values: any) => any,
    defaults: Record<string, any>;
}

const FormFilter: React.FC<Props> = (props) => {
    const {
        form,
        transformFinishValue,
        setFilter,
        main,
        advanced,
        setPage,
        defaults = {}
    } = props
    const isFirstRender = useIsFirstRender()
    const [isAdvFilter, setIsAdvFilter] = useStateTabStorage('isAdvFilter', false)

    const handleClear = () => {
        const resetValues = (obj: any, defs: any): any =>
            Object.keys(obj).reduce((acc: any, key) => {
                if (typeof obj[key] === 'object' && obj[key] !== null) {
                    acc[key] = resetValues(obj[key], defs?.[key] ?? {})
                } else {
                    acc[key] = defs?.[key] ?? undefined
                }
                return acc
            }, {})

        form.resetFields()
        form.setFieldsValue(resetValues(form.getFieldsValue(true), defaults));
    }
    const handleFinish = (values) => {
        setFilter(transformFinishValue?.(values) ?? values)
        setPage(prevState => ({...prevState, number: 1}))
    }
    const handleAdvButtonClick = () => setIsAdvFilter(!isAdvFilter)

    return (
        <Form
            layout="horizontal"
            form={form}
            onFinish={handleFinish}
        >
            {main}
            {advanced && isAdvFilter && (
                <TweenOne
                    style={!isFirstRender ? {height: '0px', overflow: 'hidden'} : {}}
                    animation={{height: '65px', duration: 100}}
                    className="menu-sub"
                >
                    <Divider style={{ margin: '0 0 16px 0' }}/>
                    {advanced}
                </TweenOne>
            )}
            <Row>
                <Col span={12}>
                    <Flex gap={10}>
                        <Button color="default" type="default" htmlType="submit" icon={<FilterOutlined />}>Применить</Button>
                        <Button onClick={handleClear} type="default" color="default" icon={<ClearOutlined/>}/>
                    </Flex>
                </Col>
                <Col span={12} style={{display: 'flex', alignItems: 'center', justifyContent: 'end'}}>
                    {advanced && (
                        <Button
                            className="adv-filter"
                            onClick={handleAdvButtonClick}
                            color="default"
                            type="default"
                            icon={!isAdvFilter ? <DownOutlined/> : <UpOutlined/>}>
                            Расширенный фильтр
                        </Button>
                    )}
                </Col>
            </Row>
        </Form>
    )
}

export default FormFilter
