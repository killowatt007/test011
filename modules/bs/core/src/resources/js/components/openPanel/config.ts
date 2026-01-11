import {v4 as uuidv4} from "uuid";
import app from "@bs/core/Config";

export type TabType = {
    id: string
    label: string
    path: string
    sub: string
    status: 'draft' | 'visible' | 'reload'
    isCopy: boolean
    referral: string
    parent: string
    scrollY: number
}

export type OpenPanelTabType = {
    data: TabType
}

const glueKey = path => Array.isArray(path) ? path.join('.') : path
const getPrefix = () => 'openPanel.'+app.auth.user?.id

export const setLocalStorage = (key, value) => {
    value = key == 'activeTab' ? value : JSON.stringify(value)
    localStorage.setItem(getPrefix()+'.'+glueKey(key), value)
}
export const getLocalStorage = (key) => {
    const item = localStorage.getItem(getPrefix()+'.'+glueKey(key))
    return item ? (key == 'activeTab' ? item : JSON.parse(item)) : null
}

export const removeLocalStorage = (key) => {
    localStorage.removeItem(getPrefix()+'.'+glueKey(key))
}

export const rowTab = (data: TabType): TabType => {
    return {
        ...data,
        path: Array.isArray(data.path) ? data.path: [data.path],
        id: data.id ?? uuidv4(),
        label: data.label ?? '',
        sub: data.sub ?? '',
        status: data.status ?? 'draft',
        isCopy: data.isCopy ?? true,
        referral: data.referral ?? '',
        parent: data.parent ?? '',
        scrollY: data.scrollY ?? 0,
    }
}
