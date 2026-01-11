export const useSearchDelay = (searchDelay, props) => {
    const { onSearch } = props
    let searchTimeout = null

    props.onSearch = onSearch ? (value) => {
        if (searchDelay) {
            const delay = searchDelay === true ? 300 : searchDelay

            if (searchTimeout) {
                clearTimeout(searchTimeout)
            }
            searchTimeout = setTimeout(() => onSearch(value), delay)
        } else {
            onSearch(value)
        }
    } : undefined
}
