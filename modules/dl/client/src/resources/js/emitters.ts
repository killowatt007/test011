import { eventBus } from "@bs/core/bus";
import {menuBuilderEmitter} from "@bs/core/menuBuilder";
import {MenuRegisterEmitterType} from "@bs/core/types/menu";

declare module "@bs/core/bus" {
    interface EventMap {
        'dl/client:menu.register[actions]': {
            register: MenuRegisterEmitterType
        }
    }
}

eventBus.emit('dl/client:menu.register[actions]', menuBuilderEmitter('dl/client:actions'));
