import {InputNumber as AntInputNumber, InputNumberProps} from "antd";
import Field, {FieldProps, FormItemProps} from "@bs/core/components/ui/form/field/Field";

interface PropsType extends InputNumberProps, FormItemProps {
    styleInput?: any
}

const InputNumber: React.FC<PropsType> = (props) => {
    const fieldProps: FieldProps = {
        ...props,
    }

    return (<>
        <Field {...fieldProps}>
            {(props) => <AntInputNumber {...props} />}
        </Field>
    </>);
}

export default InputNumber
