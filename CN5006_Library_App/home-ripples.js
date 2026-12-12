
document.addEventListener("DOMContentLoaded", () => {

    if (!document.body.classList.contains("home-page")) {
        return;
    }

    const hoverSupported = window.matchMedia(
        "(hover: hover) and (pointer: fine)"
    );

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    if (!hoverSupported.matches) return;

    const layer = document.createElement("div");

    layer.className = "home-ripple-layer";
    layer.setAttribute("aria-hidden", "true");

    document.body.prepend(layer);

    let lastRipple = 0;

    document.addEventListener("pointermove", (event) => {

        if (event.pointerType !== "mouse") return;
        if (reducedMotion.matches) return;

        if (
            event.target instanceof Element &&
            event.target.closest(
                ".home-brand, .home-actions, " +
                ".home-hero-content, .home-hero-media, " +
                ".home-feature, #map, " +
                ".home-location-heading, " +
                ".home-map-note, .home-footer, a, button"
            )
        ) {
            return;
        }

        const now = performance.now();

        if (now - lastRipple < 160) return;

        lastRipple = now;

        const ripple = document.createElement("span");

        ripple.className = "home-ripple";
        ripple.style.left = `${event.clientX}px`;
        ripple.style.top = `${event.clientY}px`;

        layer.appendChild(ripple);

        ripple.addEventListener(
            "animationend",
            () => ripple.remove(),
            { once: true }
        );
    }, { passive: true });

});
