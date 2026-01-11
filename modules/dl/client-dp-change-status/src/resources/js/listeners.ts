import { eventBus } from "@bs/core/bus"

eventBus.on('dl/client:menu.register[actions]', ({ register }) =>
    register
        .addItem({
            title: 'Отключение абонентов',
            route: 'client.dp.changeStatus.disabled',
            category: 'dp',
            order: 200
        })
        .addItem({
            title: 'Включение абонентов',
            route: 'client.dp.changeStatus.enabled',
            category: 'dp',
            order: 300
        })
)
