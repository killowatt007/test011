export type OptionProps = {
    value: string
    label: string
}

export type TableType<T> = {
    items: T
    total: number
}

export type InitialAppData = {
    lang: {
        model: any
    }
    config: {
        app: {
            debug: boolean
        }
    },
    auth: {
        user: {
            id: number
            name: string
            role: string
        }
    }
}
