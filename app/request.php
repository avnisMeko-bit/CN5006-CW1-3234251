<?php

declare(strict_types=1);

/**
 * Διαβάζει ένα πεδίο από την υποβολή της φόρμας.
 *
 * @param string $field Το όνομα του πεδίου στο POST.
 * @return string Η τιμή ή κενό κείμενο αν το πεδίο λείπει ή δεν είναι συμβολοσειρά.
 */
function postString(string $field): string
{
    $value = $_POST[$field] ?? '';

    return is_string($value) ? $value : '';
}

/**
 * Προετοιμάζει το email από τη φόρμα σύνδεσης ή εγγραφής.
 *
 * @return string Το email με πεζά γράμματα και χωρίς κενά στα άκρα.
 */
function postEmail(): string
{
    return strtolower(trim(postString('email')));
}
