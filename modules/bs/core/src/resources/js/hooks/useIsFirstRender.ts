import {useEffect, useState} from "react"

export function useIsFirstRender() {
    const [flag, setFlag] = useState(true)

    useEffect(() => {
        setFlag(false)
    }, [])

    return flag
}
