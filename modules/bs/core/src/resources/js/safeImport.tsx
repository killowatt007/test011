import React, {useEffect, useState} from "react";
import {allModuleComponents} from "@bs/core/virtualModule";

const emptyComp = () => null

export function $I(path: string): React.FC<any> {
    const parts = path.split('/');
    const vendor = parts[0].replace('@', '');
    const moduleName = parts[1];
    const componentPath = `/modules/${vendor}/${moduleName}/src/resources/js/${parts.slice(2).join('/')}.tsx`
    const loader = allModuleComponents[componentPath];

    if (!loader) {
        return emptyComp
    }

    return (props) => {
        const [Component, setComponent] = useState<React.ComponentType<any> | null>(null);

        useEffect(() => {
            loader()
                .then((mod: any) => setComponent(() => mod.default))
                .catch(() => setComponent(emptyComp));
        }, []);

        if (!Component) return null;
        return <Component {...props} />;
    };
}
