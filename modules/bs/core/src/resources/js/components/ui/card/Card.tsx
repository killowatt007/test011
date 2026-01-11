import {Card as AntCard, CardProps} from "antd";

interface Props extends CardProps {}

const Card: React.FC<Props> = (props) => {
    const {
        children,
        actions,

        ...otherProps
    } = props
    const cardProps: any = {...otherProps}

    if (actions) {
        cardProps.title = (
            <div className="wrapper">
                {cardProps.title}
                {actions}
            </div>
        )
    }

    return (
        <AntCard {...cardProps}>
            { children }
        </AntCard>
    )
}

export default Card
