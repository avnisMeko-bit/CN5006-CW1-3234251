<?php

declare(strict_types=1);

// Η PHP συνεχίζει την υπάρχουσα συνεδρία ή δημιουργεί μια νέα.
session_start();

/**
 * Δημιουργεί το CSRF token μόνο στην πρώτη κλήση κάθε συνεδρίας.
 *
 * @return string Το κοινό token που χρησιμοποιούν όλες οι φόρμες της συνεδρίας.
 */
function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        // Η random_bytes παράγει 32 τυχαία byte και η bin2hex τα μετατρέπει σε 64 δεκαεξαδικούς χαρακτήρες.
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Ελέγχει το CSRF token της υποβολής.
 *
 * @return bool true αν το POST περιέχει συμβολοσειρά που ταιριάζει με το token της συνεδρίας.
 */
function validCsrfSubmission(): bool
{
    $submitted = $_POST['csrf_token'] ?? null;

    // Για token ίδιου μήκους η hash_equals δεν σταματά στην πρώτη διαφορά.
    return isset($_SESSION['csrf_token'])
        && is_string($submitted)
        && hash_equals($_SESSION['csrf_token'], $submitted);
}
