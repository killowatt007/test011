import {Select as AntSelect, SelectProps} from "antd";
import Field, {FieldParentProps, FieldProps, FormItemProps} from "@bs/core/components/ui/form/field/Field";
import {useHighlight} from "@bs/core/components/ui/form/field/Select/useHighlight";
import useStateTabStorage from "@bs/core/hooks/useStateTabStorage";
import {useEffectRender} from "@bs/core/hooks/useEffectRender";
import {useAjaxData} from "@bs/core/components/ui/form/field/Select/useAjaxData";
import {useSearchDelay} from "@bs/core/components/ui/form/field/Select/useSearchDelay";

interface Props extends SelectProps {
    highlight?: boolean
    searchDelay?: number
    ajaxData?: Function
    prefixGray?: string
}

export interface SelectFieldProps extends Props, FormItemProps {}

const Select: React.FC<SelectFieldProps> = (props) => {
    const fieldProps: FieldProps & SelectFieldProps = {
        ...props,
        getValue: value => value === undefined ? null : value
    }

    return (
        <Field {...fieldProps}>{(props: Props, {name, getStorageKeys}: FieldParentProps) => {
            const {
                highlight,
                ajaxData,
                searchDelay,

                showSearch = true,
                allowClear = true,
                filterOption = (input, option) => {
                    // return true
                    return option?.label.toLowerCase().includes(input.toLowerCase())
                },
                prefixGray,
                options,

                ...otherProps
            } = props

            const fieldProps = {...otherProps, showSearch, allowClear, filterOption}
            const [_options, setOptions] = useStateTabStorage(ajaxData && getStorageKeys('__options__'), options)

            if (prefixGray) {
                fieldProps.prefix = <div style={{color: '#bfbfbf'}}>{prefixGray}:</div>
            }

            useEffectRender(() => setOptions(options), [options])

            useHighlight(highlight, fieldProps)
            useAjaxData(ajaxData, setOptions, name, fieldProps)
            useSearchDelay(searchDelay, fieldProps)

            return (
                <AntSelect {...fieldProps} options={_options}/>
            )
        }}</Field>
    )
}

export default Select
