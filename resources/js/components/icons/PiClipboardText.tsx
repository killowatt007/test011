import {SVGProps} from "react";
import { PiClipboardText as RiPiClipboardText } from "react-icons/pi";

export function PiClipboardText(props: SVGProps<SVGSVGElement>) {
    const {
        className = '',
        ...otherProps
    } = props
    const iconProps: any = {...otherProps}

    iconProps.className = 'PiClipboardText ' + className

    return <RiPiClipboardText {...iconProps}/>
}
