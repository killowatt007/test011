import React, {useState} from "react"

export const highlightText = (text: string, query: string | null) => {
    if (!query) return text;

    const words = query
        .split(/\s+/)
        .filter(Boolean)
        .map(w => w.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')) // экранируем спецсимволы

    if (!words.length) return text;

    const regex = new RegExp(`(${words.join('|')})`, 'gi');
    return text.replace(regex, `<span style="background-color: #ffdcaf;">$1</span>`);
}

const HighlightedOption: React.FC<{ label: string; query: string | null }> = ({ label, query }) => {
    return <div dangerouslySetInnerHTML={{ __html: highlightText(label, query) }} />
}

export const useHighlight = (highlight, props) => {
    const { onSearch, onChange } = props
    const [searchValue, setSearchValue] = useState("")

    if (highlight) {
        props.onSearch = (value) => {
            setSearchValue(value)
            onSearch?.(value)
        }

        props.onChange = (value) => {
            setSearchValue(null)
            onChange?.(value)
        }

        props.optionRender = (option) => <HighlightedOption label={option.label} query={searchValue} />
    }
}
