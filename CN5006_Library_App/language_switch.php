<?php

require_once __DIR__ . "/translations.php";

// Βρίσκουμε ποια γλώσσα θα ενεργοποιηθεί.
$nextLanguage = currentLanguage() === "el"
    ? "en"
    : "el";

// Κάθε σελίδα μπορεί να δίνει τις δικές της CSS classes.
$languageButtonClass = $languageButtonClass
    ?? "home-btn secondary home-comet";

?>

<a
    href="?lang=<?= $nextLanguage ?>"
    class="<?= htmlspecialchars(
        $languageButtonClass,
        ENT_QUOTES,
        "UTF-8"
    ) ?>"
    hreflang="<?= $nextLanguage ?>"
    aria-label="<?= $nextLanguage === "en"
        ? "Switch to English"
        : "Αλλαγή σε ελληνικά" ?>"
>
    🌐 <?= $nextLanguage === "el" ? "GR" : "EN" ?>
</a>
