import {Link as InertiaLink} from "@inertiajs/react";
import {InertiaLinkProps} from "@inertiajs/react/types/Link";
import {TabPositionType, tabRouter} from "@bs/core/tabRouter";

interface PropsType extends Omit<InertiaLinkProps, 'href'> {
    path: any
    label?: string
    target?: 'new' | 'ensure' | 'next'
    position?: TabPositionType
    isCopy?: boolean
}

const LinkTab: React.FC<PropsType> = (props) => {
    const {
        path,
        label,
        target,
        isCopy = true,
        position = 'after',

        onClick,

        children,
        ...otherProps
    } = props

    const handleClick = (e) => {
        e.preventDefault()
        tabRouter().get(path, {
            target,
            isCopy,
            position
        })

        if (onClick) {
            onClick(e)
        }
    }

    return (
        <InertiaLink
            {...otherProps}
            onClick={handleClick}
        >
            {children ?? label}
        </InertiaLink>
    )
}

export default LinkTab

