<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/translations.php";

requireRole(1);

$pageTitle = t("member_reservations_title");
$pageRoleLabel = t("member_page_label");

require __DIR__ . "/placeholder_template.php";
