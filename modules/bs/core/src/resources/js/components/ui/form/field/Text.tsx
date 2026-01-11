import {AutoCompleteProps, Input} from "antd";
import Field, {FormItemProps} from "@bs/core/components/ui/form/field/Field";
import {TextAreaProps} from "antd/es/input";

interface PropsType extends TextAreaProps, FormItemProps {
    name?: string
    label?: string
    onChange?: Function
    style?: object
    allowClear?: boolean
    placeholder?: string
    suffix?: any
    complete?: AutoCompleteProps
    rows?: number
}

const Text: React.FC<PropsType> = (props) => {
    const {
        ...otherProps
    } = props
    const fieldProps: any = {...otherProps}

    fieldProps.getValue = value => value.target.value

    return (<>
        <Field {...fieldProps}>
            {(props) => <Input.TextArea {...props} />}
        </Field>
    </>)
}

export default Text
