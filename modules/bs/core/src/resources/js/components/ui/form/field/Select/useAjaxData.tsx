import {useFormInstance} from "@bs/core/components/ui/form/hooks/useFormInstance";
import {useEffect} from "react";

export const useAjaxData = (ajaxData, setOptions, name, props) => {
    const { onSearch, onClear } = props
    const form = useFormInstance()

    useEffect(() => {
        if (ajaxData && form) {
            form.addEvent('resetFields', () => setOptions([]))
        }
    }, [])

    if (ajaxData) {
        props.onSearch = async (value) => {
            setOptions(await ajaxData(value.trim()))
            onSearch?.(value)
        }

        props.onClear = () => {
            setOptions([])
            onClear?.()
        }
    }
}
