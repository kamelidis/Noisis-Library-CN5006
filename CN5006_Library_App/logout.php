<?php
session_start();
$logoutLanguage = in_array($_SESSION["language"] ?? "el", ["el", "en"], true)
    ? $_SESSION["language"]
    : "el";

$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();

header("Location: index.php?lang=" . urlencode($logoutLanguage));
exit;