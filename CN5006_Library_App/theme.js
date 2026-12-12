
const themeButton = document.getElementById("theme-toggle");

const savedTheme = localStorage.getItem("library-theme");

const systemDark = window.matchMedia(
    "(prefers-color-scheme: dark)"
).matches;

let currentTheme = savedTheme || (systemDark ? "dark" : "light");

function updateTheme() {
    document.documentElement.setAttribute("data-theme", currentTheme);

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

    localStorage.setItem("library-theme", currentTheme);

    updateTheme();
});


