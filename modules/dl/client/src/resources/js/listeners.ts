import { eventBus } from "@bs/core/bus"
import ClientDebtNotificationType from '@dl/client/components/NotificationTypes/ClientDebtNotificationType'

eventBus.on('dl/client:menu.register[actions]', ({ register }) =>
    register
        .addCategory([
            {
                name: 'dp',
                label: 'Обработки',
                order: 200
            },
            {
                name: 'report',
                label: 'Отчеты',
                order: 300
            }
        ])
)

eventBus.on('dl/notification:listType.register', ({ register }) =>
    register
        .add('client_debt_pay', { // @@@ enum
            component: ClientDebtNotificationType
        })
)
