import React, {useState} from 'react';
import {Form as AntForm} from 'antd';
import {FormProps, useForm} from "@bs/core/components/ui/form/hooks/useForm";
import {useEffectRender} from "@bs/core/hooks/useEffectRender";

const Form: React.FC<FormProps> = (props) => {
    const {
        storeOpenPanel = true,
        validateData,
        initialValues = {},
        form: externalForm,

        children,
        ...otherProps
    } = props
    const formProps: any = {...otherProps}
    const form = useForm(formProps.name, externalForm)
    const [key, setKey] = useState(0)

    if (form.name)
        formProps.name = form.name

    useEffectRender(() => setKey(prevKey => prevKey + 1), [validateData])

    Object.assign(form, {
        props: props,
        storeOpenPanel: storeOpenPanel,
        validateData: validateData,
        initialValues: initialValues
    })

    return  (
        <AntForm
            {...formProps}
            key={key}
            form={form}
        >
            { children }
        </AntForm>
    );
}

export default Form;
