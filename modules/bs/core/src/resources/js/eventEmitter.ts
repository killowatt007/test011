export interface EventEmitter {
    listeners: Record<string, (() => void)[]>
    fireEvent: (eventName: string, ...args: any[]) => void
    addEvent: (eventName: string, callback: () => void) => void
    removeEvent: (eventName: string, callback: () => void) => void
}

export const createEventEmitter = (): EventEmitter => {
    const listeners: Record<string, (() => void)[]> = {}

    return {
        listeners,

        fireEvent(eventName, args = []) {
            const results = listeners[eventName]?.map(callback => callback(...args)) || [];
            return !results.includes(false);
        },

        addEvent(eventName, callback) {
            if (!listeners[eventName]) {
                listeners[eventName] = []
            }
            listeners[eventName].push(callback)
        },

        removeEvent(eventName, callback) {
            listeners[eventName] = listeners[eventName]?.filter(cb => cb !== callback) || []
        }
    }
}
