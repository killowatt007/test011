import dayjs from "dayjs";
import 'dayjs/locale/ru'
import {DATE_FORMAT, DATE_FORMAT_DB, DATE_FORMAT_DB_WITH_TIME, DATE_FORMAT_WITH_TIME} from "@/constants/base.constants";

type PropsType = {
    value: string
    withTime?: boolean
}

const Date: React.FC<PropsType> = ({ value, withTime = false }) => {
    const format = withTime ? DATE_FORMAT_WITH_TIME : DATE_FORMAT
    const format_db = withTime ? DATE_FORMAT_DB_WITH_TIME : DATE_FORMAT_DB

    return (
        value
            ? dayjs(value, format_db).locale('ru').format(format)
            : ''
    )
}

export default Date
