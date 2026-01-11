import React, {SVGProps} from "react";

export function DatabaseSettings(props: SVGProps<SVGSVGElement>) {
    const {
        className = '',
        ...otherProps
    } = props
    const iconProps: any = {...otherProps}

    iconProps.className = 'DatabaseSettings ' + className

    return (
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            width="1em"
            height="1em"
            {...iconProps}
        >
            <g
                fill="none"
                stroke="currentColor"
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth="1.5"
            >
                <path d="M4 6v6s0 3 7 3s7-3 7-3V6"></path>
                <path d="M11 3c7 0 7 3 7 3s0 3-7 3s-7-3-7-3s0-3 7-3m0 18c-7 0-7-3-7-3v-6m15 9a2 2 0 1 0 0-4a2 2 0 0 0 0 4"></path>
                <path
                    strokeDasharray=".3 2"
                    d="M19 22a3 3 0 1 0 0-6a3 3 0 0 0 0 6"
                ></path>
            </g>
        </svg>
    )
}
