import React from 'react'

type SizeType = 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 | 9 | 10 | 11 | 12

export type FragmentBuilderComponent = {
    data: any
}

export interface FragmentBuilderElement {
    key: string,
    component: React.ComponentType<FragmentBuilderComponent>
    minSize?: SizeType
    maxSize?: SizeType
    order?: number
}

export interface FragmentBuilderResolved extends FragmentBuilderElement {
    size: number
}

export interface FragmentBuilderRow {
    items: FragmentBuilderResolved[]
}

export type FragmentBuilderEmitterType = {
    add: (element: FragmentBuilderElement | FragmentBuilderElement[]) => FragmentBuilderEmitterType
}
