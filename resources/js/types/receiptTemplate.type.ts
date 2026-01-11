export type ReceiptTemplateListType = {
    id: number
    name: string
    created_at: string
}

export type ReceiptTemplateFormType = {
    values: {
        id: number
        name: string
        data: string
    }
    template: any
    styles: any
}
