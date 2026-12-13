<?php
require_once __DIR__ . "/translations.php";

require_once __DIR__ . "/db.php";

$error = "";
$email = "";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || $password === ""
    ) {
        $error = t("login_invalid_fields");

    } else {

        $stmt = $pdo->prepare(
            "SELECT user_id, username, password_hash, role_id
             FROM users
             WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            $user &&
            password_verify(
                $password,
                $user["password_hash"]
            )
        ) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = (int) $user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role_id"] = (int) $user["role_id"];

            header("Location: dashboard.php");
            exit;

        } else {

            $error = t("login_wrong_credentials");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars(currentLanguage(), ENT_QUOTES, "UTF-8") ?>">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= te("login_page_title") ?></title>

    <link rel="stylesheet" href="style.css?v=mobile-20261213">

    <script src="theme.js?v=mobile-20261213" defer></script>
    <script src="comets.js?v=3" defer></script>
</head>

<body class="app-page login-page">

    <!-- HEADER -->

    <header class="login-topbar">

        <a href="index.php"
           class="login-brand"
           aria-label="<?= te("brand_home_aria") ?>">

            
<img
    src="assets/images/noisis-logo-256.webp"
    alt=""
    class="login-logo"
    width="48"
    height="48"
>


            <span class="login-brand-text">
                <strong><?= te("brand_name") ?></strong>
                <small><?= te("brand_subtitle") ?></small>
            </span>

        </a>

        <div class="login-topbar-actions">

            <a href="index.php" class="login-home-link home-comet">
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
                $languageButtonClass = "login-home-link home-comet noisis-lang-switch";
                require __DIR__ . "/language_switch.php";
            ?>
        </div>

    </header>

    <!-- LOGIN FORM -->

    <main class="login-shell">

        <p class="login-eyebrow">
        <?= te("login_eyebrow") ?>
    </p>

        <h1><?= te("login_heading") ?></h1>

        <p class="login-description">
        <?= te("login_description") ?>
    </p>

        <?php if ($error !== ""): ?>

            <p role="alert">
                <?= htmlspecialchars(
                    $error,
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>
            </p>

        <?php endif; ?>

        <form method="POST" action="login.php" novalidate>

            <label for="email">
                Email:
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars(
                    $email,
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>"
                autocomplete="email"
                inputmode="email"
                autocapitalize="none"
                autocorrect="off"
                spellcheck="false"
                required
            >

            <label for="password">
                <?= te("password_label") ?>
            </label>

            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
            >

            <button type="submit">
                <?= te("login") ?>
            </button>

        </form>

        <p class="login-register-link">
            <?= te("login_no_account") ?>
            <a href="register.php"><?= te("hero_cta_guest") ?></a>
        </p>

    </main>

</body>
</html>

