import React from "react"
import { Row, Col } from "antd"
import { fragmentBuilder } from '@bs/core/fragmentBuilder'

interface PageRendererProps {
    alias: string
    data: any
}

export const FragmentBuilder: React.FC<PageRendererProps> = ({alias, data}) => {
    const rows = fragmentBuilder.build(alias)

    return (
        <>
            {rows.map((row, rowIndex) => (
                <Row
                    key={rowIndex}
                    gutter={16}
                >
                    {row.items.map((item, colIndex) => {
                        const Component = item.component
                        const componentData = data[item.key] ?? null

                        return (
                            <Col
                                key={colIndex}
                                span={item.size * 2}
                            >
                                <Component data={componentData}/>
                            </Col>
                        )
                    })}
                </Row>
            ))}
        </>
    )
}
