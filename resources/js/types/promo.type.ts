import {OptionProps} from "@/types/global.type";
import Lang from "@bs/core/Lang";

export type PromoListType = {
    id: number
    name: string
    starts_at: string
    expires_at: string
    is_active: boolean
    created_at: string
}

export type PromoItemListType = {
    id: number
    required_payment: number
    promo_amount: number
}

export type PromoItemsMap = {
    [rate_id: string]: PromoItemListType
}

export type PromoFormType = {
    values: {
        id: number
        name: string
        is_active: string
        starts_at: string
        expires_at: string
        created_at: string
        items: PromoItemsMap
    }
    options: {
        rates: OptionProps[]
    }
}


