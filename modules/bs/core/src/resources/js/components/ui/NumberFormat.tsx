interface PropsType {
    value: number
    money?: boolean
}

const NumberFormat: React.FC<PropsType> = ({value, money}) => {
    const showDecimals = money && value !== 0

    return value.toLocaleString('ru-RU', {
        minimumFractionDigits: showDecimals ? 2 : 0,
        maximumFractionDigits: showDecimals ? 2 : 0
    });
}

export default NumberFormat
