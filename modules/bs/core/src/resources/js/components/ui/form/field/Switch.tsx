import {Switch as AntSwitch, SwitchProps} from "antd";
import Field, {FormItemProps} from "@bs/core/components/ui/form/field/Field";

interface PropsType extends SwitchProps, FormItemProps {
}

const Switch: React.FC<PropsType> = (props) => {
    const {
        ...otherProps
    } = props
    const fieldProps: any = {...otherProps}

    return (<>
        <Field {...fieldProps}>
            {(props) => <AntSwitch {...props} />}
        </Field>
    </>);
}

export default Switch
