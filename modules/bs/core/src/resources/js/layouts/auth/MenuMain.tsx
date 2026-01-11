import {
    DashboardOutlined,
    SendOutlined,
    SettingOutlined
} from '@ant-design/icons';
import { LuUsersRound } from "react-icons/lu";
import LinkTab from "@bs/core/components/LinkTab";
import { LiaRubleSignSolid } from "react-icons/lia";
import MenuItem, {MenuItemType, SubItem} from "@bs/core/layouts/auth/MenuItem";
import {PiHouse} from "react-icons/pi";

const subClient: SubItem[][] = [[
    {
        label: 'Абоненты',
        items: [
            <LinkTab path="clients.promo">Акции</LinkTab>
        ]
    }
]]

const subSetting: SubItem[][] = [[
    {
        label: 'Настройки',
        items: [
            <LinkTab path="settings.system.index" position="end">Системные</LinkTab>,
            <LinkTab path="settings.staff.index" position="end">Сотрудники</LinkTab>,
            // <LinkTab path="clients" position="end">Организации</LinkTab>,
            <LinkTab path="settings.registryFormat.index" position="end">Форматы реестра</LinkTab>,
            // <LinkTab path="settings.receiptTemplate" position="end">Шаблоны квитанции</LinkTab>
        ]
    },
    {
        label: 'Автоматизация и сервисы',
        items: [
            <LinkTab path="clients" position="end">Телеграм боты</LinkTab>
        ]
    }
], [
    {
        label: 'Справочники',
        items: [
            // <LinkTab path="clients" position="end">Районы</LinkTab>, // @@1
            <LinkTab path="settings.catalog.street.index" position="end">Улицы</LinkTab>,
            <LinkTab path="settings.catalog.paymentMethod.index" position="end">Методы оплаты</LinkTab>,
            <LinkTab path="settings.catalog.rate.index" position="end">Абонплата</LinkTab>
        ]
    }
]]

const subBank: SubItem[][] = [[
    {
        label: 'Банк',
        items: [
            <LinkTab path="bank.loadingRegistry.index" position="end">Загрузка реестра</LinkTab>
        ]
    }
]]

const items: MenuItemType[] = [
    {path: 'dashboard.index', label: 'Главная', icon: <DashboardOutlined/>},
    {path: 'client.index', label: 'Абоненты', icon: <LuUsersRound/>, sub: subClient},
    {path: 'request.index', label: 'Заявки', icon: <SendOutlined/>},
    {label: 'Банк и касса', icon: <LiaRubleSignSolid className="LiaRubleSignSolid"/>, sub: subBank},
    {path: 'building.index', label: 'Объекты', icon: <PiHouse className="PiHouse"/>},
    {label: 'Настройки', icon: <SettingOutlined/>, sub: subSetting}
]

const MenuMain: React.FC = () => {
    return (
        <div className="main-menu">
            <ul>
                {items.map((item, i) => (
                    <MenuItem
                        key={i}
                        path={item?.path}
                        label={item.label}
                        icon={item?.icon}
                        sub={item?.sub}
                    />
                ))}
            </ul>
        </div>
    )
}

export default MenuMain

