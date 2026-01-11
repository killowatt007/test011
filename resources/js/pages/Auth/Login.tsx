import React from "react";
import Form from "@bs/core/components/ui/form/Form";
import Input from "@bs/core/components/ui/form/field/Input";
import Button from "@bs/core/components/ui/button/Button";
import {Typography} from 'antd';
import InputPassword from "@bs/core/components/ui/form/field/InputPassword";
import { SiAdguard } from "react-icons/si";
import {useNotification} from "@bs/core/hooks/useNotification";
import {authService} from "@bs/core/services/auth.service";
import {route} from "ziggy-js";
import {useAppDispatch} from "@bs/core/hooks/redux";
import {setActiveTab} from "@bs/core/store/reducers/tabsSlice";

export default function Login(props) {
    const notification= useNotification()
    const dispatch = useAppDispatch()

    const submit = (values) => {
        authService.login(values).then(() => {
            dispatch(setActiveTab('home'))
            window.location.href = route('dashboard.index')
        }).catch(() => {
            notification.warning({
                message: 'Неправильный логин или пароль',
                pauseOnHover: true,
                duration: 5
            })
        })
    }

    return (
        <div className="page-login">
            <div className="form-container">
                <div>
                    <Typography.Title>Вход в личный кабинет</Typography.Title>
                    <Form
                        onFinish={submit}
                        layout="vertical"
                        storeOpenPanel={false}
                    >
                        <Input label="Логин" name="login"/>
                        <InputPassword label="Пароль" name="password"/>
                        <Button size="large" type="primary" htmlType="submit">Войти</Button>
                    </Form>
                </div>
            </div>
            <div className="logo-container">
                <div className="img img-1"><img src="/images/grid-01.svg"/></div>
                <div className="logo">
                    <SiAdguard/>
                    DOMOFONLIGHT
                    <div className="sub">base.</div>
                </div>
                <div className="img img-2"><img src="/images/grid-01.svg"/></div>
            </div>
        </div>
    );
}
