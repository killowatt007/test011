import {useState} from 'react'
import {useEffectRender} from "@bs/core/hooks/useEffectRender";
import {DEFAULT_PAGE} from "@/constants/base.constants";
import useStateTabStorageRead from "@bs/core/hooks/useStateTabStorageRead";
import {useQuery, useQueryClient} from "@tanstack/react-query";
import useStateTabStorage from "@bs/core/hooks/useStateTabStorage";
import {route} from "ziggy-js";
import useGlobal from '@bs/core/hooks/useGlobal'

type ReturnType = {
    filter: {data: any, set: Function}
    sorter: {data: any, set: Function}
    page: {data: any, set: Function}
    data: any
}

type OptionsProps = {
    default?: {
        filter?: any
    }
    request?: {
        data?: any
    }
    initialData?: any
    searchMethod?: string
    queryKey?: any[]
}

export function useSearch(service, options: OptionsProps = {}): ReturnType {
    const global = useGlobal()
    const [filter, setFilter] = useState(options.default?.filter)
    const [sorter, setSorter] = useStateTabStorageRead('list.sorter')
    const [page, setPage] = useStateTabStorage('list.page', DEFAULT_PAGE) // @@@ возвращать данные из лист как фильтр
    const queryClient = useQueryClient()

    const requestData = options?.request?.data ?? {}
    const searchMethod = options?.searchMethod ?? 'search'
    const queryKey = (options?.queryKey ?? [route().current()]).concat(global.module['bs:core'].key)
    const initialData = options?.initialData && { data: options.initialData }

    const { data } = useQuery({
        queryKey,
        initialData,
        queryFn: () => service[searchMethod]({...requestData, filter, sorter, page}),
        staleTime: Infinity,
        refetchOnMount: false,
        refetchOnWindowFocus: false,
        placeholderData: (prev) => prev,
        select: (response) => response.data
    })

    useEffectRender(() => {
        queryClient.invalidateQueries(queryKey)
    }, [...Object.values(requestData), filter, sorter, page])

    return {
        filter: {data: filter, set: setFilter},
        sorter: {data: sorter, set: setSorter},
        page: {data: page, set: setPage},
        data
    }
}
