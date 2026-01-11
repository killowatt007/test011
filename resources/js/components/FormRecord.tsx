import Form from "@bs/core/components/ui/form/Form";
import {FormProps, useForm} from "@bs/core/components/ui/form/hooks/useForm";
import {useNotification} from "@bs/core/hooks/useNotification";
import {Divider, Flex} from "antd";
import Button from "@bs/core/components/ui/button/Button";
import {SaveOutlined} from "@ant-design/icons";
import {RiArrowGoBackFill} from "react-icons/ri";
import {useSetValidate} from "@bs/core/components/ui/form/hooks/useSetValidate";
import {tabRouter} from "@bs/core/tabRouter";
import {useAppSelector} from "@bs/core/hooks/redux";

interface Props extends FormProps {
    service: any
    transformFinishValue?: (values: any) => void
    id: number
    actions?: any
    onCloseTab?: (resp: any) => boolean
    onStore?: (resp: any) => void
}

const FormRecord: React.FC<Props> = (props) => {
    const {
        form: externalForm,
        service,
        transformFinishValue,
        id,
        actions,
        onCloseTab,
        onStore,

        children,
        ...formProps
    } = props
    const form = useForm(props.name, externalForm)
    const notification = useNotification()
    const [validate, setValidate] = useSetValidate(form)
    const {activeTab} = useAppSelector(state => state.tabs)

    const closeTab = (resp) => {
        if (resp) {
            if (onCloseTab?.(resp) === false) {
                return
            }
        }

        if (!id || !activeTab.parent) {
            tabRouter().close()
        } else if (activeTab.parent) {
            tabRouter().back()
        }
    }

    const onFinish = (values) => {
        const method = !id ? 'store' : 'update'
        const transformValues = transformFinishValue?.(values) ?? values
        const args = !id ? [transformValues] : [id, transformValues]

        service[method](...args)
            .then((resp) => {
                closeTab(resp)
                notification.success({
                    message: 'Успешно сохранено',
                    pauseOnHover: true,
                    duration: 3
                })

                onStore?.(resp)
            })
            .catch((error) => setValidate(error))
    }

    const renderActions = () => {
        let data = ''
        const save = <Button type="default" size="large" htmlType="submit" label="Сохранить" icon={<SaveOutlined />}/>
        const back = <Button onClick={() => closeTab()} size="large" color="default" type="default" label="Вернуться" icon={<RiArrowGoBackFill />}/>

        if (typeof actions === 'function') {
            data = actions(save, back)
        }
        else {
            data = (<>
                <Divider />
                <Flex justify="space-between">
                    {actions ? (
                        actions
                    ):(
                        <Button type="default" size="large" htmlType="submit" label="Сохранить" icon={<SaveOutlined />}/>
                    )}
                    <Button onClick={() => closeTab()} size="large" color="default" type="default" label="Вернуться" icon={<RiArrowGoBackFill />}/>
                </Flex>
            </>)
        }

        return data
    }

    return (
        <Form
            {...formProps}
            form={form}
            onFinish={onFinish}
            validateData={validate}
        >
            {children}
            {renderActions()}
        </Form>
    )
}

export default FormRecord
