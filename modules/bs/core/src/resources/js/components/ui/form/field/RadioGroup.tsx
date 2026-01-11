import {Radio as AntRadio} from "antd";
import Field, {FormItemProps} from "@bs/core/components/ui/form/field/Field";
import {RadioGroupProps} from "antd/es/radio/interface";

interface PropsType extends RadioGroupProps, FormItemProps {
}

const RadioGroup: React.FC<PropsType> = (props) => {
    const {
        ...otherProps
    } = props
    const fieldProps: any = {...otherProps}

    fieldProps.getValue = value => value.target.value

    return (<>
        <Field {...fieldProps}>
            {(props) => <AntRadio.Group {...props} />}
        </Field>
    </>);
}

export default RadioGroup
