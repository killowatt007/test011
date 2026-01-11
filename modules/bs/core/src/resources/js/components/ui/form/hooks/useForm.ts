import {Form, FormInstance, FormProps as AntFormProps} from 'antd'
import useOpenPanel from "@bs/core/components/openPanel/hooks/useOpenPanel";
import {createEventEmitter, EventEmitter} from "@bs/core/eventEmitter";
import arrayHelper from "@bs/core/helpers/array.helper";

export interface FormProps extends AntFormProps {
    storeOpenPanel?: boolean
    validateData?: object
    form?: FormInstanceProps
}

export interface FormInstanceProps extends FormInstance, EventEmitter {
    name: string
    props: FormProps
    validateData: object
    initialValues: object
    isValidField: (name) => boolean
    storeOpenPanel: boolean
    getStorageKeys: (name: string, prefixKey: string, suffixKey: string) => any[] | null
    getStorageInitial: () => any
}

export const prepareForm = (form, name): FormInstanceProps => {
    const {storage} = useOpenPanel().getTab()

    if (!('getStorageKeys' in form)) {
        const { resetFields, setFieldValue, getFieldsValue } = form

        Object.assign(form, createEventEmitter(), {
            name,
            getStorageInitial() {
                const values: any = {}

                if (form.name) {
                    (function deepInit(obj, prefix = null) {
                        Object.entries(obj).forEach(([subKey, subVal]) => {
                            const fullKey = prefix ? `${prefix}.${subKey}` : subKey

                            if (subVal?.__value__ !== undefined) {
                                arrayHelper.set(values, fullKey, subVal.__value__)
                            } else if (typeof subVal === 'object') {
                                deepInit(subVal, fullKey)
                            }
                        })
                    })(storage.get([form.name, 'fields'], {}))
                }

                return values
            },
            getFieldsValue(paths) {
                return {...form.getStorageInitial(), ...(form.props ? getFieldsValue(paths) : {})}
            },
            getStorageKeys(name, prefixKey, suffixKey) {
                if (!name) return null
                return [
                    ...(form.name ? [form.name, prefixKey].filter(Boolean) : []),
                    ...(Array.isArray(name) ? name : [name]),
                    ...(suffixKey ? [suffixKey] : [])
                ]
            },
            resetFields() {
                // const emptyFields = Object.keys(form.getFieldsValue()).reduce((acc, key) => {
                //     acc[key] = undefined
                //     return acc
                // }, {})
                // form.setFieldsValue(emptyFields)

                resetFields()

                if (form.name)
                    storage.remove([form.name, 'fields'])

                form.fireEvent('resetFields')
            },
            setFieldValue(name, value) {
                storage.set(form.getStorageKeys(name, 'fields', '__value__'), value)
                setFieldValue(name, value)
            }
        })
    }

    return form
}

export function useForm(name: string, formInstance?: FormInstanceProps) {
    const [form] = Form.useForm(formInstance)
    return prepareForm(form, name)
}
