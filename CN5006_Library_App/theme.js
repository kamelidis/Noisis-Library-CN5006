
const themeButton = document.getElementById("theme-toggle");

let savedTheme = null;
try {
    savedTheme = localStorage.getItem("library-theme");
} catch (_) {
    // Some mobile private-browsing modes deny storage access.
}

const systemDark = window.matchMedia(
    "(prefers-color-scheme: dark)"
).matches;

let currentTheme = savedTheme || (systemDark ? "dark" : "light");

function updateTheme() {
    document.documentElement.setAttribute("data-theme", currentTheme);
    document.documentElement.style.colorScheme = currentTheme;

    if (!themeButton) return;

    themeButton.textContent = currentTheme === "dark"
        ? (themeButton.dataset.labelLight || "☀️ Light Mode")
        : (themeButton.dataset.labelDark || "🌙 Dark Mode");

    themeButton.setAttribute(
        "aria-pressed",
        String(currentTheme === "dark")
    );
}

updateTheme();

themeButton?.addEventListener("click", function () {
    currentTheme = currentTheme === "dark" ? "light" : "dark";

    try {
        localStorage.setItem("library-theme", currentTheme);
    } catch (_) {
        // Theme still works for the current page if storage is blocked.
    }

    updateTheme();
});


