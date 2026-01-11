import {Form, FormItemProps} from "antd";

export default function FormItem({children, ...props}: FormItemProps) {
    return (<>
        <Form.Item {...props}>
            {children}
        </Form.Item>
    </>);
}
