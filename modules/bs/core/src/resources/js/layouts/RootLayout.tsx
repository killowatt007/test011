import React, {useEffect} from 'react';
import {usePage} from "@inertiajs/react";
import {addTab, removeAllTabs, setActiveTab, updateTab} from "@bs/core/store/reducers/tabsSlice";
import {useAppDispatch, useAppSelector} from "@bs/core/hooks/redux";
import {route} from "ziggy-js";
import {rowTab} from "@bs/core/components/openPanel/config";
import useGlobal from '@bs/core/hooks/useGlobal'

type Props = {
    children: React.ReactNode
}

const RootLayout: React.FC<Props> = ({ children }) => {
    const dispatch = useAppDispatch()
    const page = usePage()
    const global = useGlobal()
    const {activeTab, tabs} = useAppSelector(state => state.tabs)

    const __openPanel = global.module['bs:core'].openPanel
    const openPanel = page.props.openPanel ?? {}

    useEffect(() => {
        if (__openPanel?.checkAgent === false) {
            dispatch(removeAllTabs())
            window.location.href = route('login')
        }

        if (__openPanel?.tab) {
            if (__openPanel.tab.newTabId) {
                const pathName = route().current()
                const pathParams = route().params
                const path = [pathName]

                if (Object.keys(pathParams).length) {
                    path.push(pathParams)
                }

                dispatch(addTab({
                    tab: rowTab({
                        id: __openPanel.tab.newTabId,
                        path: path,
                        label: openPanel.label,
                        sub: openPanel?.sub,
                        status: 'visible'
                    }),
                    position: 'end'
                }))
            }
            else if(__openPanel.tab.newActiveTabId) {
                dispatch(setActiveTab(__openPanel.tab.newActiveTabId))
            }
        }
        else {
            // window.scrollTo(0, activeTab.scrollY) // @@@

            if (activeTab.status != 'visible') {
                dispatch(updateTab({...activeTab, label: openPanel.label, sub: openPanel?.sub, status: 'visible'}))
            }
        }
    }, [page.props]);

    return (<>{ children }</>);
};

export default RootLayout;
