<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/session.php';
require_once __DIR__ . '/../app/classes/Auth.php';

if (Auth::isSignedIn()) {
    // Δεχόμαστε αποσύνδεση μόνο με POST και έγκυρο CSRF token.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validCsrfSubmission()) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        exit('Συμπλήρωσε ξανά τη φόρμα και δοκίμασε πάλι.');
    }

    // Η Auth::logout αδειάζει το $_SESSION και καταστρέφει τη συνεδρία.
    Auth::logout();
}

// Επιστρέφουμε στην αρχική ακόμη κι αν ο χρήστης είχε ήδη αποσυνδεθεί.
header('Location: ../', true, 303);
exit;
