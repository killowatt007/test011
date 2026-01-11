import {DatePicker as AntDatePicker} from "antd";
import Field, {FormItemProps} from "@bs/core/components/ui/form/field/Field";
import {DATE_FORMAT_DB_WITH_TIME, DATE_FORMAT_FORM} from "@/constants/base.constants";
import dayjs, {Dayjs} from "dayjs";
import {RangePickerProps} from "antd/es/date-picker";

interface PropsType extends Omit<RangePickerProps, "name">, FormItemProps {
}

const DateRangePicker: React.FC<PropsType> = (props) => {
    const {
        style = {width: 280},
        placeholder = ['С', 'По'],
        format = DATE_FORMAT_FORM,

        ...otherProps
    } = props
    const fieldProps: any = {...otherProps, format, style, placeholder}

    fieldProps.getValue = (value: [Dayjs, Dayjs]) => value ? [value[0].format(DATE_FORMAT_DB_WITH_TIME), value[1].format(DATE_FORMAT_DB_WITH_TIME)] : undefined
    fieldProps.setValue = (value: [string, string]) => value && [dayjs(value[0], DATE_FORMAT_DB_WITH_TIME), dayjs(value[1], DATE_FORMAT_DB_WITH_TIME)]

    fieldProps.getValueProps = (value: [string, string]) => ({ value: value && [dayjs(value[0], DATE_FORMAT_DB_WITH_TIME), dayjs(value[1], DATE_FORMAT_DB_WITH_TIME)] })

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

                return <AntDatePicker.RangePicker {...inputProps}/>
            }}
        </Field>
    </>);
}

export default DateRangePicker
