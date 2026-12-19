<?php

declare(strict_types=1);

require_once __DIR__ . '/account-fields.php';

/**
 * Εμφανίζει τη φόρμα εγγραφής ή την επιβεβαίωση.
 *
 * @param bool $registered Δηλώνει αν ολοκληρώθηκε η εγγραφή.
 * @param string $csrfToken Το token για το κρυφό πεδίο της φόρμας.
 * @param array{username: string, email: string, role: string} $values Τα στοιχεία που διατηρούμε μετά από σφάλμα.
 * @param array<string, string> $errors Μηνύματα ανά πεδίο ή γενικό μήνυμα με κλειδί form.
 */
function renderRegistration(
    bool $registered,
    string $csrfToken,
    array $values,
    array $errors
): void {
    $title = $registered ? 'Η εγγραφή σου ολοκληρώθηκε' : 'Εγγραφή';
    accountHeader($title, 'register');
    ?>

    <main id="main" class="container account-layout" tabindex="-1">
        <div class="account-visual" aria-hidden="true"></div>
        <section class="account-content" aria-labelledby="registration-title">
            <!-- Μετά την εγγραφή εμφανίζεται η επιβεβαίωση με το κουμπί σύνδεσης. -->
            <?php if ($registered): ?>
                <h1 id="registration-title">Η εγγραφή σου ολοκληρώθηκε</h1>
                <p class="account-intro" role="status">Τώρα μπορείς να συνδεθείς με το email και τον κωδικό πρόσβασής σου.</p>
                <a class="button button-primary account-return" href="login.php">Συνδέσου</a>
            <?php else: ?>
                <h1 id="registration-title">Δημιουργία λογαριασμού</h1>
                <p class="account-intro">Έχε πρόχειρο τον ειδικό κωδικό εγγραφής που σου έδωσε η βιβλιοθήκη.</p>

                <!-- Εδώ εμφανίζουμε σφάλματα που αφορούν όλη τη φόρμα, όπως ένα email που χρησιμοποιείται ήδη. -->
                <?php if (isset($errors['form'])): ?>
                    <?php accountFormError($errors['form']); ?>
                <?php endif; ?>

                <form id="registration-form" class="account-form" method="post" action="register.php">
                    <input type="hidden" name="csrf_token" value="<?= accountHtml($csrfToken) ?>">

                    <!-- Μετά από λάθος επαναφέρουμε το όνομα χρήστη και το email με ασφαλή κωδικοποίηση HTML. -->
                    <div class="registration-pair">
                        <div class="account-field">
                            <label for="username">Όνομα χρήστη</label>
                            <input id="username" name="username" type="text" autocomplete="off"
                                   autocapitalize="off" spellcheck="false" aria-describedby="username-hint username-error"
                                   aria-invalid="<?= isset($errors['username']) ? 'true' : 'false' ?>"
                                   value="<?= accountHtml($values['username']) ?>" required>
                            <p class="form-hint" id="username-hint">3–30 χαρακτήρες, π.χ. maria_25.</p>
                            <?php accountFieldError('username', $errors); ?>
                        </div>

                        <?php accountEmailField($values['email'], $errors); ?>
                    </div>

                    <div class="account-field">
                        <!-- Το aria-describedby συνδέει το πεδίο με την υπόδειξη και το μήνυμα σφάλματος. -->
                        <label for="password">Κωδικός πρόσβασης</label>
                        <div class="password-control">
                            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8"
                                   autocapitalize="off" autocorrect="off" spellcheck="false"
                                   aria-describedby="password-hint password-error"
                                   aria-invalid="<?= isset($errors['password']) ? 'true' : 'false' ?>" required>
                            <?php accountPasswordToggle('password', 'κωδικού πρόσβασης'); ?>
                        </div>
                        <p class="form-hint" id="password-hint">Τουλάχιστον 8 χαρακτήρες.</p>
                        <?php accountFieldError('password', $errors); ?>
                    </div>

                    <!-- Με το checked διατηρούμε την επιλογή ρόλου μετά από σφάλμα. -->
                    <fieldset class="registration-role">
                        <legend>Ο ρόλος σου</legend>
                        <div class="registration-role-options">
                            <?php foreach (Registration::ROLE_IDS as $role => $roleId): ?>
                                <label class="registration-role-option">
                                    <input type="radio" name="role" value="<?= $role ?>"
                                           aria-describedby="role-error"
                                           aria-invalid="<?= isset($errors['role']) ? 'true' : 'false' ?>"
                                           <?= $values['role'] === $role ? 'checked' : '' ?> required>
                                    <span><?= Auth::ROLE_LABELS[$roleId] ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <?php accountFieldError('role', $errors); ?>
                    </fieldset>

                    <div class="account-field">
                        <label for="registration-code">Ειδικός κωδικός εγγραφής</label>
                        <div class="password-control">
                            <input id="registration-code" name="registration_code" type="password" autocomplete="off"
                                   autocapitalize="off" autocorrect="off" spellcheck="false"
                                   aria-describedby="registration-code-hint registration_code-error"
                                   aria-invalid="<?= isset($errors['registration_code']) ? 'true' : 'false' ?>" required>
                            <?php accountPasswordToggle('registration-code', 'ειδικού κωδικού εγγραφής'); ?>
                        </div>
                        <p class="form-hint" id="registration-code-hint">8 χαρακτήρες (λατινικά γράμματα ή αριθμοί).</p>
                        <?php accountFieldError('registration_code', $errors); ?>
                    </div>

                    <button class="button button-primary account-submit" type="submit">Κάνε εγγραφή</button>
                    <p class="account-alternate">Έχεις ήδη λογαριασμό; <a href="login.php">Συνδέσου</a></p>
                </form>
            <?php endif; ?>
        </section>
    </main>

    <?php accountFooter(); ?>
</body>
</html>
<?php
}
