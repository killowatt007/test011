import {Dropdown as AntDropdown} from "antd";
import Entity from "@bs/core/components/Entity";
import {DropdownButtonProps} from "antd/es/dropdown";
import Button, {ButtonProps} from "@bs/core/components/ui/button/Button";
import {
    MoreOutlined
} from "@ant-design/icons";

interface PropsType extends DropdownButtonProps {
    button?: ButtonProps
}

export default function DropdownButton(props: PropsType) {
    const {
        onClick,
        button = {
            type: "primary",
            color: "primary"
        },
        children,
        ...otherProps
    } = props
    const childrenProps: any = {...otherProps}

    return (<>
        <Entity {...childrenProps}>
            {(props) => (
                <AntDropdown.Button
                    {...props}
                    buttonsRender={(buttons) => ([
                        <Button onClick={onClick} {...button}>{children}</Button>,
                        <Button {...button} icon={<MoreOutlined />}/>
                    ])}
                />
            )}
        </Entity>
    </>);
}
