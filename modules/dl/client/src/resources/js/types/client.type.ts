import Lang from "@bs/core/Lang";

export type ClientListType = {
    id: number
    account_number: string
    fio: string
    flat_number: string
    balance: number
    building: {
        district: {
            name: string
        }
        street: {
            name: string
        }
        house_number: string
        entrance: string
    }
    status_id: number
}

export type ClientInfoType = {
    id: number
    account_number: string
    fio: string
    balance: number
    rate: string
    address: string
    phone: string
    financeTotal: {
        accrual: number
        payment: number
    }
    status_id: number
    isDebtPay: boolean
}

export type ClientFormType = {
    id: number
    account_number: string
    name: string
    surname: string | null
    patronymic: string | null
    flat_number: string
    building_id: number
    rate_id: number
    phone: string
    email: string
    connection_at: string
}

export type ClientFilterType = {
    fio: string
    account_number: string
    status_id: number
    district: string
    street: string
    house_number: string
    entrance: string
    flat_number: string
    date_period: {
        options: 'created_at' | 'connection_at' | 'disabled_at'
        from: string
        to: string
    },
    balance: {
        options: 'plus' | 'minus'
        from: string
        to: string
    }
}

export type ClientListGroupingType = 'street' | 'building' | null
