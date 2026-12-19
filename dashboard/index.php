<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/session.php';
require_once __DIR__ . '/../app/classes/Auth.php';
require_once __DIR__ . '/../app/classes/DashboardAccess.php';
require_once __DIR__ . '/../app/views/dashboard.php';

// Χωρίς τα στοιχεία χρήστη στη συνεδρία, η σελίδα ανακατευθύνει τον επισκέπτη στη σύνδεση.
if (!Auth::isSignedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

// Ο ρόλος προέρχεται από τη συνεδρία. Η παράμετρος page επιλέγει μόνο την ενότητα.
$roleId = $_SESSION['role_id'];
$roleLabel = Auth::ROLE_LABELS[$roleId] ?? null;
$menu = DashboardAccess::menuFor($roleId);
$requestedPage = $_GET['page'] ?? null;
$pageKey = is_string($requestedPage) ? $requestedPage : null;
$page = $pageKey === null ? null : DashboardAccess::page($pageKey);

$heading = 'Καλώς ήρθες, ' . $_SESSION['username'];
$description = null;
$activePage = null;
$status = 200;

// Ελέγχουμε τον ρόλο και όταν ο χρήστης ανοίγει απευθείας τη διεύθυνση της σελίδας.
if ($roleLabel === null || ($page !== null && $page['role_id'] !== $roleId)) {
    $status = 403;
    $heading = 'Forbidden Action';
    $description = 'Αυτή η σελίδα δεν είναι διαθέσιμη για τον λογαριασμό σου.';
} elseif ($requestedPage !== null && $page === null) {
    // Το 403 δηλώνει έλλειψη δικαιώματος πρόσβασης και το 404 άγνωστη ενότητα.
    $status = 404;
    $heading = 'Η σελίδα δεν βρέθηκε';
    $description = 'Έλεγξε τη διεύθυνση ή διάλεξε μια ενότητα από το μενού.';
} elseif ($page !== null) {
    $heading = $page['label'];
    $description = 'Η ενότητα αυτή θα ολοκληρωθεί στο Β΄ Μέρος της εργασίας.';
    $activePage = $pageKey;
}

http_response_code($status);
renderDashboard($heading, $roleLabel, csrfToken(), $menu, $activePage, $description, $status);
