import {Form} from 'antd'
import {prepareForm} from "@bs/core/components/ui/form/hooks/useForm";

export function useFormInstance() {
    const form = Form.useFormInstance()
    return form ? prepareForm(form) : null
}
