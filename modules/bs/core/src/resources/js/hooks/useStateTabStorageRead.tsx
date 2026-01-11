import {useState} from "react";
import useOpenPanel from "@bs/core/components/openPanel/hooks/useOpenPanel";

export default function useStateTabStorageRead(key, defaultValue) {
    const {storage} = useOpenPanel().getTab()
    const getDefaultValue = () => {
        let result

        if (key) {
            result = storage.get(key)
        }

        return result == undefined ? defaultValue : result
    }
    const [state, setState] = useState(getDefaultValue())

    return [state, setState]
}


