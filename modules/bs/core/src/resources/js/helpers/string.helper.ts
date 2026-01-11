const stringHelper= {
    stripHtml: (html) => {
        const doc = new DOMParser().parseFromString(html, "text/html")
        return doc.body.textContent || ""
    },

    declination: (int, array) => {
        return array[(int % 100 > 4 && int % 100 < 20) ? 2 : [2, 0, 1, 1, 1, 2][(int % 10 < 5) ? int % 10 : 5]]
    },

    truncate: (text, maxLength) => {
        if (text.length <= maxLength) return text

        let truncated = text.slice(0, maxLength).trim()
        if (truncated.includes(" ")) {
            truncated = truncated.split(" ").slice(0, -1).join(" ")
        }

        return truncated + "..."
    }
}

export default stringHelper
