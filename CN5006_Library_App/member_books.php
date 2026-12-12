<?php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/translations.php";

// Πρόσβαση μόνο σε μέλη.
requireRole(1);

// Στοιχεία της συγκεκριμένης σελίδας.
$pageTitle = t("member_books_title");
$pageRoleLabel = t("member_page_label");

// Φόρτωση της κοινής εμφάνισης.
require __DIR__ . "/placeholder_template.php";
