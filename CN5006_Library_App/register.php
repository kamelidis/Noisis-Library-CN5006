<?php

require_once __DIR__ . "/translations.php";
require_once __DIR__ . "/db.php";

$message = "";
$registrationSuccess = false;

$username = "";
$email = "";
$role = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";
    $registrationCode = trim(
        $_POST["registration_code"] ?? ""
    );

    // Κωδικοί που απαιτεί η εκφώνηση.

    $validCodes = [
        "member" => "MEMB2026",
        "librarian" => "LIBR2026"
    ];

    // Server-side validation.

    if (
        $username === "" ||
        mb_strlen($username) > 50
    ) {

        $message =
            t("register_invalid_username");

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 255
    ) {

        $message = t("register_invalid_email");

    } elseif (
        mb_strlen($password, "UTF-8") < 15
    ) {

        $message =
            t("register_invalid_password");

    } elseif (!isset($validCodes[$role])) {

        $message = t("register_invalid_role");

    } elseif (
        !hash_equals(
            $validCodes[$role],
            $registrationCode
        )
    ) {

        $message = t("register_invalid_code");

    } else {

        try {

            // Αναζήτηση του role_id.

            $stmt = $pdo->prepare(
                "SELECT role_id
                 FROM roles
                 WHERE role_name = ?"
            );

            $stmt->execute([$role]);

            $roleId = $stmt->fetchColumn();

            if ($roleId === false) {

                $message =
                    t("register_role_missing_db");

            } else {

                // Ασφαλές hash του password.

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Εισαγωγή χρήστη στη βάση.

                $stmt = $pdo->prepare(
                    "INSERT INTO users
                     (username, email, password_hash, role_id)
                     VALUES (?, ?, ?, ?)"
                );

                $stmt->execute([
                    $username,
                    $email,
                    $passwordHash,
                    $roleId
                ]);

                $registrationSuccess = true;

                $message =
                    t("register_success");

                // Καθαρισμός της φόρμας.

                $username = "";
                $email = "";
                $role = "";
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            if ($e->getCode() === "23000") {

                $message =
                    t("register_duplicate");

            } else {

                $message =
                    t("register_generic_error");
            }
        }
    }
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

    <title><?= te("register_page_title") ?></title>

    <link rel="stylesheet" href="style.css?v=mobile-20261213">

    <script src="theme.js?v=mobile-20261213" defer></script>
    <script src="comets.js?v=4" defer></script>
    <script>
        window.NOISIS_VALIDATION = <?= json_encode([
            'username' => t('register_invalid_username'),
            'email' => t('client_invalid_email'),
            'password' => t('client_invalid_password'),
            'role' => t('client_invalid_role'),
            'code' => t('client_missing_code')
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="register-validation.js?v=2" defer></script>

</head>

<body class="app-page register-page">

    <!-- ===== HEADER ===== -->

    <header class="register-topbar">

        <a
            href="index.php"
            class="register-brand"
            aria-label="<?= te("brand_home_aria") ?>"
        >

            
<img
    src="assets/images/noisis-logo-256.webp"
    alt=""
    class="register-logo"
    width="48"
    height="48"
>


            <span class="register-brand-text">

                <strong><?= te("brand_name") ?></strong>

                <small>
                    <?= te("brand_subtitle") ?>
                </small>

            </span>

        </a>

        <div class="register-topbar-actions">

            <a
                href="index.php"
                class="register-home-link home-comet"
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
                $languageButtonClass = "register-home-link home-comet noisis-lang-switch";
                require __DIR__ . "/language_switch.php";
            ?>
        </div>

    </header>

    <!-- ===== REGISTRATION ===== -->

    <main class="register-shell">

        <p class="register-eyebrow">
        <?= te("register_eyebrow") ?>
    </p>

        <h1><?= te("register_heading") ?></h1>

        <p class="register-description">
        <?= te("register_description") ?>
    </p>

        <!-- Μήνυμα PHP -->

        <?php if ($message !== ""): ?>

            <p
                class="register-message <?= $registrationSuccess
                    ? 'success'
                    : 'error' ?>"
                role="<?= $registrationSuccess
                    ? 'status'
                    : 'alert' ?>"
            >
                <?= htmlspecialchars(
                    $message,
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>
            </p>

        <?php endif; ?>

        <!-- Φόρμα εγγραφής -->

        <form
            method="POST"
            action="register.php"
            id="registration-form"
        >

            <!-- Μήνυμα JavaScript -->

            <p
                id="client-error"
                role="alert"
            ></p>

            <label for="username">
                Username:
            </label>

            <input
                type="text"
                id="username"
                name="username"
                value="<?= htmlspecialchars(
                    $username,
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>"
                maxlength="50"
                autocomplete="username"
                required
            >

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
                required
            >

            <label for="password">
                <?= te("password_label") ?>
            </label>

            <input
                type="password"
                id="password"
                name="password"
                minlength="15"
                autocomplete="new-password"
                required
            >

            <p class="register-hint">
        <?= te("password_hint") ?>
    </p>

            <label for="role">
                <?= te("role_label") ?>
            </label>

            <select
                id="role"
                name="role"
                required
            >

                <option value="">
                    <?= te("role_select") ?>
                </option>

                <option
                    value="member"
                    <?= $role === "member"
                        ? "selected"
                        : "" ?>
                >
                    <?= te("role_member") ?>
                </option>

                <option
                    value="librarian"
                    <?= $role === "librarian"
                        ? "selected"
                        : "" ?>
                >
                    <?= te("role_librarian") ?>
                </option>

            </select>

            <label for="registration_code">
                <?= te("registration_code_label") ?>
            </label>

            <input
                type="password"
                id="registration_code"
                name="registration_code"
                autocomplete="off"
                required
            >

            <button type="submit">
                <?= te("register") ?>
            </button>

        </form>

        <p class="register-login-link">

            <?= te("register_have_account") ?>

            <a href="login.php">
                <?= te("login") ?>
            </a>

        </p>

    </main>

</body>
</html>

