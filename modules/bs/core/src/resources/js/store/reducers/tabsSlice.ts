import { createSlice, PayloadAction } from "@reduxjs/toolkit"
import {
    getLocalStorage,
    removeLocalStorage,
    rowTab,
    setLocalStorage,
    TabType
} from "@bs/core/components/openPanel/config";
import {TabPositionType} from "@bs/core/tabRouter";

interface TabsState {
    tabs: TabType[]
    activeTab: TabType | null
}

const getDefaultStoreValue = () => {
    const tabs = [rowTab({id: 'home', path: 'dashboard.index', status: 'visible'})]
    let activeTab = 'home'

    return [
        {key: 'tabs', data: tabs},
        {key: 'activeTab', data: activeTab}
    ]
}

const getDefaultValue = (): TabsState => {
    const result: TabsState = {}

    getDefaultStoreValue().map(props => {
        const storage = getLocalStorage(props.key)
        let value: any = storage ?? props.data

        if (props.key == 'activeTab') {
            value = result.tabs.find(tab => tab.id === value)
        }

        if (storage === null) {
            let storageValue = value

            if (props.key == 'activeTab')
                storageValue = value.id

            setLocalStorage(props.key, storageValue)
        }

        result[props.key] = value
    })

    return result
}

const tabsSlice = createSlice({
    name: "openPanel.tabs",
    initialState: getDefaultValue(),
    reducers: {
        updateAllTabs: (state, action: PayloadAction<{active: string, over: string}>) => {
            state.tabs = action.payload

            state.tabs.map(tab => {
                if (tab.id === state.activeTab.id) {
                    state.activeTab = tab
                }
            })

            setLocalStorage('tabs', state.tabs)
        },
        addTab: (state, action: PayloadAction<{ tab: TabType, position?: TabPositionType }>) => {
            const { tab, position } = action.payload;

            if (position === 'after') {
                const activeIndex = state.tabs.findIndex(t => t.id === state.activeTab.id);
                state.tabs.splice(activeIndex + 1, 0, tab);
            } else {
                state.tabs.push(tab);
            }

            state.activeTab = tab;

            setLocalStorage('tabs', state.tabs);
            setLocalStorage('activeTab', state.activeTab.id);
        },
        updateTab: (state, action: PayloadAction<TabType>) => {
            state.tabs = state.tabs.map(tab => tab.id === action.payload.id ? action.payload : tab)

            if (state.activeTab.id === action.payload.id) {
                state.activeTab = action.payload;
            }

            setLocalStorage('tabs', state.tabs)
        },
        removeTab: (state, action: PayloadAction<string>) => {
            state.tabs = state.tabs.filter(tab => tab.id !== action.payload)

            if (state.activeTab.id === action.payload) {
                state.activeTab = state.tabs[state.tabs.length - 1]
                setLocalStorage('activeTab', state.activeTab.id)
            }

            removeLocalStorage(['storage', action.payload])
            setLocalStorage('tabs', state.tabs)
        },
        setActiveTab: (state, action: PayloadAction<string>) => {
            state.activeTab = state.tabs.find(tab => tab.id === action.payload)
            setLocalStorage('activeTab', state.activeTab.id)
        },
        removeAllTabs: (state) => {
            state.tabs.map(tab => removeLocalStorage(['storage', tab.id]))

            getDefaultStoreValue().map(props => {
                setLocalStorage(props.key, props.data)
                state[props.key] = props.data
            })
        }
    }
})

export const {
    addTab,
    updateTab,
    removeTab,
    setActiveTab,
    updateAllTabs,
    removeAllTabs
} = tabsSlice.actions
export default tabsSlice.reducer
