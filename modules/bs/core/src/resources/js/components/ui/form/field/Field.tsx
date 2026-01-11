import { FormItemProps as AntFormItemProps } from "antd"
import Actor from "@bs/core/components/Actor"
import FormItem from "@bs/core/components/ui/form/FormItem"
import { useFormInstance } from "@bs/core/components/ui/form/hooks/useFormInstance"
import useOpenPanel from "@bs/core/components/openPanel/hooks/useOpenPanel"
import {ValidateStatus} from "antd/es/form/FormItem";
import {useMemo} from "react";
import arrayHelper from "@bs/core/helpers/array.helper";

export type FieldParentProps = {
    name: string
    getStorageKeys: (key: string) => any[] | null
}

export interface FormItemProps {
    name?: AntFormItemProps["name"]
    label?: AntFormItemProps["label"]
    wrapperCol?: AntFormItemProps["wrapperCol"]
    styleItem?: any
    validateStatus?: ValidateStatus
}

export interface FieldProps {
    getValue: (value) => any
    setValue: (value) => any
    defaultValue: any
    onChange: Function
}

const Field: React.FC<FieldProps & FormItemProps> = (props) => {
    const {
        getValue,
        setValue,

        defaultValue,
        onChange,
        children,
        ...otherProps
    } = props

    const { storage } = useOpenPanel().getTab()
    const form = useFormInstance()

    const _getValue = value => getValue ? getValue(value) : value
    const _setValue = value => setValue ? setValue(value) : value

    const isStorage = () => form?.storeOpenPanel !== false && props.name

    const getStorageKeys = (key = '__value__') => {
        if (!props.name) return null
        const name = Array.isArray(props.name) ? props.name : [props.name]

        return [
            ...(form ? form.getStorageKeys(name, 'fields') : name),
            ...(key ? [key] : [])
        ]
    }

    const getInitialValue = () => {
        let value: any

        if (isStorage()) {
            const key = getStorageKeys()

            if (key) {
                const storageValue = storage.get(key)

                if (storageValue !== undefined) {
                    value = storageValue
                }
            }
        }

        if (value === undefined) {
            value = arrayHelper.get(form?.initialValues, props.name, defaultValue)
        }

        return _setValue(value)
    }

    const fieldProps = {
        ...otherProps,
        onChange: value => {
            const _value = _getValue(value)

            if (props.name) {
                form?.fireEvent('field.onChange', [props.name, _value])
            }

            if (isStorage()) {
                const key = getStorageKeys()
                if (key) {
                    storage.set(key, _value)
                }
            }

            onChange?.(value)
        }
    }

    return (
        <Actor {...fieldProps}>
            {(props) => {
                const {
                    // childrenProps
                    style,

                    // formItemProps
                    name = null,
                    label = null,
                    wrapperCol = null,
                    labelCol = null,
                    help,
                    validateStatus,
                    styleItem,
                    // изменяем значение которое попадает в поле
                    getValueProps,

                    ...otherProps
                } = props

                const childrenProps: any = { ...otherProps, style }
                const formItemProps: AntFormItemProps = { name, label, wrapperCol, labelCol, help, validateStatus, getValueProps, style: styleItem }
                const parentArgs = {name, getStorageKeys}

                if (form && name) {
                    const nameString = useMemo(() => typeof name === 'string' ? name : name.join('.') )

                    formItemProps.validateStatus = form.validateData?.[nameString] ? 'error' : formItemProps.validateStatus

                    return (
                        <FormItem
                            {...formItemProps}
                            initialValue={getInitialValue()}
                        >
                            {children(childrenProps, parentArgs)}
                        </FormItem>
                    )
                } else {
                    return children({
                        ...childrenProps,
                        defaultValue: getInitialValue()
                    }, parentArgs)
                }
            }}
        </Actor>
    )
}

export default Field
