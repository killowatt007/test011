import Entity from "@bs/core/components/Entity";

export default function Actor(props) {
    const {
        children,
        ...otherProps
    } = props
    const entityProps: any = {...otherProps}

    return (<>
        <Entity {...entityProps}>
            {(props) => children(props)}
        </Entity>
    </>);
}
