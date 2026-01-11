import {noteService} from "@dl/note/services/note.service";
import {useQuery} from "@tanstack/react-query";
import useGlobal from '@bs/core/hooks/useGlobal'

export function useNote(model, modelId) {
    const global = useGlobal()
    const queryKey = ['note', model, modelId, global.module['bs:core'].key]

    const { data } = useQuery({
        queryKey,
        queryFn: () => noteService.search({model, modelId}),
        staleTime: Infinity,
        refetchOnMount: false,
        refetchOnWindowFocus: false,
        placeholderData: (prev) => prev
    })

    return { data }
}
