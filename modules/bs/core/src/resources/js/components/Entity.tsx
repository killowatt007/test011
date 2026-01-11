export default function Entity(props) {
    const {
        children,
        ...otherProps
    } = props
    const childrenProps: any = {...otherProps}

    return children(childrenProps)
}
