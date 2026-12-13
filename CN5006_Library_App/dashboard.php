<?php
require_once __DIR__ . "/translations.php";

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["username"]) ||
    !isset($_SESSION["role_id"])
) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"];
$roleId = (int) $_SESSION["role_id"];

if ($roleId === 1) {
    $roleName = t("role_member");
} elseif ($roleId === 2) {
    $roleName = t("role_librarian");
} else {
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

    <title><?= te("dashboard_page_title") ?></title>

   <link rel="stylesheet" href="style.css?v=mobile-20261213">

    <script src="theme.js?v=mobile-20261213" defer></script>
    <script src="comets.js" defer></script>
    <script src="dashboard-ripples.js" defer></script>
</head>

<body class="app-page dashboard-page">

    <main class="dashboard-shell">

        <!-- Επάνω μπάρα, έξω από την κάρτα -->

        <header class="dashboard-topbar">

            
<a href="index.php" class="dashboard-brand"
   aria-label="<?= te("brand_home_aria") ?>">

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

        <!-- Κάρτα καλωσορίσματος -->

        <section class="dashboard-hero">

            <div>

                <p class="dashboard-eyebrow">
        <?= te("dashboard_eyebrow") ?>
    </p>

                <h1>
                    <?= te("dashboard_welcome") ?>
                    <?= htmlspecialchars(
                        $username,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>!
                </h1>

                <p class="dashboard-role">
                    <?= te("dashboard_role_prefix") ?>
                    <strong>
                        <?= htmlspecialchars(
                            $roleName,
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>
                    </strong>
                </p>

            </div>

            <a
                href="logout.php"
                class="dashboard-logout"
            >
                <?= te("logout") ?>
            </a>

        </section>

        <!-- Επιλογές ανάλογα με τον ρόλο -->

        <section class="dashboard-section">

            <h2><?= te("dashboard_features") ?></h2>

            <div class="dashboard-grid">

                <?php if ($roleId === 1): ?>

                    <!-- Μέλος -->

                    <a
                        href="member_books.php"
                        class="dashboard-card"
                    >
                        <span class="dashboard-icon">📚</span>
                        <h3><?= te("member_books_title") ?></h3>
                        <p>
                            <?= te("member_books_description") ?>
                        </p>
                    </a>

                    <a
                        href="member_reservations.php"
                        class="dashboard-card"
                    >
                        <span class="dashboard-icon">📅</span>
                        <h3><?= te("member_reservations_title") ?></h3>
                        <p>
                            <?= te("member_reservations_description") ?>
                        </p>
                    </a>

                    <a
                        href="member_loans.php"
                        class="dashboard-card"
                    >
                        <span class="dashboard-icon">📖</span>
                        <h3><?= te("member_loans_title") ?></h3>
                        <p>
                            <?= te("member_loans_description") ?>
                        </p>
                    </a>

                <?php elseif ($roleId === 2): ?>

                    <!-- Βιβλιοθηκονόμος -->

                    <a
                        href="librarian_books.php"
                        class="dashboard-card"
                    >
                        <span class="dashboard-icon">📚</span>
                        <h3><?= te("librarian_books_title") ?></h3>
                        <p>
                            <?= te("librarian_books_description") ?>
                        </p>
                    </a>

                    <a
                        href="librarian_reservations.php"
                        class="dashboard-card"
                    >
                        <span class="dashboard-icon">📅</span>
                        <h3><?= te("librarian_reservations_title") ?></h3>
                        <p>
                            <?= te("librarian_reservations_description") ?>
                        </p>
                    </a>

                    <a
                        href="librarian_loans.php"
                        class="dashboard-card"
                    >
                        <span class="dashboard-icon">📖</span>
                        <h3><?= te("librarian_loans_title") ?></h3>
                        <p>
                            <?= te("librarian_loans_description") ?>
                        </p>
                    </a>

                <?php endif; ?>

            </div>

            <p class="dashboard-note">
        <?= te("dashboard_note") ?>
    </p>

        </section>

    </main>

</body>
</html>
