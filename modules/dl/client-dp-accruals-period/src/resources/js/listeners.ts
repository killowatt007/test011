import { eventBus } from "@bs/core/bus"

eventBus.on('dl/client:menu.register[actions]', ({ register }) =>
    register
        .addItem({
            title: 'Начисление абонплаты',
            route: 'client.dp.accrualsPeriod.index',
            category: 'dp',
            order: 100
        })
)
