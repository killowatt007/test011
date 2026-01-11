type Handler<T> = (payload: T) => void;

export class EventBus<E extends Record<string, any> = EventMap> {
    private listeners: { [K in keyof E]?: Handler<E[K]>[] } = {};

    on<K extends keyof E>(event: K, handler: Handler<E[K]>) {
        this.listeners[event] ??= [];
        this.listeners[event]!.push(handler);
        return () => {
            this.listeners[event] = this.listeners[event]!.filter(h => h !== handler);
        };
    }

    emit<K extends keyof E>(event: K, payload: E[K]) {
        this.listeners[event]?.forEach(h => h(payload));
    }
}

export const eventBus = new EventBus<EventMap>();
