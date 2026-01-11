import {FaCog} from "react-icons/fa";
import {Sync} from "@/components/icons/Sync";

export function DataProcess(props) {
    const {
        className = '',
        ...otherProps
    } = props
    const iconProps: any = {...otherProps}

    iconProps.className = 'DataProcess ' + className

    return (
        <div {...iconProps}>
            <div className="wrapper">
                <FaCog className="FaCog"/>
                <Sync/>
            </div>
        </div>
    )
}
