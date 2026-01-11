export class Registry<T = any> {
    private map: Map<string, T>;

    constructor() {
        this.map = new Map();
    }

    add(key: string, value: T): void {
        this.map.set(key, value);
    }

    get(key: string): T | undefined {
        return this.map.get(key);
    }

    unregister(key: string): void {
        this.map.delete(key);
    }

    has(key: string): boolean {
        return this.map.has(key);
    }

    entries(): [string, T][] {
        return Array.from(this.map.entries());
    }

    clear(): void {
        this.map.clear();
    }
}

export type RegisterEmitterType<T = any> = {
    add(key: string, value: T): RegisterEmitterType<T>;
};

export function registerEmitter<T = any>(alias: string) {
    const registry = registerManager.get<T>(alias);

    const chain: RegisterEmitterType = {
        add(key: string, value: T) {
            registry.add(key, value);
            return chain;
        }
    };

    return { register: chain };
}

export class RegisterManager {
    private registries = new Map<string, Registry<any>>();

    get<T = any>(alias: string): Registry<T> {
        if (!this.registries.has(alias)) {
            this.registries.set(alias, new Registry<T>());
        }
        return this.registries.get(alias)! as Registry<T>;
    }
}

export const registerManager = new RegisterManager();

