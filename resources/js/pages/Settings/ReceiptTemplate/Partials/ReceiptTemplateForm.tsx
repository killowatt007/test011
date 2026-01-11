import {
    Card,
    Col, Divider, Row
} from "antd";
import Input from "@bs/core/components/ui/form/field/Input";
import Lang from "@bs/core/Lang";
import {useForm} from "@bs/core/components/ui/form/hooks/useForm";
import FormRecord from "@/components/FormRecord";
import {receiptTemplateService} from "@/services/receiptTemplate.service";
import {ReceiptTemplateFormType} from "@/types/receiptTemplate.type";
import React, {useEffect, useRef} from "react";
import useStateTabStorage from "@bs/core/hooks/useStateTabStorage";
import {useClientReceiptGenerate} from "@/hooks/useClientReceiptGenerate";
import {useEffectRender} from "@bs/core/hooks/useEffectRender";
import windowHelper from "@bs/core/helpers/scroll.helper";
import {clientReceiptService} from "@dl/client-receipt/services/receipt.service";

type Props = {
    data: ReceiptTemplateFormType
}

const ReceiptTemplateForm: React.FC<Props> = ({ data }) => {
    const form = useForm('main')

    const transformFinishValue = (values) => {
        return {
            ...values
        }
    }

    const [fieldsGroupData, setFieldsGroupData] = useStateTabStorage('fieldsGroupData', {})
    const refContainer = useRef<HTMLDivElement>(null)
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

    return (
        <FormRecord
            form={form}
            labelCol={{span: 8}}
            wrapperCol={{span: 16}}
            service={receiptTemplateService}
            initialValues={data?.values}
            transformFinishValue={transformFinishValue}
            id={data.values?.id}
        >
            <Card style={{marginBottom: 20}}>
                <Row>
                    <Col span={12}>
                        <Input label={Lang.get('model.ReceiptTemplate.name')} name="name"/>
                    </Col>
                </Row>
            </Card>

            <div dangerouslySetInnerHTML={{__html: data.styles}}/>
            <div ref={refContainer} className="receipts-container">
                <div className="receipt-group">
                    <div ref={refTest} className="receipts">
                        <Card className="card-receipt"
                              style={{
                                  marginBottom: '20px',
                                  boxShadow: '0 0 10px 0 rgba(0, 0, 0, 0.3)',
                                  borderRadius: 0
                              }}>
                            <div dangerouslySetInnerHTML={{__html: data.template}}/>
                        </Card>
                    </div>
                </div>
            </div>

        </FormRecord>
    )
}

export default ReceiptTemplateForm
