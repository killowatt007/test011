import {EditOutlined, CopyOutlined, CloseOutlined, HomeOutlined} from "@ant-design/icons";
import {Link} from "@inertiajs/react";
import {setActiveTab, updateAllTabs, updateTab} from "@bs/core/store/reducers/tabsSlice";
import ContentEditable from "react-contenteditable";
import React, {useEffect, useMemo, useRef, useState} from "react";
import {useAppDispatch, useAppSelector} from "@bs/core/hooks/redux";
import { DragDropContext, Droppable, Draggable } from "@hello-pangea/dnd"
import stringHelper from "@bs/core/helpers/string.helper";
import {route} from "ziggy-js";
import {OpenPanelTabType} from "@bs/core/components/openPanel/config";
import {tabRouter} from "@bs/core/tabRouter";
import clsx from "clsx";

const OpenPanelLabel = ({ id, label, isEdit, onBlur, onChange }) => {
    const ref = useRef(null)
    const [disabled, setDisabled] = useState(!isEdit)
    const [text, setText] = useState(label)

    useEffect(() => {
        setText(label)
    }, [label]);

    useEffect(() => {
        if (!disabled) {
            const range = document.createRange()
            const selection = window.getSelection()

            range.selectNodeContents(ref.current)  // Выбираем весь текст в div
            range.collapse(false)  // Перемещаем курсор в конец
            selection.removeAllRanges()  // Убираем все выделения
            selection.addRange(range)  // Добавляем новый диапазон
            ref.current.focus()  // Фокусируемся на div
        }
    }, [disabled])

    useEffect(() => setDisabled(!isEdit), [isEdit])

    const handleChange = (e) => {
        let flag = true

        if (onChange) {
            flag = onChange(e)
        }

        if (flag) {
            setText(e.target.value)
        }
    }
    const handleBlur = () => {
        if (onBlur)
            onBlur(ref)
    }

    return (<>
        {id !== 'home' ? (
            <ContentEditable
                className="label edit"
                innerRef={ref}
                html={text}
                disabled={disabled}
                tagName="div"
                onChange={handleChange}
                onBlur={handleBlur}
            />
        ) : (
            <div className="label">
                <HomeOutlined/>
            </div>
        )}
    </>)
}

const OpenPanelTab = ({ data }: OpenPanelTabType) => {
    const dispatch = useAppDispatch()
    const [isLabelEdit, setIsLabelEdit] = useState(false)

    const handleEdit = () => setIsLabelEdit(true)
    const handleClose = () => tabRouter().close(data.id)

    const handleCopy = () => {
        if (data.isCopy) {
            tabRouter().copy(data.id)
        }
    }

    const handleRoute = (e) => {
        if (isLabelEdit) {
            e.preventDefault()
        }
        else {
            dispatch(setActiveTab(data.id))
        }
    }

    const disabledLabelEdit = (text) => {
        dispatch(updateTab({...data, label: text}))
        setIsLabelEdit(false)
    }

    const onLabelBlur = (ref) => {
        disabledLabelEdit(ref.current.textContent)
    }

    const onLabelChange = (e) => {
        let flag = true

        if (['insertParagraph', 'insertLineBreak'].includes(e.nativeEvent.inputType)) {
            disabledLabelEdit(stringHelper.stripHtml(e.target.value))
            flag = false
        }

        return flag
    }

    return (
        <div className="wrapper">
            <Link href={route(...data.path)} onClick={handleRoute}>
                <div className="label-container">
                    <OpenPanelLabel
                        id={data.id}
                        label={data.label}
                        isEdit={isLabelEdit}
                        onBlur={onLabelBlur}
                        onChange={onLabelChange}
                    />
                    <div className="sub">{data.sub}</div>
                </div>
            </Link>

            {data.id != 'home' && <div className="actions">
                {/*<EditOutlined className="edit" onClick={handleEdit}/>*/}
                {/*<CopyOutlined className={"copy"+(!data.isCopy ? ' disabled' : '')} onClick={handleCopy}/>*/}
                <CloseOutlined className="close" onClick={handleClose}/>
            </div>}
        </div>
    )
}

export default function OpenPanel() {
    const { tabs, activeTab } = useAppSelector(state => state.tabs)
    const dispatch = useAppDispatch()
    const visibleTabs = useMemo(() => tabs.filter(tab => tab.status === 'visible'), [tabs])

    const handleDragEnd = (result) => {
        if (result.destination) {
            const reorderedTabs = visibleTabs
            const [movedTab] = reorderedTabs.splice(result.source.index, 1)

            reorderedTabs.splice(result.destination.index, 0, movedTab)
            dispatch(updateAllTabs(reorderedTabs))
        }
    }

    return (
        <DragDropContext onDragEnd={handleDragEnd}>
            <Droppable droppableId="tabs" direction="horizontal">
                {(provided) => (
                    <div
                        className="open-panel"
                        ref={provided.innerRef}
                        {...provided.droppableProps}
                    >
                        {visibleTabs.map((tab, index) => {
                            if (tab.status == 'visible') {
                                return (
                                    <Draggable key={tab.id} draggableId={tab.id} index={index}>
                                        {(provided, snapshot) => (
                                            <div
                                                ref={provided.innerRef}
                                                {...provided.draggableProps}
                                                {...provided.dragHandleProps}
                                                className={clsx('tab', {
                                                    active: tab.id === activeTab.id,
                                                    dragging: snapshot.isDragging,
                                                })}
                                            >
                                                <OpenPanelTab data={tab} />
                                            </div>
                                        )}
                                    </Draggable>
                                )
                            }
                        })}
                        {provided.placeholder}
                    </div>
                )}
            </Droppable>
        </DragDropContext>
    )
}
