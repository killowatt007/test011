import { useState } from 'react'
import {useEffectRender} from "@bs/core/hooks/useEffectRender";
import {DEFAULT_PAGE} from "@/constants/base.constants";
import useStateTabStorage from "@bs/core/hooks/useStateTabStorage";
import {clientReceiptService} from "@dl/client-receipt/services/clientReceipt.service";

export function useClientReceiptGenerate(initialData) {
    const [page, setPage] = useStateTabStorage('page', DEFAULT_PAGE)
    const [receipt, setReceipt] = useState(initialData)

    useEffectRender(() => {
        clientReceiptService.search(page).then(respone => {
            setReceipt(respone.receipt)
        })
    }, [page])

    return { receipt, page, setPage }
}
