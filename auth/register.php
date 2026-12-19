<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/session.php';
require_once __DIR__ . '/../app/request.php';
require_once __DIR__ . '/../app/classes/Database.php';
require_once __DIR__ . '/../app/classes/Auth.php';
require_once __DIR__ . '/../app/classes/Registration.php';
require_once __DIR__ . '/../app/views/register.php';

Auth::requireGuest();
$registered = $_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['success'] ?? '') === '1';
$values = ['username' => '', 'email' => '', 'role' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = [
        'username' => trim(postString('username')),
        'email' => postEmail(),
        'role' => postString('role'),
    ];
    $code = trim(postString('registration_code'));

    if (!validCsrfSubmission()) {
        http_response_code(403);
        $errors['form'] = 'Συμπλήρωσε ξανά τη φόρμα και δοκίμασε πάλι.';
    } elseif (isset($_POST['check_code'])) {
        // Το αίτημα της JavaScript ελέγχει μόνο τον κωδικό εγγραφής.
        header('Content-Type: application/json');
        echo json_encode(Registration::codeMatches($values['role'], $code));
        exit;
    } else {
        try {
            // Οι κωδικοί δεν επιστρέφουν στη φόρμα αν γίνει λάθος.
            $errors = Registration::register($values + [
                'password' => postString('password'),
                'registration_code' => $code,
            ]);

            if ($errors === []) {
                // Με το 303 η ανανέωση της σελίδας δεν υποβάλλει ξανά τη φόρμα εγγραφής.
                header('Location: register.php?success=1', true, 303);
                exit;
            }
            http_response_code(422);
        } catch (PDOException | ValueError $error) {
            http_response_code(503);
            $errors['form'] = 'Δεν μπορέσαμε να ολοκληρώσουμε την εγγραφή σου. Δοκίμασε ξανά σε λίγο.';
        }
    }
}

renderRegistration($registered, csrfToken(), $values, $errors);
