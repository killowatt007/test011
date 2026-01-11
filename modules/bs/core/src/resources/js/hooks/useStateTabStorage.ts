import {useEffectRender} from "@bs/core/hooks/useEffectRender";
import useStateTabStorageRead from "@bs/core/hooks/useStateTabStorageRead";
import useOpenPanel from "@bs/core/components/openPanel/hooks/useOpenPanel";

export default function useStateTabStorage(key, defaultValue, firstRenderStore = false) {
    const {storage} = useOpenPanel().getTab()
    const [state, setState] = useStateTabStorageRead(key, defaultValue)

    useEffectRender((isFirstRender) => {
        if (key && (!isFirstRender || firstRenderStore)) {
            storage.set(key, state)
        }
    }, [state], false);

    return [state, setState]
}


