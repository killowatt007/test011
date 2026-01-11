import {Tabs as AntTabs, TabsProps} from "antd";

interface PropsType extends TabsProps {
    onChange: Function
    style: any
    defaultActiveKey: any
    type: any
    items: any
}

const Tabs: React.FC<PropsType> = (props) => {
    const {
        ...otherProps
    } = props
    const tabsProps: any = {...otherProps}

    return (<>
        <AntTabs {...tabsProps}/>
    </>)
}

export default Tabs
