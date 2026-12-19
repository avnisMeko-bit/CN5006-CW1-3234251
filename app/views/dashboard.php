<?php

declare(strict_types=1);

require_once __DIR__ . '/account-fields.php';

/**
 * Εμφανίζει το εικονίδιο της ενότητας ή του σφάλματος.
 *
 * @param string $name Το κλειδί που επιλέγει το αντίστοιχο σχέδιο SVG.
 */
function dashboardIcon(string $name): void
{
    $path = match ($name) {
        'catalogue', 'manage-books' => 'M12 5v15M12 5a8 8 0 0 0-9-1v15a8 8 0 0 1 9 1 8 8 0 0 1 9-1V4a8 8 0 0 0-9 1Z',
        'my-reservations', 'manage-reservations' => 'M7 3v4m10-4v4M3 10h18M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Zm3 10 2 2 4-4',
        'my-loans', 'manage-loans' => 'M5 8h14m-4-4 4 4-4 4M19 16H5m4-4-4 4 4 4',
        'forbidden' => 'M7 10V7a5 5 0 0 1 10 0v3M6 10h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Zm6 5v2',
        'missing' => 'M20 20l-4.25-4.25M17.5 10.5a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z',
        default => 'M8 5l7 7-7 7',
    };
    ?>
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
         aria-hidden="true" focusable="false">
        <path d="<?= accountHtml($path) ?>"/>
    </svg>
    <?php
}

/**
 * Εμφανίζει το μενού του χρήστη και το μήνυμα της σελίδας.
 *
 * @param string $heading Το καλωσόρισμα, ο τίτλος ενότητας ή το μήνυμα σφάλματος.
 * @param string|null $roleLabel Η ονομασία του ρόλου ή null αν ο ρόλος είναι άγνωστος.
 * @param string $csrfToken Το token της φόρμας αποσύνδεσης.
 * @param array<string, string> $menu Τίτλοι ενοτήτων με κλειδί την τιμή της παραμέτρου page.
 * @param string|null $activePage Το κλειδί της ενεργής ενότητας ή null αν δεν έχει επιλεγεί ενότητα.
 * @param string|null $description Το μήνυμα κάτω από τον τίτλο, αν υπάρχει.
 * @param int $status Ο κωδικός HTTP που καθορίζει την εμφάνιση σφάλματος.
 */
function renderDashboard(
    string $heading,
    ?string $roleLabel,
    string $csrfToken,
    array $menu,
    ?string $activePage,
    ?string $description,
    int $status = 200
): void {
    $pageTitle = $description === null ? 'Ο λογαριασμός σου' : $heading;
    $isError = $status >= 400;
    accountHeader($pageTitle, 'dashboard', $csrfToken);
    ?>

    <main id="main" class="container dashboard-layout" tabindex="-1">
        <section class="dashboard-banner<?= $isError ? ' dashboard-banner-error' : '' ?>" aria-labelledby="dashboard-title">
            <!-- Ο κωδικός HTTP καθορίζει ποιο εικονίδιο σφάλματος θα εμφανιστεί. -->
            <?php if ($isError): ?>
                <span class="dashboard-status"><?= $status ?></span>
                <span class="dashboard-status-icon"><?php dashboardIcon($status === 403 ? 'forbidden' : 'missing'); ?></span>
            <?php endif; ?>

            <h1 id="dashboard-title"<?= $status === 403 ? ' lang="en"' : '' ?>><?= accountHtml($heading) ?></h1>

            <?php if ($roleLabel !== null): ?>
                <p class="dashboard-role">Ο ρόλος σου <strong><?= accountHtml($roleLabel) ?></strong></p>
            <?php endif; ?>

            <?php if ($description !== null): ?>
                <p class="dashboard-description"><?= accountHtml($description) ?></p>
                <?php if ($roleLabel !== null): ?>
                    <p class="dashboard-return"><a href="./">Πίσω στον λογαριασμό σου</a></p>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <?php if ($menu !== []): ?>
            <nav class="dashboard-navigation" aria-labelledby="dashboard-menu-title">
                <h2 id="dashboard-menu-title">Οι επιλογές σου</h2>
                <ul class="dashboard-menu" role="list">
                    <!-- Για κάθε επιτρεπόμενη ενότητα το κλειδί μπαίνει στη διεύθυνση και ο τίτλος στον σύνδεσμο. -->
                    <?php foreach ($menu as $key => $label): ?>
                        <li>
                            <!-- Το aria-current δηλώνει την ενεργή σελίδα στους αναγνώστες οθόνης. -->
                            <a class="dashboard-link"
                               href="./?page=<?= accountHtml(rawurlencode($key)) ?>"<?= $key === $activePage ? ' aria-current="page"' : '' ?>>
                                <span class="dashboard-link-icon"><?php dashboardIcon($key); ?></span>
                                <span><?= accountHtml($label) ?></span>
                                <span class="dashboard-chevron"><?php dashboardIcon('next'); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </main>
</body>
</html>
<?php
}
