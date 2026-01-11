const windowHelper= {
    smoothScroll: ({target, offset = 0, duration = 300, allowScrollDown = true}) => {
        const start = window.scrollY
        const end = target.getBoundingClientRect().top + start - offset

        if (!allowScrollDown && start < end) return

        const startTime = performance.now()

        function step(currentTime) {
            const elapsed = currentTime - startTime
            const progress = Math.min(elapsed / duration, 1)
            window.scrollTo({
                top: start + (end - start) * progress,
                left: 0,
                behavior: "smooth"
            })

            if (progress < 1) requestAnimationFrame(step)
        }

        requestAnimationFrame(step)
    }
}

export default windowHelper
