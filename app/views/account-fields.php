<?php

declare(strict_types=1);

/**
 * Κωδικοποιεί ειδικούς χαρακτήρες για ασφαλή εμφάνιση σε HTML.
 *
 * @param string $value Το αρχικό κείμενο.
 * @return string Κείμενο κατάλληλο για περιεχόμενο HTML ή για τιμή γνωρίσματος σε εισαγωγικά.
 */
function accountHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Φορτώνει τα αρχεία της σελίδας και εμφανίζει την κοινή κεφαλίδα.
 *
 * @param string $title Ο τίτλος της καρτέλας.
 * @param 'login'|'register'|'dashboard' $page Καθορίζει ποια αρχεία CSS και JavaScript φορτώνονται.
 * @param string|null $logoutCsrfToken Αν δοθεί token, η κεφαλίδα εμφανίζει τη φόρμα αποσύνδεσης.
 */
function accountHeader(string $title, string $page, ?string $logoutCsrfToken = null): void
{
    ?>
<!doctype html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= accountHtml($title) ?> | Βιβλιοθήκη Αθηνών</title>
    <link rel="icon" type="image/svg+xml" href="../assets/favicon.svg">
    <link rel="stylesheet" href="../assets/css/common.css">
    <link rel="stylesheet" href="../assets/css/account.css">
    <?php if ($page === 'register'): ?>
        <link rel="stylesheet" href="../assets/css/register.css">
    <?php endif; ?>
    <?php if ($page !== 'dashboard'): ?>
        <script src="../assets/js/password-toggle.js" defer></script>
        <script src="../assets/js/account-form.js" defer></script>
    <?php endif; ?>
</head>
<body class="account-page">
    <a class="skip-link" href="#main">Μετάβαση στο περιεχόμενο</a>
    <header class="site-header">
        <div class="container header-inner account-header">
            <a class="brand" href="../" aria-label="Βιβλιοθήκη Αθηνών, αρχική σελίδα">
                <span class="brand-icon" aria-hidden="true"></span>
                <span>Βιβλιοθήκη Αθηνών</span>
            </a>
            <?php if ($logoutCsrfToken === null): ?>
                <nav class="account-nav" aria-label="Κύρια πλοήγηση">
                    <a class="button button-outline" href="../">Αρχική σελίδα</a>
                </nav>
            <?php else: ?>
                <form class="account-nav" method="post" action="../auth/logout.php">
                    <input type="hidden" name="csrf_token" value="<?= accountHtml($logoutCsrfToken) ?>">
                    <button class="button button-outline" type="submit">Αποσυνδέσου</button>
                </form>
            <?php endif; ?>
        </div>
    </header>
    <?php
}

/**
 * Αναφέρει την πηγή της φωτογραφίας στις δύο φόρμες.
 */
function accountFooter(): void
{
    ?>
    <footer class="site-footer account-footer">
        <div class="container footer-inner">
            <p class="footer-title">Εκπαιδευτικό πρωτότυπο CN5006</p>
            <p class="photo-credit">
                Ενδεικτική φωτογραφία από τον <a href="https://unsplash.com/photos/a-long-library-aisle-with-bookshelves-and-study-desks-UG3SkpWhcKM">Declan Sun</a> στο Unsplash.
            </p>
        </div>
    </footer>
    <?php
}

/**
 * Εμφανίζει το γενικό σφάλμα της φόρμας.
 *
 * @param string $message Μήνυμα που δεν αφορά μεμονωμένο πεδίο.
 */
function accountFormError(string $message): void
{
    ?>
    <div class="account-alert" role="alert" tabindex="-1">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="1.75" stroke-linecap="round" aria-hidden="true" focusable="false">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 7.5v5m0 4h.01"/>
        </svg>
        <p><?= accountHtml($message) ?></p>
    </div>
    <?php
}

/**
 * Εμφανίζει το σφάλμα δίπλα στο αντίστοιχο πεδίο.
 *
 * @param string $field Το όνομα του πεδίου καθορίζει και το id του μηνύματος.
 * @param array<string, string> $errors Μηνύματα με κλειδί το όνομα του πεδίου.
 */
function accountFieldError(string $field, array $errors): void
{
    $message = $errors[$field] ?? '';
    ?>
    <p class="form-error" id="<?= accountHtml($field) ?>-error"<?= $message === '' ? ' hidden' : '' ?>><?= accountHtml($message) ?></p>
    <?php
}

/**
 * Εμφανίζει το κοινό πεδίο email των δύο φορμών.
 *
 * @param string $email Η διεύθυνση που διατηρούμε μετά από σφάλμα.
 * @param array<string, string> $errors Το κλειδί email δίνει το μήνυμα του πεδίου.
 */
function accountEmailField(string $email, array $errors): void
{
    ?>
    <div class="account-field">
        <label for="email">Διεύθυνση email</label>
        <input id="email" name="email" type="email" autocomplete="username" maxlength="254"
               autocapitalize="off" spellcheck="false"
               aria-describedby="email-error" aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>"
               value="<?= accountHtml($email) ?>" required>
        <?php accountFieldError('email', $errors); ?>
    </div>
    <?php
}

/**
 * Εμφανίζει το κουμπί που δείχνει ή κρύβει τον κωδικό.
 *
 * @param string $inputId Το id του πεδίου που αντιστοιχεί στο aria-controls.
 * @param string $label Η ονομασία του κωδικού στη γενική για την ετικέτα του κουμπιού.
 */
function accountPasswordToggle(string $inputId, string $label): void
{
    ?>
    <button class="password-toggle" type="button" aria-controls="<?= accountHtml($inputId) ?>"
            aria-label="Εμφάνιση <?= accountHtml($label) ?>"
            data-hide-label="Απόκρυψη <?= accountHtml($label) ?>" hidden>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"
             aria-hidden="true" focusable="false">
            <g class="password-icon-show">
                <path d="M2 12c2.4-3.8 6.1-6 10-6s7.6 2.2 10 6c-2.4 3.8-6.1 6-10 6s-7.6-2.2-10-6Z"/>
                <circle cx="12" cy="12" r="2.75"/>
            </g>
            <g class="password-icon-hide">
                <path d="M3 3l18 18M10.5 6.1c.5-.1 1-.1 1.5-.1 3.9 0 7.6 2.2 10 6a16.1 16.1 0 0 1-3.2 3.7
                         M6.4 7.8A16.3 16.3 0 0 0 2 12c2.4 3.8 6.1 6 10 6 1.4 0 2.8-.3 4.1-.7
                         M10.1 10.1a2.7 2.7 0 0 0 3.8 3.8"/>
            </g>
        </svg>
    </button>
    <?php
}
