import React, {useMemo} from "react";
import TweenOne from "rc-tween-one";

type Props = {
    children: React.ReactNode
    animate: boolean
}

const TweenOneData: React.FC<Props> = ({children, animate}) => {
    const opacity = useMemo(() => animate ? 0 : 1, [])

    return (<>
        <TweenOne
            style={{opacity}}
            animation={{opacity: 1, duration: 300}}
        >
            {children}
        </TweenOne>
    </>)
}

export default TweenOneData
