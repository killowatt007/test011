import {Button as AntButton, ButtonProps as AntButtonProps} from "antd";
import Entity from "@bs/core/components/Entity";

export interface ButtonProps extends AntButtonProps {
    color?: 'primary' | 'error' | 'saccess' | 'default'
    label?: string
}

export default function Button(props: ButtonProps) {
    const {
        className,

        color = 'primary',
        type = 'primary',
        label,
        children,
        ...otherProps
    } = props
    const childrenProps: any = {...otherProps}
    const classes = []

    if (className)
        classes.push(className)
    if (color)
        classes.push('color-'+ color)

    return (<>
        <Entity {...childrenProps}>
            {(props) => (
                <AntButton
                    {...props}
                    className={classes.join(' ')}
                    type={type}
                >
                    {children ?? label}
                </AntButton>
            )}
        </Entity>
    </>);
}
