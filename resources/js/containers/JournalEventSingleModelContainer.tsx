import Card from "@bs/core/components/ui/card/Card";
import React from "react";
import JournalEvent from "@dl/journal-event/components/JournalEvent";
import {useSearch} from "@/hooks/useSearch";
import {journalEventService} from "@dl/journal-event/services/journalEvent.service";
import TweenOneData from "@/components/TweenOneData";

type PropsType = {
    modelId: number
    model: string
}

const JournalEventSingleModelContainer: React.FC<PropsType> = ({model, modelId}) => {
    const {data, page} = useSearch(journalEventService, {
        searchMethod: 'searchSingle',
        queryKey: ['journalEvent'],
        request: {data: {model, modelId}}
    })

    return (<>
        <TweenOneData animate={!data}>
            {data && (
                <Card className="card-table">
                    <JournalEvent
                        data={data}
                        page={page}
                    />
                </Card>
            )}
        </TweenOneData>
    </>)
}

export default JournalEventSingleModelContainer
