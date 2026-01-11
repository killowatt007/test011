import stringHelper from "@bs/core/helpers/string.helper";

interface PropsType {
    text: string
    maxLength: number
}

const TruncateText: React.FC<PropsType> = ({text, maxLength}) => {
    return stringHelper.truncate(text, maxLength)
}

export default TruncateText
