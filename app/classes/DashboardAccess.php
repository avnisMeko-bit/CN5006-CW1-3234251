<?php

declare(strict_types=1);

/**
 * Ορίζει ποιες σελίδες μπορεί να ανοίξει κάθε ρόλος.
 */
final class DashboardAccess
{
    // Το μενού και ο έλεγχος πρόσβασης χρησιμοποιούν τον ίδιο πίνακα δικαιωμάτων.
    private const PAGES = [
        'catalogue' => ['role_id' => Auth::MEMBER, 'label' => 'Κατάλογος βιβλίων'],
        'my-reservations' => ['role_id' => Auth::MEMBER, 'label' => 'Οι κρατήσεις σου'],
        'my-loans' => ['role_id' => Auth::MEMBER, 'label' => 'Οι δανεισμοί σου'],
        'manage-books' => ['role_id' => Auth::LIBRARIAN, 'label' => 'Διαχείριση βιβλίων'],
        'manage-reservations' => ['role_id' => Auth::LIBRARIAN, 'label' => 'Διαχείριση κρατήσεων'],
        'manage-loans' => ['role_id' => Auth::LIBRARIAN, 'label' => 'Διαχείριση δανεισμών'],
    ];

    /**
     * Αναζητά μια ενότητα στον πίνακα δικαιωμάτων.
     *
     * @param string $key Η τιμή της παραμέτρου page στη διεύθυνση.
     * @return array{role_id: int, label: string}|null Ο απαιτούμενος ρόλος και ο τίτλος ή null για άγνωστη ενότητα.
     */
    public static function page(string $key): ?array
    {
        return self::PAGES[$key] ?? null;
    }

    /**
     * Επιλέγει τις σελίδες που επιτρέπεται να ανοίξει ο χρήστης.
     *
     * @param int $roleId Το αναγνωριστικό ρόλου από τη συνεδρία.
     * @return array<string, string> Τίτλοι μενού με κλειδί την τιμή της παραμέτρου page.
     */
    public static function menuFor(int $roleId): array
    {
        $menu = [];
        foreach (self::PAGES as $key => $page) {
            if ($page['role_id'] === $roleId) {
                $menu[$key] = $page['label'];
            }
        }

        return $menu;
    }
}
