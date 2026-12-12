
document.addEventListener("DOMContentLoaded", () => {

    const body = document.body;

    if (!body.classList.contains("dashboard-page")) {
        return;
    }

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    const layer = document.createElement("div");
    layer.className = "dashboard-ripple-layer";
    layer.setAttribute("aria-hidden", "true");

    body.prepend(layer);

    let lastRipple = 0;

    document.addEventListener("pointermove", (event) => {

        if (event.pointerType !== "mouse") return;
        if (reducedMotion.matches) return;

        if (
            event.target instanceof Element &&
            event.target.closest(
                ".dashboard-card, .dashboard-hero, " +
                ".dashboard-topbar, a, button"
            )
        ) {
            return;
        }

        const now = performance.now();

        if (now - lastRipple < 160) return;

        lastRipple = now;

        const ripple = document.createElement("span");
        ripple.className = "dashboard-ripple";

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
