import {
    FragmentBuilderElement, FragmentBuilderEmitterType,
    FragmentBuilderResolved,
    FragmentBuilderRow,
} from '@bs/core/types/fragmentBuilder.type'

export function fragmentBuilderEmitter(alias: string) {
    const chain: FragmentBuilderEmitterType = {
        add(element: FragmentBuilderElement | FragmentBuilderElement[]) {
            fragmentBuilder.add(alias, element)
            return chain
        }
    }

    return { register: chain }
}

function resolveRowSizes(elements: FragmentBuilderElement[]): FragmentBuilderResolved[] {
    const count = elements.length

    const minSizes = elements.map(e => e.minSize ?? 1)
    const maxSizes = elements.map(e => e.maxSize ?? 12)

    //const minSum = minSizes.reduce((a, b) => a + b, 0)
    //if (minSum > 12) {
    //    throw new Error("Invalid layout: minSize overflow")
    //}

    const base = Math.floor(12 / count)

    // начальное равномерное распределение
    const resolved = elements.map((el, i) => {
        let size = Math.max(base, minSizes[i])
        size = Math.min(size, maxSizes[i])

        return {
            ...el,
            size
        }
    })

    let used = resolved.reduce((s, e) => s + e.size, 0)

    // корректировка вверх или вниз до ровно 12
    while (used !== 12) {
        for (const el of resolved) {
            const max = el.maxSize ?? 12
            const min = el.minSize ?? 1

            if (used < 12 && el.size < max) {
                el.size++
                used++
            } else if (used > 12 && el.size > min) {
                el.size--
                used--
            }

            if (used === 12) break
        }
    }

    return resolved
}

class FragmentBuilder {
    private elements = new Map<string, FragmentBuilderElement[]>()

    add(alias: string, elementOrElements: FragmentBuilderElement | FragmentBuilderElement[]) {
        if (!this.elements.has(alias)) {
            this.elements.set(alias, [])
        }

        const list = this.elements.get(alias)!

        const elements = Array.isArray(elementOrElements)
            ? elementOrElements
            : [elementOrElements]

        list.push(
            ...elements.map(e => ({
                order: 100,
                ...e
            }))
        )
    }

    build(alias: string): FragmentBuilderRow[] {
        const elements = [...(this.elements.get(alias) ?? [])]
        elements.sort((a, b) => a.order! - b.order!)

        const rows: FragmentBuilderRow[] = []
        let buffer: FragmentBuilderElement[] = []
        let minSum = 0

        const flush = () => {
            if (!buffer.length) return

            rows.push({
                items: resolveRowSizes(buffer)
            })

            buffer = []
            minSum = 0
        }

        for (const el of elements) {
            const min = el.minSize ?? 1

            if (minSum + min > 12) {
                flush()
            }

            buffer.push(el)
            minSum += min
        }

        flush()
        return rows
    }
}

export const fragmentBuilder = new FragmentBuilder()
