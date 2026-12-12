document.addEventListener("DOMContentLoaded", () => {

    const hoverSupported = window.matchMedia(
        "(hover: hover) and (pointer: fine)"
    ).matches;

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    if (!hoverSupported) return;

    const targets = document.querySelectorAll(
        'form button[type="submit"], ' +
        '.dashboard-card, ' +
        '.dashboard-logout, ' +
        '.home-comet'
    );

    targets.forEach((element) => {

        let lastCometTime = 0;
        let cometTimer = null;

        function createComet(x, y) {

            const comet = document.createElement("span");
            comet.className = "comet-particle";

            comet.style.left = `${x}px`;
            comet.style.top = `${y}px`;

            element.appendChild(comet);

            comet.addEventListener(
                "animationend",
                () => comet.remove(),
                { once: true }
            );
        }

        function createCometAtPointer(event) {

            const rect = element.getBoundingClientRect();

            createComet(
                event.clientX - rect.left,
                event.clientY - rect.top
            );
        }

        element.addEventListener("pointerenter", (event) => {

            if (reducedMotion.matches) return;
            if (event.pointerType === "touch") return;

            createCometAtPointer(event);

            // Συνεχόμενοι κομήτες στα submit buttons
            if (element.matches('form button[type="submit"]')) {

                clearInterval(cometTimer);

                cometTimer = setInterval(() => {

                    if (reducedMotion.matches) return;

                    const x = 20 + Math.random() *
                        Math.max(0, element.clientWidth - 40);

                    const y = 10 + Math.random() *
                        Math.max(0, element.clientHeight - 20);

                    createComet(x, y);

                }, 220);
            }
        });

        element.addEventListener("pointermove", (event) => {

            if (reducedMotion.matches) return;
            if (event.pointerType === "touch") return;

            const now = performance.now();

            if (now - lastCometTime < 90) return;

            lastCometTime = now;

            createCometAtPointer(event);
        });

        function stopComets() {
            clearInterval(cometTimer);
            cometTimer = null;
        }

        element.addEventListener("pointerleave", stopComets);
        element.addEventListener("pointercancel", stopComets);
        element.addEventListener("blur", stopComets);
    });
});
