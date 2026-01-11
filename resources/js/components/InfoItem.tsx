import {Col, Row} from "antd"
import React from "react";

type PropsType = {
    title: any
    content: any
    spans: any[]
}

const InfoItem: React.FC<PropsType> = ({title, content, spans = []}) => {
    return (
        <Row className="info-item">
            <Col span={spans[0]} style={{color: '#828282', fontWeight: 500}}>{title}</Col>
            <Col span={spans[1]} style={{color: 'rgba(0,0,0,0.88)'}}>{content}</Col>
        </Row>
    )
}

export default InfoItem
