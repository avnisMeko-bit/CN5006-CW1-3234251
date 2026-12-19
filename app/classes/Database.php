<?php

declare(strict_types=1);

/**
 * Διαχειρίζεται τη σύνδεση με τη βάση της βιβλιοθήκης.
 */
final class Database
{
    /**
     * Ανοίγει σύνδεση με τις ρυθμίσεις του αρχείου database.php.
     *
     * @return PDO Νέα σύνδεση με κωδικοποίηση utf8mb4.
     * @throws PDOException Αν η σύνδεση με τη βάση αποτύχει.
     */
    public static function connection(): PDO
    {
        $config = require __DIR__ . '/../config/database.php';
        // Το DSN ορίζει τον οδηγό, τον διακομιστή, τη θύρα, τη βάση και την κωδικοποίηση.
        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset=utf8mb4";

        // Η PDO αναφέρει τα σφάλματα με εξαιρέσεις. Στα αποτελέσματα τα ονόματα των στηλών γίνονται κλειδιά.
        return new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Απενεργοποιούμε την προσομοίωση ώστε η MySQL να προετοιμάζει τα ερωτήματα.
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
