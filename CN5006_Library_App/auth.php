<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function requireRole(int $requiredRole): void
{
    if (
        !isset($_SESSION["user_id"]) ||
        !isset($_SESSION["username"]) ||
        !isset($_SESSION["role_id"])
    ) {
        header("Location: login.php");
        exit;
    }

    if ((int) $_SESSION["role_id"] !== $requiredRole) {
        http_response_code(403);
        exit("Forbidden Action");
    }
}
