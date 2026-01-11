import {useEffect, useState} from "react"
import {FormInstanceProps} from "@bs/core/components/ui/form/hooks/useForm";

export function useSetValidate(form: FormInstanceProps) {
    const [validate, _setValidate] = useState()

    useEffect(() => {
        if (!form)
            console.error('Warning: Component requires FormInstanceProps as a prop')
    }, [])

    const setValidate = (error) => {
        if (error.status == 422) {
            const errors = Object.keys(error.response.data.errors).reduce((acc, key) => {
                acc[key] = error.response.data.errors[key][0]
                return acc
            }, {})

            form?.fireEvent('validate', [errors])
            _setValidate(errors)
        }
    }

    return [validate, setValidate]
}
