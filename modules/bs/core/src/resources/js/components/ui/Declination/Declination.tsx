import stringHelper from "@bs/core/helpers/string.helper";
import NumberFormat from "@bs/core/components/ui/NumberFormat";

interface PropsType {
    int: number
    words: string[]
    intPosition?: 'left' | 'right'
}

const Declination: React.FC<PropsType> = (props) => {
    const {int, words, intPosition = 'left'} = props
    const word = stringHelper.declination(int, words)

    return (<>
        {intPosition == 'left' && <>{int} </>}
        <NumberFormat value={word}/>
        {intPosition == 'right' && <> {int}</>}
    </>)
}

export default Declination;
