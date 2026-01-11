import {getLocalStorage, setLocalStorage} from "@bs/core/components/openPanel/config";
import arrayHelper from "@bs/core/helpers/array.helper";

const tabObjects = {}

// @@@
export default function useOpenPanel() {
    return {
        getTab: (tabId = getLocalStorage('activeTab')) => {
            const pathKeys = ['storage', tabId]

            if (!tabObjects[pathKeys])
            {
                tabObjects[pathKeys] = {
                    storage: {
                        set: (key, value) => {
                            const data = getLocalStorage(pathKeys) ?? {}
                            setLocalStorage(pathKeys, arrayHelper.set(data, key, value))
                        },

                        get: (key, defaultValue) => {
                            const data = getLocalStorage(pathKeys)
                            return arrayHelper.get(data, key, defaultValue)
                        },

                        remove: (key) => {
                            const data = getLocalStorage(pathKeys)
                            setLocalStorage(pathKeys, arrayHelper.remove(data, key))
                        }
                    }
                }
            }

            return tabObjects[pathKeys]
        }
    }
}


