-- CN5006, Μέρος Α΄. Η εισαγωγή δημιουργεί από την αρχή τη βάση της βιβλιοθήκης.
-- Προσοχή! Η επανεισαγωγή διαγράφει τους χρήστες και τα υπόλοιπα δεδομένα αυτών των πινάκων.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS cn5006_library
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cn5006_library;

-- Πρώτα διαγράφουμε την προβολή και τους πίνακες που έχουν ξένα κλειδιά.
DROP VIEW IF EXISTS book_availability;
DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS copy_allocations; -- Υπήρχε στην προηγούμενη έκδοση.
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

-- Ο πίνακας roles αποθηκεύει τον κωδικό και την ελληνική ονομασία κάθε ρόλου.
CREATE TABLE roles (
    id TINYINT UNSIGNED PRIMARY KEY,
    code VARCHAR(24) NOT NULL UNIQUE,
    name VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- Κάθε χρήστης έχει έναν ρόλο μέσω του role_id. Πολλοί χρήστες μπορούν να έχουν τον ίδιο ρόλο.
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id TINYINT UNSIGNED NOT NULL,
    username VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

-- Κάθε αντίτυπο έχει δικό του κωδικό, ακόμη κι αν ο τίτλος και το ISBN είναι ίδια.
CREATE TABLE books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    inventory_code VARCHAR(36) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(180) NOT NULL,
    isbn VARCHAR(13)
) ENGINE=InnoDB;

-- Κάθε κράτηση συνδέει ένα μέλος με συγκεκριμένο αντίτυπο και έχει ημερομηνία λήξης και κατάσταση.
CREATE TABLE reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    reserved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,
    status ENUM('active', 'cancelled', 'completed', 'expired') NOT NULL DEFAULT 'active',
    FOREIGN KEY (book_id) REFERENCES books(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Ο δανεισμός μπορεί να γίνει και χωρίς προηγούμενη κράτηση.
CREATE TABLE loans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    -- Τα user_id και librarian_id συνδέουν τον δανεισμό με το μέλος και τον βιβλιοθηκονόμο αντίστοιχα.
    librarian_id INT UNSIGNED NOT NULL,
    -- Το UNIQUE αποκλείει δεύτερο δανεισμό με την ίδια κράτηση, αλλά επιτρέπει πολλά NULL.
    reservation_id INT UNSIGNED NULL UNIQUE,
    loaned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    due_date DATE NOT NULL,
    returned_at DATETIME NULL,
    FOREIGN KEY (book_id) REFERENCES books(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (librarian_id) REFERENCES users(id),
    FOREIGN KEY (reservation_id) REFERENCES reservations(id)
) ENGINE=InnoDB;

-- Τα id 1 και 2 αντιστοιχούν στις σταθερές MEMBER και LIBRARIAN της κλάσης Auth.
INSERT INTO roles (id, code, name) VALUES
    (1, 'member', 'Μέλος'),
    (2, 'librarian', 'Βιβλιοθηκονόμος');

-- Στα έξι δοκιμαστικά αντίτυπα, τα ATH-001 και ATH-002 έχουν τον ίδιο τίτλο και ανεξάρτητη διαθεσιμότητα.
INSERT INTO books (inventory_code, title, author) VALUES
    ('ATH-001', 'Η Φόνισσα', 'Αλέξανδρος Παπαδιαμάντης'),
    ('ATH-002', 'Η Φόνισσα', 'Αλέξανδρος Παπαδιαμάντης'),
    ('ATH-003', 'Τα ψηλά βουνά', 'Ζαχαρίας Παπαντωνίου'),
    ('ATH-004', 'Η ζωή εν τάφω', 'Στράτης Μυριβήλης'),
    ('ATH-005', 'Ο γύρος του κόσμου σε 80 ημέρες', 'Ιούλιος Βερν'),
    ('ATH-006', 'Η τιμή και το χρήμα', 'Κωνσταντίνος Θεοτόκης');

-- Η διαθεσιμότητα υπολογίζεται ξεχωριστά για κάθε αντίτυπο.
CREATE VIEW book_availability AS
SELECT b.id, b.inventory_code, b.title, b.author, b.isbn,
    CASE
        -- Με το EXISTS αρκεί να βρεθεί μία ενεργή κράτηση ή ένας δανεισμός χωρίς επιστροφή.
        WHEN EXISTS (
            SELECT 1 FROM reservations r
            WHERE r.book_id = b.id AND r.status = 'active'
        ) OR EXISTS (
            SELECT 1 FROM loans l
            WHERE l.book_id = b.id AND l.returned_at IS NULL
        ) THEN 'unavailable'
        ELSE 'available'
    END AS availability
FROM books b;
