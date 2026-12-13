<?php

// Το αρχείο χρησιμοποιείται μόνο από
// τις προστατευμένες σελίδες της εφαρμογής.

if (
    !isset($pageTitle, $pageRoleLabel) ||
    !isset($_SESSION["user_id"])
) {
    http_response_code(403);
    exit("Forbidden Action");
}

?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars(currentLanguage(), ENT_QUOTES, "UTF-8") ?>">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, "UTF-8") ?>
        | <?= te("brand_name") ?>
    </title>

    <link rel="stylesheet" href="style.css?v=mobile-20261213">

    <script src="theme.js?v=mobile-20261213" defer></script>
    <script src="comets.js?v=4" defer></script>
    <script src="dashboard-ripples.js" defer></script>
</head>

<body class="app-page dashboard-page placeholder-page">

    <main class="dashboard-shell">

        <!-- Επάνω μπάρα -->

        <header class="dashboard-topbar">

            <a
                href="index.php"
                class="dashboard-brand"
                aria-label="<?= te("brand_home_aria") ?>"
            >

                
<img
    src="assets/images/noisis-logo-256.webp"
    alt=""
    class="noisis-logo-symbol"
    width="48"
    height="48"
>


                <span class="noisis-brand-text">
                    <strong><?= te("brand_name") ?></strong>
                    <small><?= te("brand_subtitle") ?></small>
                </span>

            </a>

            <div class="dashboard-topbar-actions">

                <a
                    href="index.php"
                    class="dashboard-home-link home-comet"
                >
                    <?= te("home") ?>
                </a>

                <button
                    type="button"
                    id="theme-toggle"
                    class="home-comet"
                    aria-label="<?= te("theme_aria") ?>"
                    data-label-dark="<?= te("theme_dark") ?>"
                    data-label-light="<?= te("theme_light") ?>"
                >
                    <?= te("theme_dark") ?>
                </button>

                <?php
                    $languageButtonClass = "dashboard-home-link home-comet noisis-lang-switch";
                    require __DIR__ . "/language_switch.php";
                ?>

            </div>

        </header>

        <!-- Περιεχόμενο σελίδας -->

        <section class="dashboard-hero">

            <div>

                <p class="dashboard-eyebrow">
                    <?= te("brand_upper") ?> ·
                    <?= htmlspecialchars(
                        $pageRoleLabel,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>

                <h1>
                    <?= htmlspecialchars(
                        $pageTitle,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </h1>

                <p class="dashboard-role">
                    <?= te("placeholder_under_development") ?>
                </p>

            </div>

            <a
                href="dashboard.php"
                class="dashboard-logout home-comet"
            >
                <?= te("placeholder_back_dashboard") ?>
            </a>

        </section>

        <p class="dashboard-note">
        <?= te("placeholder_note") ?>
    </p>

    </main>

</body>
</html>
