import {Col, ColProps, Row} from "antd";
import {useFormInstance} from "@bs/core/components/ui/form/hooks/useFormInstance";

interface PropsType {
    label: string
    control: React.ReactNode | string
    labelCol?: ColProps
    wrapperCol?: ColProps
}

const FormInfo: React.FC<PropsType> = ({label, control, labelCol, wrapperCol}) => {
    const form = useFormInstance()

    return (
        <Row className="form-item">
            <Col {...(labelCol || form?.props?.labelCol)} className="form-item-label">{label}</Col>
            <Col {...(wrapperCol || form?.props?.wrapperCol)} className="form-item-control">
                <div className="form-item-control-input">
                    {control}
                </div>
            </Col>
        </Row>
    );
}

export default FormInfo
