<?php

declare(strict_types=1);

require_once __DIR__ . '/account-fields.php';

/**
 * Εμφανίζει τη φόρμα σύνδεσης και τυχόν σφάλματα.
 *
 * @param string $email Η διεύθυνση που διατηρούμε μετά από αποτυχημένη σύνδεση.
 * @param string $csrfToken Το token για το κρυφό πεδίο της φόρμας.
 * @param array<string, string> $errors Μηνύματα ανά πεδίο ή γενικό μήνυμα με κλειδί form.
 */
function renderLogin(string $email, string $csrfToken, array $errors): void
{
    accountHeader('Σύνδεση', 'login');
    ?>

    <main id="main" class="container account-layout" tabindex="-1">
        <div class="account-visual" aria-hidden="true"></div>
        <section class="account-content" aria-labelledby="login-title">
            <h1 id="login-title">Σύνδεση</h1>
            <p class="account-intro">Χρησιμοποίησε τα στοιχεία που έδωσες στην εγγραφή σου.</p>

            <!-- Τα γενικά σφάλματα εμφανίζονται πάνω από τη φόρμα. Κάθε πεδίο έχει και δικό του μήνυμα. -->
            <?php if (isset($errors['form'])): ?>
                <?php accountFormError($errors['form']); ?>
            <?php endif; ?>

            <form id="login-form" class="account-form" method="post" action="login.php">
                <!-- Το κρυφό πεδίο στέλνει το CSRF token μαζί με τα στοιχεία σύνδεσης. -->
                <input type="hidden" name="csrf_token" value="<?= accountHtml($csrfToken) ?>">

                <!-- Μετά από σφάλμα η PHP συμπληρώνει ξανά μόνο το email. -->
                <?php accountEmailField($email, $errors); ?>

                <div class="account-field">
                    <label for="password">Κωδικός πρόσβασης</label>
                    <div class="password-control">
                        <input id="password" name="password" type="password" autocomplete="current-password"
                               autocapitalize="off" autocorrect="off" spellcheck="false"
                               aria-describedby="password-error"
                               aria-invalid="<?= isset($errors['password']) ? 'true' : 'false' ?>" required>
                        <?php accountPasswordToggle('password', 'κωδικού πρόσβασης'); ?>
                    </div>
                    <?php accountFieldError('password', $errors); ?>
                </div>

                <button class="button button-primary account-submit" type="submit">Συνδέσου</button>
                <p class="account-alternate">Πρώτη φορά εδώ; <a href="register.php">Κάνε εγγραφή</a></p>
            </form>
        </section>
    </main>

    <?php accountFooter(); ?>
</body>
</html>
<?php
}
