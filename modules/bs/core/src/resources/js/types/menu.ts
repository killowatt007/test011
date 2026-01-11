export type OptionsExport = {
    format: 'csv'
    filename: string
}

export type MenuItemType = {
    category: string
    title?: string
    route?: string
    component?: any
    order?: number
    type?: 'route' | 'export' | 'blank',
    options?: OptionsExport
}
export type MenuCategory = {
    name: string
    label: string
    order: number
}

export type ItemOrItemsType = MenuItemType | MenuItemType[]
export type CategoryOrCategoriesType = MenuCategory | MenuCategory[]

export type MenuRegisterEmitterType = {
    addCategory(categoryOrCategories: CategoryOrCategoriesType): MenuRegisterEmitterType
    addItem(itemOrItems: ItemOrItemsType): MenuRegisterEmitterType
}

export type GroupedMenu = {
    category: MenuCategory
    items: MenuItemType[]
}


