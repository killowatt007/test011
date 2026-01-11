import {DatePicker as AntDatePicker, DatePickerProps} from "antd";
import Field, {FormItemProps} from "@bs/core/components/ui/form/field/Field";
import {DATE_FORMAT_DB, DATE_FORMAT_DB_WITH_TIME, DATE_FORMAT_FORM} from "@/constants/base.constants";
import dayjs from "dayjs";

interface PropsType extends DatePickerProps, FormItemProps {
}

const DatePicker: React.FC<PropsType> = (props) => {
    const {
        style = {width: 150},
        format = DATE_FORMAT_FORM,

        ...otherProps
    } = props
    const fieldProps: any = {...otherProps, format, style}

    fieldProps.getValue = (value) => value && value.format(DATE_FORMAT_DB_WITH_TIME)
    fieldProps.setValue = (value) => value && dayjs(value)
    fieldProps.getValueProps = (value) => ({ value: value && dayjs(value) })

    return (<>
        <Field {...fieldProps}>
            {(props) => {
                const {
                    prefixGray,
                    ...inputProps
                } = props

                if (prefixGray) {
                    inputProps.prefix = <div style={{color: '#bfbfbf'}}>{prefixGray}:</div>
                }

                return <AntDatePicker {...inputProps}/>
            }}
        </Field>
    </>);
}

export default DatePicker
