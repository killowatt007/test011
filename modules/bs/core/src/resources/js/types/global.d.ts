import { Router } from "ziggy-js";
import { InitialAppData } from '@/types/global.type'
import React from "react";

export {};

declare global {
    // Window
    interface Window {
        __INITIAL_APP_DATA__: InitialAppData;
        route: Router;
    }

    // ModuleAliases
    type ModuleAliases = keyof typeof import("virtual:module-types").components;
    type ModuleProps<T extends ModuleAliases> =
        typeof import("virtual:module-types").components[T] extends React.ComponentType<infer P>
            ? P
            : never;

    function $I<T extends ModuleAliases>(path: T): React.FC<ModuleProps<T>>;

    // GlobalHandle
    interface GlobalHandle {}
    interface GlobalProps {
        errors: any
        module: GlobalHandle
    }
}

declare global {
    interface GlobalHandle {
        'bs:core' : {
            openPanel: {
                tab: string,
                checkAgent: boolean
            },
            key: string
        }
    }
}
