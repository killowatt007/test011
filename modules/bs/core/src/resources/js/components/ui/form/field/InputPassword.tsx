import {Input as AntInput, InputProps} from "antd";
import Field, {FormItemProps} from "@bs/core/components/ui/form/field/Field";

interface PropsType extends InputProps, FormItemProps {
}

const InputPassword: React.FC<PropsType> = (props) => {
    const {
        ...otherProps
    } = props
    const fieldProps: any = {...otherProps}

    fieldProps.getValue = value => value.target.value

    return (<>
        <Field {...fieldProps}>
            {(props) => <AntInput.Password {...props} />}
        </Field>
    </>);
}

export default InputPassword
