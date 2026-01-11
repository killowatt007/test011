import { usePage } from '@inertiajs/react'

export default function useGlobal() {
    return usePage().props.__global as GlobalProps
}


