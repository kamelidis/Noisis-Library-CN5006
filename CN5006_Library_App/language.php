<?php

// Ξεκινάμε Session μόνο αν δεν υπάρχει ήδη.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Οι γλώσσες που υποστηρίζει η Νόησις.
$allowedLanguages = ["el", "en"];

// Ελέγχουμε αν ο χρήστης επέλεξε γλώσσα.
if (
    isset($_GET["lang"]) &&
    is_string($_GET["lang"]) &&
    in_array($_GET["lang"], $allowedLanguages, true)
) {
    $_SESSION["language"] = $_GET["lang"];
}

// Προεπιλεγμένη γλώσσα: Ελληνικά.
if (
    !isset($_SESSION["language"]) ||
    !in_array($_SESSION["language"], $allowedLanguages, true)
) {
    $_SESSION["language"] = "el";
}

// Επιστρέφει την ενεργή γλώσσα.
function currentLanguage(): string
{
    return $_SESSION["language"];
}
