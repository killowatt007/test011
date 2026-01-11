import React, {useState} from 'react';
import {
    MenuFoldOutlined,
    MenuUnfoldOutlined,
    DownOutlined,
    BellOutlined,
    HistoryOutlined
} from '@ant-design/icons';
import {Avatar, Badge, Button, Dropdown, Layout, MenuProps} from 'antd';
import OpenPanel from "@bs/core/components/openPanel/OpenPanel";
import MenuMain from "@bs/core/layouts/auth/MenuMain";
import { LiaUserTieSolid } from "react-icons/lia";
import { LuLogOut } from "react-icons/lu";
import LinkTab from "@bs/core/components/LinkTab";
import {route} from "ziggy-js";
import app from "@bs/core/Config";
import {authService} from "@bs/core/services/auth.service";
import useGlobal from '@bs/core/hooks/useGlobal'

const { Header, Sider, Content } = Layout;

type PropsType = {
    children: any
}

const AuthenticatedLayout: React.FC<PropsType> = ({ children }) => {
    const [collapsed, setCollapsed] = useState(false)
    const global = useGlobal()
    const notificationCount = global.module['dl:notification'].count

    const handleLogout = () => {
        authService.logout().then(() => {
            window.location.href = route('login')
        })
    }

    const items: MenuProps['items'] = [
        {
            key: 'logout',
            label: <div onClick={handleLogout}>Выйти</div>,
            icon: <LuLogOut />
        }
    ];

    return (
        <Layout className='main'>
            <Sider width="250" className="sider-left" trigger={null} collapsible collapsed={collapsed}>
                <div className="logo">
                    <div className="layer">
                        {collapsed ? 'DL' : 'DomofonLight'}
                        <div className="sub">base.</div>
                    </div>
                </div>
                <MenuMain/>
            </Sider>
            <Layout>
                <Header>
                    <Button
                        className="menu-header-collapse"
                        type="text"
                        icon={collapsed ? <MenuUnfoldOutlined/> : <MenuFoldOutlined/>}
                        onClick={() => setCollapsed(!collapsed)}
                    />
                    <div className="right">
                        <div className="items">
                            {/*<div className="item">*/}
                            {/*    <Button shape="circle" icon={<SearchOutlined/>}/>*/}
                            {/*/!*</div>*!/ @@@-*/}
                            <div className="item">
                                <LinkTab path="journalEvent.index" position="end">
                                    <Button shape="circle" icon={<HistoryOutlined/>}/>
                                </LinkTab>
                            </div>
                            <div className="item">
                                <LinkTab path="dashboard.index">
                                    <Badge count={notificationCount}>
                                        <Button shape="circle" icon={<BellOutlined/>}/>
                                    </Badge>
                                </LinkTab>
                            </div>
                        </div>

                        <Dropdown menu={{items}} trigger="click">
                            <div className="user">
                                <div className="info">
                                    { app.auth.user.name }
                                    <div className="role">
                                        { app.enums.staffRole.label(app.auth.user.role) }
                                    </div>
                                </div>
                                <Avatar className="icon" icon={<LiaUserTieSolid/>} size={48}/>
                                <DownOutlined/>
                            </div>
                        </Dropdown>
                    </div>
                </Header>
                <OpenPanel/>
                <Content className="content">
                    {children}
                </Content>
            </Layout>
        </Layout>
    );
};

export default AuthenticatedLayout;

