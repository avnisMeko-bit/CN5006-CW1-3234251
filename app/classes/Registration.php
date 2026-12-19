<?php

declare(strict_types=1);

/**
 * Ελέγχει τα στοιχεία εγγραφής και δημιουργεί τον λογαριασμό.
 */
final class Registration
{
    public const ROLE_IDS = [
        'member' => Auth::MEMBER,
        'librarian' => Auth::LIBRARIAN,
    ];

    private const MEMBER_CODE = 'MEMB2026';
    private const LIBRARIAN_CODE = 'LIBR2026';

    /**
     * Ελέγχει στον διακομιστή τον ειδικό κωδικό εγγραφής.
     *
     * @param string $role Η τιμή της επιλογής ρόλου στη φόρμα (member ή librarian).
     * @param string $code Ο κωδικός εγγραφής που πληκτρολόγησε ο χρήστης.
     * @return bool true μόνο αν ο ρόλος είναι γνωστός και ο κωδικός του ταιριάζει.
     */
    public static function codeMatches(string $role, string $code): bool
    {
        return ($role === 'member' && $code === self::MEMBER_CODE)
            || ($role === 'librarian' && $code === self::LIBRARIAN_CODE);
    }

    /**
     * Ελέγχει τα πέντε πεδία πριν από την αποθήκευση.
     *
     * @param array{username: string, email: string, role: string, password: string, registration_code: string} $values
     * @return array<string, string> Μηνύματα με κλειδί το όνομα του πεδίου που έχει σφάλμα.
     */
    private static function validate(array $values): array
    {
        $errors = Auth::validateCredentials($values['email'], $values['password'], true);

        // Το \p{M} δέχεται και τόνους που γράφονται ως ξεχωριστοί χαρακτήρες.
        if (!preg_match('/^[\p{L}\p{M}\p{N}._-]{3,30}$/uD', $values['username'])) {
            $errors['username'] = 'Το όνομα χρήστη πρέπει να έχει 3–30 χαρακτήρες: γράμματα, αριθμούς, τελεία, _ ή -.';
        }

        $role = $values['role'];
        $code = $values['registration_code'];
        if (!isset(self::ROLE_IDS[$role])) {
            $errors['role'] = 'Διάλεξε «Μέλος» ή «Βιβλιοθηκονόμος».';
        }

        if (!preg_match('/^[A-Za-z0-9]{8}$/D', $code)) {
            $errors['registration_code'] = 'Γράψε τον κωδικό 8 χαρακτήρων που σου έδωσε η βιβλιοθήκη.';
        } elseif (isset(self::ROLE_IDS[$role]) && !self::codeMatches($role, $code)) {
            $errors['registration_code'] = 'Ο κωδικός εγγραφής δεν ταιριάζει με τον ρόλο που διάλεξες.';
        }

        return $errors;
    }

    /**
     * Αποθηκεύει τον χρήστη και το hash του κωδικού του.
     *
     * @param array{username: string, email: string, role: string, password: string, registration_code: string} $values
     * @return array<string, string> Κενός πίνακας σε επιτυχία ή σφάλματα πεδίων και φόρμας.
     * @throws PDOException Αν προκύψει σφάλμα βάσης εκτός από διπλό όνομα χρήστη ή email.
     * @throws ValueError Αν ο αλγόριθμος απορρίψει τον κωδικό πρόσβασης.
     */
    public static function register(array $values): array
    {
        $errors = self::validate($values);
        if ($errors !== []) {
            return $errors;
        }

        $statement = Database::connection()->prepare(
            'INSERT INTO users (role_id, username, email, password_hash)
             VALUES (:role_id, :username, :email, :password_hash)'
        );

        // Αν η PHP δεν υποστηρίζει Argon2id, χρησιμοποιούμε τον προεπιλεγμένο αλγόριθμό της.
        $algorithm = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT;

        try {
            $statement->execute([
                'role_id' => self::ROLE_IDS[$values['role']],
                'username' => $values['username'],
                'email' => $values['email'],
                'password_hash' => password_hash($values['password'], $algorithm),
            ]);
        } catch (PDOException $error) {
            // Το σφάλμα 1062 σημαίνει ότι το όνομα χρήστη ή το email υπάρχει ήδη.
            if (($error->errorInfo[1] ?? null) === 1062) {
                return ['form' => 'Το όνομα χρήστη ή το email που έδωσες χρησιμοποιείται ήδη.'];
            }
            throw $error;
        }

        return [];
    }
}
