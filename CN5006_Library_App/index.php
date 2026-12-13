<?php
require_once __DIR__ . "/translations.php";

$isLoggedIn =
    isset(
        $_SESSION["user_id"],
        $_SESSION["username"],
        $_SESSION["role_id"]
    )
    && in_array(
        (int) $_SESSION["role_id"],
        [1, 2],
        true
    );

// Σύνδεσμοι υπηρεσιών ανάλογα με τον ρόλο.

$booksLink = "login.php";
$reservationsLink = "login.php";
$accountLink = "login.php";

if ($isLoggedIn) {

    $roleId = (int) $_SESSION["role_id"];

    if ($roleId === 1) {

        $booksLink = "member_books.php";
        $reservationsLink = "member_reservations.php";

    } elseif ($roleId === 2) {

        $booksLink = "librarian_books.php";
        $reservationsLink = "librarian_reservations.php";
    }

    $accountLink = "dashboard.php";
}

// Προαιρετικό βίντεο βιβλιοθήκης.

$videoAvailable = is_file(
    __DIR__ . "/assets/videos/noisis-library.mp4"
);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars(currentLanguage(), ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="<?= te("home_meta") ?>"
    >

    <title><?= te("home_page_title") ?></title>

    <link rel="stylesheet" href="style.css?v=mobile-20261213">
    <link rel="stylesheet" href="home.css?v=mobile-20261213">

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    <script src="theme.js?v=mobile-20261213" defer></script>
    <script src="comets.js?v=2" defer></script>
    <script src="home-ripples.js" defer></script>
</head>

<body class="home-page">

    <!-- ===== NAVIGATION ===== -->

    
<header class="home-header">

    <nav
        class="home-container home-nav"
        aria-label="<?= te("navigation_aria") ?>"
    >

        <a
            href="index.php"
            class="home-brand"
            aria-label="<?= te("brand_home_aria") ?>"
        >

            <img
                src="assets/images/noisis-logo-256.webp"
                alt=""
                class="home-logo"
                width="48"
                height="48"
            >

            <span class="home-brand-text">
                <strong><?= te("brand_name") ?></strong>
                <small><?= te("brand_subtitle") ?></small>
            </span>

        </a>

        <div class="home-actions">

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
                $languageButtonClass = "home-btn secondary home-comet noisis-lang-switch";
                require __DIR__ . "/language_switch.php";
            ?>

            <?php if ($isLoggedIn): ?>

                <a
                    href="dashboard.php"
                    class="home-btn primary home-comet"
                >
                    Dashboard
                </a>

                <a
                    href="logout.php"
                    class="home-btn secondary home-comet"
                >
                    <?= htmlspecialchars(t("logout"), ENT_QUOTES, "UTF-8") ?>
                </a>

            <?php else: ?>

                <a
                    href="login.php"
                    class="home-btn secondary home-comet"
                >
                    <?= htmlspecialchars(t("login"), ENT_QUOTES, "UTF-8") ?>
                </a>

                <a
                    href="register.php"
                    class="home-btn primary home-comet"
                >
                    <?= htmlspecialchars(t("register"), ENT_QUOTES, "UTF-8") ?>
                </a>

            <?php endif; ?>

        </div>

    </nav>

</header>


    <main class="home-container">

        <!-- ===== HERO ===== -->

        <section class="home-hero">

            <div class="home-hero-content">

                <p class="home-eyebrow">
                    <?= htmlspecialchars(t("hero_eyebrow"), ENT_QUOTES, "UTF-8") ?>
                </p>

                <h1>
                    <?= htmlspecialchars(t("hero_title_first"), ENT_QUOTES, "UTF-8") ?>
                    <span><?= htmlspecialchars(t("hero_title_second"), ENT_QUOTES, "UTF-8") ?></span>
                </h1>

                <p class="home-intro">
                    <?= htmlspecialchars(t("hero_intro"), ENT_QUOTES, "UTF-8") ?>
                </p>

                <p class="home-description">
                    <?= htmlspecialchars(t("hero_description"), ENT_QUOTES, "UTF-8") ?>
                </p>

                <?php if ($isLoggedIn): ?>

                    <a
                        href="dashboard.php"
                        class="home-btn primary home-comet home-cta"
                    >
                        <?= htmlspecialchars(t("hero_cta_member"), ENT_QUOTES, "UTF-8") ?>
                    </a>

                <?php else: ?>

                    <a
                        href="register.php"
                        class="home-btn primary home-comet home-cta"
                    >
                        <?= htmlspecialchars(t("hero_cta_guest"), ENT_QUOTES, "UTF-8") ?>
                    </a>

                <?php endif; ?>

            </div>

            <!-- Φωτογραφία ή προαιρετικό βίντεο -->

            <div class="home-hero-media">

                <?php if ($videoAvailable): ?>

                    <video
                        id="home-hero-video"
                        autoplay
                        muted
                        loop
                        playsinline
                        preload="metadata"
                        poster="assets/images/noisis-library-poster.webp"
                        aria-label="<?= te("video_aria") ?>"
                    >

                        <source
                            src="assets/videos/noisis-library.mp4"
                            type="video/mp4"
                        >

                    </video>

                    <button
                        id="home-video-toggle"
                        type="button"
                        class="home-video-toggle home-comet"
                        aria-label="<?= te("video_pause") ?>"
                    >
                        <?= te("video_pause") ?>
                    </button>

                <?php else: ?>

                    <img
                        src="assets/images/noisis-library-poster.webp"
                        alt="<?= te("video_fallback_alt") ?>"
                    >

                <?php endif; ?>

                <div class="home-media-caption">
                    <span><?= te("brand_upper") ?></span>
                    <span><?= te("video_tagline") ?></span>
                </div>

            </div>

        </section>

        <!-- ===== SERVICES ===== -->

        <section
            class="home-section"
            aria-labelledby="services-title"
        >

            <p class="home-eyebrow">
                <?= te("services_eyebrow") ?>
            </p>

            <h2 id="services-title">
                <?= te("services_title") ?>
            </h2>

            <!-- ΜΟΝΟ ΕΝΑ home-features container -->

            <div class="home-features">

                <!-- Κατάλογος βιβλίων -->

                <a
                    href="<?= htmlspecialchars(
                        $booksLink,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>"
                    class="home-feature home-comet"
                >

                    <span
                        class="home-feature-icon"
                        aria-hidden="true"
                    >
                        📚
                    </span>

                    <h3><?= te("books_title") ?></h3>

                    <p>
                        <?= te("books_description") ?>
                    </p>

                </a>

                <!-- Κρατήσεις -->

                <a
                    href="<?= htmlspecialchars(
                        $reservationsLink,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>"
                    class="home-feature home-comet"
                >

                    <span
                        class="home-feature-icon"
                        aria-hidden="true"
                    >
                        📅
                    </span>

                    <h3><?= te("reservations_title") ?></h3>

                    <p>
                        <?= te("reservations_description") ?>
                    </p>

                </a>

                <!-- Προσωπικός λογαριασμός -->

                <a
                    href="<?= htmlspecialchars(
                        $accountLink,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>"
                    class="home-feature home-comet"
                >

                    <span
                        class="home-feature-icon"
                        aria-hidden="true"
                    >
                        👤
                    </span>

                    <h3><?= te("account_title") ?></h3>

                    <p>
                        <?= te("account_description") ?>
                    </p>

                </a>

            </div>

        </section>

        <!-- ===== LOCATION / MAP ===== -->

        <section
            class="home-section home-location"
            aria-labelledby="location-title"
        >

            <div class="home-location-heading">

                <div>

                    <p class="home-eyebrow">
                        <?= te("location_eyebrow") ?>
                    </p>

                    <h2 id="location-title">
                        <?= te("location_title") ?>
                    </h2>

                </div>

                <p class="home-muted">
        <?= te("location_description") ?>
    </p>

            </div>

            <div
                id="map"
                role="region"
                aria-label="<?= te("map_area_aria") ?>"
            ></div>

            <p class="home-map-note">
        <?= te("map_note") ?>
    </p>

        </section>

    </main>

    <!-- ===== FOOTER ===== -->

    <footer class="home-footer">

        <div class="home-container home-footer-inner">

            <span>
                © 2026 <?= te("brand_name") ?>
            </span>

            <span>
                <?= te("footer_project") ?>
            </span>

        </div>

    </footer>

    <!-- ===== LEAFLET ===== -->

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>

        const noisisMapText = {
            title: <?= json_encode(t("map_marker_title"), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
            description: <?= json_encode(t("map_marker_description"), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
            unavailable: <?= json_encode(t("map_unavailable"), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
        };
        const noisisVideoText = {
            play: <?= json_encode(t("video_play"), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
            pause: <?= json_encode(t("video_pause"), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
            error: <?= json_encode(t("video_play_error"), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
        };

        const latitude = 40.629897;
        const longitude = 22.951889;

        if (typeof L !== "undefined") {

            const map = L.map("map").setView(
                [latitude, longitude],
                15
            );

            L.tileLayer(
                "https://tile.openstreetmap.org/{z}/{x}/{y}.png",
                {
                    maxZoom: 19,
                    attribution: "&copy; OpenStreetMap contributors"
                }
            ).addTo(map);

            L.marker([latitude, longitude])
                .addTo(map)
                .bindPopup(
                    "<strong>" + noisisMapText.title + "</strong>" +
                    "<p>" + noisisMapText.description + "</p>"
                );

        } else {

            document.getElementById("map").textContent =
                noisisMapText.unavailable;
        }

        // ===== OPTIONAL HERO VIDEO =====

        const heroVideo = document.getElementById(
            "home-hero-video"
        );

        const videoButton = document.getElementById(
            "home-video-toggle"
        );

        if (heroVideo && videoButton) {

            const motionPreference = window.matchMedia(
                "(prefers-reduced-motion: reduce)"
            );

            function updateVideoButton() {

                videoButton.textContent = heroVideo.paused
                    ? noisisVideoText.play
                    : noisisVideoText.pause;

                videoButton.setAttribute(
                    "aria-label",
                    videoButton.textContent
                );
            }

            videoButton.addEventListener(
                "click",
                async () => {

                    if (heroVideo.paused) {

                        try {
                            await heroVideo.play();
                        } catch (error) {
                            console.warn(
                                noisisVideoText.error,
                                error
                            );
                        }

                    } else {

                        heroVideo.pause();
                    }

                    updateVideoButton();
                }
            );

            heroVideo.addEventListener(
                "play",
                updateVideoButton
            );

            heroVideo.addEventListener(
                "pause",
                updateVideoButton
            );

            if (motionPreference.matches) {
                heroVideo.pause();
            }

            updateVideoButton();
        }

    </script>

</body>
</html>
