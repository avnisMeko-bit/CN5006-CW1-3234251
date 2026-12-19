<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/session.php';
require_once __DIR__ . '/../app/request.php';
require_once __DIR__ . '/../app/classes/Database.php';
require_once __DIR__ . '/../app/classes/Auth.php';
require_once __DIR__ . '/../app/views/login.php';

Auth::requireGuest();
$email = '';
$errors = [];

// Επεξεργαζόμαστε τα στοιχεία μόνο όταν η φόρμα υποβάλλεται με POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = postEmail();
    $password = postString('password');

    // Ελέγχουμε το CSRF token πριν αναζητήσουμε τον χρήστη στη βάση.
    if (!validCsrfSubmission()) {
        http_response_code(403);
        $errors['form'] = 'Συμπλήρωσε ξανά τη φόρμα και δοκίμασε πάλι.';
    } else {
        try {
            // Η Auth::login ελέγχει πρώτα τα πεδία και μετά επαληθεύει τον κωδικό.
            $errors = Auth::login($email, $password);
            if ($errors === []) {
                // Τα στοιχεία του χρήστη είναι πλέον στη συνεδρία. Το 303 οδηγεί στο dashboard με GET.
                header('Location: ../dashboard/', true, 303);
                exit;
            }
            // Το 422 δηλώνει πρόβλημα στα στοιχεία σύνδεσης και το 503 πρόβλημα με τη βάση.
            http_response_code(422);
        } catch (PDOException $error) {
            http_response_code(503);
            $errors['form'] = 'Δεν μπορέσαμε να σε συνδέσουμε. Δοκίμασε ξανά σε λίγο.';
        }
    }
}

renderLogin($email, csrfToken(), $errors);
