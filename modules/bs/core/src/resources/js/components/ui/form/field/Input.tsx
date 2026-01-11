import {AutoComplete as AntAutoComplete, AutoCompleteProps, Input as AntInput, InputProps} from "antd";
import Field, {FieldProps, FormItemProps} from "@bs/core/components/ui/form/field/Field";

interface Props extends InputProps {
    complete?: AutoCompleteProps
    prefixGray?: string
}

interface InputFieldProps extends Props, FormItemProps {
    prefix?: any
    defaultValue?: any
}

const Input: React.FC<InputFieldProps> = (props) => {
    const fieldProps: FieldProps & InputFieldProps = {
        ...props,
        getValue: value => value.target.value
    }

    return (
        <Field {...fieldProps}>{(props: Props) => {
            const {
                complete,
                prefixGray,
                ...inputProps
            } = props

            if (prefixGray) {
                inputProps.prefix = <div style={{color: '#bfbfbf'}}>{prefixGray}:</div>
            }

            return complete ? (
                <AntAutoComplete {...complete}>
                    <AntInput {...inputProps} />
                </AntAutoComplete>
            ) : (
                <AntInput {...inputProps} />
            )
        }}</Field>
    )
}

export default Input
