import {useEffect} from "react"
import {useIsFirstRender} from "@bs/core/hooks/useIsFirstRender";

export function useEffectRender(callback, deps, isFirst = true) {
    const isFirstRender = useIsFirstRender()

    useEffect(() => {
        if (!isFirstRender || !isFirst) {
            callback(isFirstRender)
        }
    }, deps)
}
