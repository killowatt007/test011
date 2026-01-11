import { ModalProps, ModalFuncProps, Modal as AntdModal } from "antd"

type PropsType = React.FC<ModalProps> & {
    confirm: (config: ModalFuncProps) => any
};

const Modal: PropsType = (props) => {
    const {
        children,
        ...otherProps
    } = props

    return <AntdModal {...otherProps}>{children}</AntdModal>
}

Modal.confirm = (config: ModalFuncProps) => {
    return AntdModal.confirm({...config,
        cancelText: 'Отмена',
        okText: 'Да',
    })
}

export default Modal
