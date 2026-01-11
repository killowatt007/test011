import {useEffect, useRef, useState} from "react";
import TweenOne from "rc-tween-one";
import {CaretRightOutlined} from "@ant-design/icons";
import {Col, List, Row} from "antd";
import clsx from "clsx";
import {tabRouter} from "@bs/core/tabRouter";

export type SubItem = {
    label: string
    items: React.ReactNode[]
}

export type MenuItemType = {
    label: string
    path?: string
    icon?: React.ReactNode
    sub?: SubItem[][]
}

const MenuItem: React.FC<MenuItemType> = ({label, path, icon, sub}) => {
    const [active, setActive] = useState(false)
    const subRef = useRef<HTMLDivElement>(null)
    const liRef = useRef<HTMLLIElement>(null)
    const colSize = 24 / sub?.length
    const subWidth = 300 * sub?.length

    useEffect(() => {
        document.addEventListener("mousedown", handleClickOutside)
        return () => {
            document.removeEventListener("mousedown", handleClickOutside)
        }
    }, [])

    const getCloseTriggerTarget = (e) => e.target.closest(path ? '.arrow' : '.wrapper')

    const handleActive = () => setActive(!active)

    const handleClickOutside = (e: MouseEvent) => {
        if (!subRef.current) return

        const target = e.target as HTMLElement
        const closeTriggerTarget = getCloseTriggerTarget(e)
        const isInsideDropdown = subRef.current.contains(target)

        let isArrowInsideLi = closeTriggerTarget && liRef.current.contains(closeTriggerTarget as Node)

        if (e.button === 0 && !isInsideDropdown && !isArrowInsideLi) {
            setActive(false)
        }
    }

    const handleClickLabel = (e) => {
        if (sub) {
            const closeTriggerTarget = getCloseTriggerTarget(e)

            if (closeTriggerTarget) {
                handleActive()
            }
        }

        if (path) {
            const target = e.target as EventTarget & Element
            const isArrow = target.closest('.arrow')

            if (path && !isArrow) {
                tabRouter().get(path, {position: 'end'})
            }
        }
    }

    return (
        <li ref={liRef} className={clsx({ "no-path": !path, "sub-active": active })}>
            <div onClick={handleClickLabel} className="wrapper">
                {icon && <span className="menu-item-icon">{icon}</span>}
                <span className="menu-title-content">{label}</span>
                {(sub && icon) && <span className={clsx("arrow", { active })}><CaretRightOutlined/></span>}
            </div>
            {sub && <>
                {active && (
                    <TweenOne
                        ref={subRef}
                        style={{opacity: 0, width: subWidth}}
                        animation={{opacity: 1, duration: 100}}
                        className="menu-sub"
                    >
                        <Row>
                            {sub.map((colData, i) => (
                                <Col key={i} span={colSize}>
                                    {colData.map((listData, i) => (
                                        <List
                                            key={i}
                                            header={<div style={{fontSize: '15px'}}>{listData.label}</div>}
                                            dataSource={listData.items}
                                            size="small"
                                            renderItem={item => <List.Item>{item}</List.Item>}
                                        />
                                    ))}
                                </Col>
                            ))}
                        </Row>
                    </TweenOne>
                )}
            </>}
        </li>
    )
}

export default MenuItem

