import {
    CategoryOrCategoriesType,
    GroupedMenu,
    ItemOrItemsType,
    MenuCategory,
    MenuItemType, MenuRegisterEmitterType
} from "@bs/core/types/menu"

export function menuBuilderEmitter(type: string) {
    const chain: MenuRegisterEmitterType = {
        addCategory(category) {
            menuRegistry.addCategory(type, category)
            return chain
        },
        addItem(item) {
            menuRegistry.addItem(type, item)
            return chain
        }
    }

    return {
        register: chain
    }
}

class MenuRegistry {
    private items = new Map<string, MenuItemType[]>()
    private categories = new Map<string, Map<string, MenuCategory>>()

    addCategory(type: string, categoryOrCategories: CategoryOrCategoriesType) {
        if (!this.categories.has(type)) {
            this.categories.set(type, new Map())
        }

        const typeCategories = this.categories.get(type)!

        const categories = Array.isArray(categoryOrCategories)
            ? categoryOrCategories
            : [categoryOrCategories]

        for (const category of categories) {
            if (typeCategories.has(category.name)) continue
            typeCategories.set(category.name, category)
        }
    }

    addItem(type: string, itemOrItems: ItemOrItemsType) {
        if (!this.items.has(type)) {
            this.items.set(type, [])
        }

        const items = this.items.get(type)!

        if (!Array.isArray(itemOrItems)) {
            itemOrItems = [itemOrItems]
        }

        itemOrItems = itemOrItems.map(item => {
            return {
                type: 'route',
                order: 100,
                ...item
            }
        })

        items.push(...itemOrItems)
    }

    getGroupedByCategory(type: string): GroupedMenu[] {
        const items = this.items.get(type) ?? []
        const typeCategories = this.categories.get(type) ?? new Map()

        const grouped = new Map<string, MenuItemType[]>()

        for (const item of items) {
            const categoryName = item.category ?? "default"

            if (!grouped.has(categoryName)) {
                grouped.set(categoryName, [])
            }

            grouped.get(categoryName)!.push(item)
        }

        const result: GroupedMenu[] = []

        grouped.forEach((items, categoryName) => {
            const category =
                typeCategories.get(categoryName) ??
                {
                    name: categoryName,
                    label: categoryName,
                    order: 1000
                }

            items.sort((a, b) => a.order! - b.order!)

            result.push({
                category,
                items
            })
        })

        result.sort((a, b) => a.category.order - b.category.order)

        return result
    }
}

export const menuRegistry = new MenuRegistry()
