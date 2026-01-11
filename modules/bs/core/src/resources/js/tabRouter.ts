import {router} from "@inertiajs/react";
import {VisitOptions} from "@inertiajs/core/types/types";
import {getLocalStorage, rowTab, TabType} from "@bs/core/components/openPanel/config";
import {addTab, removeTab, setActiveTab, updateTab} from "@bs/core/store/reducers/tabsSlice";
import {store} from "@bs/core/store/store";
import arrayHelper from "@bs/core/helpers/array.helper";
import {route} from "ziggy-js";
import {openPanelService} from "@bs/core/services/openPanel.service";

export type TabPositionType = 'after' | 'end'

interface VisitOptionsProps extends VisitOptions {
    target?: 'new' | 'ensure' | 'next' | 'replace'
    position?: TabPositionType
    isCopy?: boolean
    onInvalid?: () => void
}

// dispatch(updateTab({...activeTab, scrollY: window.scrollY})) // @@@

// @@@
// если нажали добавить запись и вкладка открылась вконце, если мы ее не перемещали, то при закрытии вернуться к реферал, а если перемещали то на предыдущюю

export const tabRouter = () => {
    const tabs: TabType[] = getLocalStorage('tabs')
    const activeTab = tabs.find(item => item.id === getLocalStorage('activeTab'))

    const _route = (path, options: VisitOptionsProps = {}) => {
        router.visit(route(...path), options)
    }

    return {
        get(path, options: VisitOptionsProps = {}) {
            this.visit(path, {...options, method: 'get'})
        },

        post(path, options: VisitOptionsProps = {}) {
            this.visit(path, {...options, method: 'post'})
        },

        back() {
            const parentTab = tabs.find(item => item.id === activeTab.parent)

            store.dispatch(removeTab(activeTab.id))
            store.dispatch(updateTab({...parentTab, status: 'visible'}))
            store.dispatch(setActiveTab(parentTab.id))

            _route(parentTab.path, {
                headers: {
                    'Close-Tab-Id': activeTab.id
                }
            })
        },

        copy(id) {
            const copyTab = id ? tabs.find(item => item.id === id) : activeTab
            const path = copyTab.path

            store.dispatch(addTab(rowTab({path})))
            this.visit(path)
        },

        close(id) {
            const closeTab = id ? tabs.find(item => item.id === id) : activeTab

            store.dispatch(removeTab(closeTab.id))

            if (arrayHelper.isEqual(closeTab.path, activeTab.path)) {
                const toTab = tabs.slice(0, tabs.indexOf(activeTab)).reverse().find(t => t.id != closeTab.parent)
                const closeTabIds = [closeTab.id]

                store.dispatch(setActiveTab(toTab.id))

                if (closeTab.parent) {
                    store.dispatch(removeTab(closeTab.parent))
                    closeTabIds.push(closeTab.parent)
                }

                _route(toTab.path, {
                    headers: {
                        'Close-Tab-Id': closeTabIds
                    }
                })
            }
            else {
                // @@@ parent tab close
                openPanelService.closeTab({ tabId: closeTab.id })
            }
        },

        to(tabId: string) {
            const toTab = tabs.find(item => item.id === tabId)

            store.dispatch(setActiveTab(toTab.id))
            _route(toTab.path)
        },

        reload() {
            store.dispatch(updateTab({...activeTab, status: 'reload'}))
            router.reload()
        },

        visit(path, options: VisitOptionsProps = {}) {
            const {
                target: _target = 'ensure',
                position = 'after',
                isCopy,
                ...otherOptions
            } = options
            const normalizedPath = Array.isArray(path) ? path : [path]
            const headers = {}
            let target = _target

            if (target == 'ensure') {
                if (!arrayHelper.isEqual(activeTab.path, normalizedPath)) {
                    const findTabs = tabs.filter(tab => arrayHelper.isEqual(tab.path, normalizedPath))

                    if (findTabs.length) {
                        store.dispatch(setActiveTab(findTabs.pop().id))
                    } else {
                        target = 'new'
                    }
                }
                else {
                    return
                }
            }

            if (target == 'new') {
                store.dispatch(addTab({
                    tab: rowTab({
                        path: normalizedPath,
                        isCopy: isCopy
                    }),
                    position: position
                }))
            }
            else if (target == 'replace') {
                store.dispatch(removeTab(activeTab.id))
                store.dispatch(addTab({
                    tab: rowTab({
                        path: normalizedPath,
                        parent: activeTab.id,
                        isCopy: isCopy
                    }),
                    position: position
                }))

                headers['Close-Tab-Id'] = activeTab.id
            }
            else if (target == 'next') {
                store.dispatch(updateTab({...activeTab, status: 'draft'}))
                store.dispatch(addTab({
                    tab: rowTab({
                        path: normalizedPath,
                        parent: activeTab.id,
                        isCopy: isCopy
                    }),
                    position: position
                }))
            }

            _route(normalizedPath, {
                ...otherOptions,
                headers
            })
        }
    }
}
