import {Head} from '@inertiajs/react';
import {Affix, Button, Card, Divider, Flex, Pagination} from "antd";
import PageTitle from "@/components/PageTitle";
import React, {useEffect, useRef} from "react";
import {PrinterOutlined} from "@ant-design/icons";
import {useClientReceiptGenerate} from "@/hooks/useClientReceiptGenerate";
import useStateTabStorage from "@bs/core/hooks/useStateTabStorage";
import {useEffectRender} from "@bs/core/hooks/useEffectRender";
import windowHelper from "@bs/core/helpers/scroll.helper";
import AuthenticatedLayout from "@bs/core/layouts/auth/AuthenticatedLayout";
import {clientReceiptService} from "@dl/client-receipt/services/clientReceipt.service";

type ViewsGroupType = {
    group_label: string
    views: HTMLLIElement[]
}

type PropsType = {
    receipt: {
        viewsGroup: ViewsGroupType[],
        total: number
    }
    style: HTMLLIElement
}

export default function ClientReceiptIndex(props: PropsType) {
    const [fieldsGroupData, setFieldsGroupData] = useStateTabStorage('fieldsGroupData', {})
    const {receipt, page, setPage} = useClientReceiptGenerate(props.receipt)
    const pageTitle = <>Квитанции, {receipt.total} шт</>

    const refContainer = useRef<HTMLDivElement>(null)
    const refFrame = useRef<HTMLIFrameElement | null>(null)
    const refTest = useRef(null)

    useEffect(() => {
        refTest.current.addEventListener("input", (e) => { // когда снимается фокус
            if (e.target.matches(".field")) {
                if (e.key === "Enter" && !e.shiftKey) {
                    e.preventDefault()
                    document.execCommand("insertLineBreak")
                }

                const parentReceipt = e.target.closest(".receipt")
                const id = parentReceipt.dataset.id

                setFieldsGroupData(prevState => ({
                    ...prevState,
                    [id]: {
                        ...prevState[id],
                        [e.target.id]: e.target.innerText // Актуализируем текст в реальном времени
                    }
                }))
            }
        })
    }, [])

    useEffect(() => {
        refTest.current.querySelectorAll(".receipt").forEach(receipt => {
            receipt.querySelectorAll(".field").forEach(e => {
                const parentReceipt = e.closest(".receipt")
                const id = parentReceipt.dataset.id

                if (fieldsGroupData[id]) {
                    if (fieldsGroupData[id][e.id]) {
                        e.innerText = fieldsGroupData[id][e.id]
                    }
                }
            })
        })
    }, [])

    useEffectRender(() => {
        windowHelper.smoothScroll({
            target: refContainer.current,
            allowScrollDown: false
        })
    }, [receipt.viewsGroup])

    const handlePrint = () => {
        clientReceiptService.print(fieldsGroupData).then(response => {
            const blob = new Blob([response], { type: "application/pdf" })
            const url = URL.createObjectURL(blob)

            if (refFrame.current) {
                refFrame.current.src = url
                refFrame.current.onload = () => {
                    if (refFrame.current?.contentWindow) {
                        refFrame.current.contentWindow.focus()
                        refFrame.current.contentWindow.print()
                    }
                    URL.revokeObjectURL(url)
                }
            }
        })
    }

    const handleChangePage = (page, pageSize) => setPage({number: page, size: pageSize})

    return (<>
        <Head title="Печать квитанций" />
        <AuthenticatedLayout>
            <PageTitle>{pageTitle}</PageTitle>

            <div dangerouslySetInnerHTML={{__html: props.style}}/>

            <div ref={refContainer} className="receipts-container">
                {receipt.viewsGroup.map((group, i) => (
                    <div key={i} className="receipt-group">
                        <Divider orientation="left">{group.group_label}</Divider>

                        <div ref={refTest} className="receipts">
                            {group.views.map((view, i) => (
                                <Card key={i} className="card-receipt"
                                      style={{marginBottom: '20px', boxShadow: '0 0 10px 0 rgba(0, 0, 0, 0.3)', borderRadius: 0}}>
                                    <div dangerouslySetInnerHTML={{__html: view}}/>
                                </Card>
                            ))}
                        </div>
                    </div>
                ))}
            </div>

            <Affix className="bottom-affix" offsetBottom={0}>
                <Card>
                    <Flex justify="space-between" align="center">
                        <Button onClick={handlePrint} type="default" size="large" icon={<PrinterOutlined/>}>
                            Печать квитанций
                        </Button>
                        <Pagination
                            locale={{items_per_page: 'квитанций'}}
                            showSizeChanger
                            simple
                            defaultCurrent={page.number}
                            defaultPageSize={page.size}
                            total={receipt.total}
                            onChange={handleChangePage}
                        />
                    </Flex>
                </Card>
            </Affix>
            <iframe style={{display: 'none'}} ref={refFrame}></iframe>
        </AuthenticatedLayout>
    </>)
}
