import React from 'react';
import { Layout } from 'antd';
import {Link} from "@inertiajs/react";
import {Content} from "antd/es/layout/layout";
import {route} from "ziggy-js";

const GuestLayout: React.FC = () => {
    return (
        <Layout className='min-h-screen'>
            <Content>
                <Link href={route('login')}>Log in</Link>
            </Content>
        </Layout>
    );
};

export default GuestLayout;
