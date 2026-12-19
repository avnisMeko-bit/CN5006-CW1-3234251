<?php

declare(strict_types=1);

/**
 * Διαχειρίζεται τη σύνδεση και την αποσύνδεση του χρήστη.
 */
final class Auth
{
    public const MEMBER = 1;
    public const LIBRARIAN = 2;

    public const ROLE_LABELS = [
        self::MEMBER => 'Μέλος',
        self::LIBRARIAN => 'Βιβλιοθηκονόμος',
    ];

    /**
     * Ελέγχει τα κοινά πεδία σύνδεσης και εγγραφής.
     *
     * @param string $email Η διεύθυνση που έδωσε ο χρήστης.
     * @param string $password Ο κωδικός όπως υποβλήθηκε στη φόρμα.
     * @param bool $forRegistration Στην εγγραφή απαιτούνται τουλάχιστον οκτώ χαρακτήρες.
     * @return array<string, string> Μηνύματα ανά πεδίο ή κενός πίνακας αν τα στοιχεία είναι έγκυρα.
     */
    public static function validateCredentials(string $email, string $password, bool $forRegistration = false): array
    {
        $errors = [];

        if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || str_contains($email, '"') || str_contains($email, '[')) {
            $errors['email'] = 'Γράψε ένα έγκυρο email, έως 254 χαρακτήρες, π.χ. maria@example.com.';
        }

        if ($forRegistration && mb_strlen($password, 'UTF-8') < 8) {
            $errors['password'] = 'Διάλεξε κωδικό με τουλάχιστον 8 χαρακτήρες.';
        } elseif ($password === '') {
            $errors['password'] = 'Γράψε τον κωδικό πρόσβασής σου.';
        }

        return $errors;
    }

    /**
     * Αποθηκεύει τα στοιχεία στη συνεδρία μόνο αν πετύχει η σύνδεση.
     *
     * @param string $email Η διεύθυνση με την οποία αναζητούμε τον λογαριασμό.
     * @param string $password Ο κωδικός που θα ελεγχθεί με το αποθηκευμένο hash.
     * @return array<string, string> Σφάλματα ανά πεδίο ή γενικό μήνυμα στο form. Κενός πίνακας σε επιτυχία.
     * @throws PDOException Αν αποτύχει η πρόσβαση στη βάση.
     */
    public static function login(string $email, string $password): array
    {
        $errors = self::validateCredentials($email, $password);
        if ($errors !== []) {
            return $errors;
        }

        // Περνάμε το email ως παράμετρο ώστε να μείνει χωριστά από την εντολή SQL.
        $statement = Database::connection()->prepare(
            'SELECT id, username, role_id, password_hash FROM users WHERE email = :email'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        // Το κοινό μήνυμα αποτυχίας δεν αποκαλύπτει αν υπάρχει λογαριασμός με αυτό το email.
        if (!$user || !isset(self::ROLE_LABELS[$user['role_id']])
            || !password_verify($password, $user['password_hash'])) {
            return ['form' => 'Η σύνδεση απέτυχε. Έλεγξε το email και τον κωδικό σου.'];
        }

        // Μετά τη σύνδεση αλλάζουμε το αναγνωριστικό της συνεδρίας για να ακυρωθεί το παλιό.
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = (int) $user['role_id'];

        return [];
    }

    /**
     * Ελέγχει αν η συνεδρία περιέχει τα στοιχεία σύνδεσης.
     *
     * @return bool true αν υπάρχουν τα user_id, username και role_id.
     */
    public static function isSignedIn(): bool
    {
        return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id']);
    }

    /**
     * Αν ο χρήστης έχει ήδη συνδεθεί, τον οδηγεί στον λογαριασμό του.
     */
    public static function requireGuest(): void
    {
        if (self::isSignedIn()) {
            header('Location: ../dashboard/', true, 303);
            exit;
        }
    }

    /**
     * Τερματίζει τη συνεδρία και ζητά τη διαγραφή του cookie της.
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            // Κρατάμε τις ρυθμίσεις του cookie και ορίζουμε λήξη στο παρελθόν.
            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'],
            ]);
        }

        session_destroy();
    }
}
