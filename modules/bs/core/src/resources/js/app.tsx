import '../css/app.scss'
import './bootstrap.ts'
import { createInertiaApp } from '@inertiajs/react'
import { createRoot } from 'react-dom/client'
import React from "react";
import {QueryClientProvider} from "@tanstack/react-query";
import queryClient from "@bs/core/queryClient";
import { Provider } from "react-redux"
import {ConfigProvider} from "antd";
import locale from 'antd/locale/ru_RU';
import { router } from '@inertiajs/react'
import NProgress from 'nprogress'
import "nprogress/nprogress.css"
import {errorAlert} from "@bs/core/func";
import {store} from "@bs/core/store/store";
import app, { Modules } from '@bs/core/Config'
import { $I } from '@bs/core/safeImport'
import RootLayout from "@bs/core/layouts/RootLayout";

const appName = import.meta.env.VITE_APP_NAME || 'DomofonLight'

if (typeof window !== "undefined") {
    (window as any).$I = $I
}

NProgress.configure({
  showSpinner: false,
  speed: 500,
  minimum: 0.2
})

router.on('start', () => NProgress.start())
router.on('finish', () => NProgress.done())
router.on('invalid', (event) => {
    if (!app.config.app.debug) {
        errorAlert(event.detail.response.data)
        return false
    }
})

import.meta.glob("/modules/**/src/resources/js/listeners.ts", { eager: true })
import.meta.glob("/modules/**/src/resources/js/emitters.ts", { eager: true })

createInertiaApp({
    title: (title) => {
        title = title ? `${title} - ` : ''
        return `${title} ${appName}`
    },
    resolve: (name) => {
        const modulePages = import.meta.glob('/modules/**/resources/js/pages/**/*.tsx')
        const path = `/modules/${name}.tsx`
        const loader = modulePages[path]

        return loader().then((module: any) => {
            module.default.layout = (page: any) => (
                <RootLayout>{page}</RootLayout>
            )
            return module
        })
    },
    setup({ el, App, props }) {
        const root = createRoot(el)

        root.render(
            <Provider store={store}>
                <QueryClientProvider client={queryClient}>
                    <ConfigProvider locale={locale} theme={{
                        components: {
                            Drawer: {
                                motionDurationSlow: '0.0s'
                            }
                        }
                    }}>
                        <App {...props} />
                    </ConfigProvider>
                </QueryClientProvider>
            </Provider>
        )
    },
    progress: false
})
