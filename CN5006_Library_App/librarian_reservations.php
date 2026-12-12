<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/translations.php";

requireRole(2);

$pageTitle = t("librarian_reservations_title");
$pageRoleLabel = t("librarian_page_label");

require __DIR__ . "/placeholder_template.php";
