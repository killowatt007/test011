import { eventBus } from "@bs/core/bus"

eventBus.on('dl/client:menu.register[actions]', ({ register }) =>
    register
        .addCategory({
            name: 'receipt',
            label: 'Квитанции',
            order: 100
        })
        .addItem({
            title: 'Сформировать квитанции',
            route: 'client.receipt.index',
            category: 'receipt',
            order: 100
        })
)
