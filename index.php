<?php

declare(strict_types=1);

require_once __DIR__ . '/app/session.php';
require_once __DIR__ . '/app/classes/Auth.php';

$signedIn = Auth::isSignedIn();

// Κτίριο στη Δομοκού 2 — https://www.openstreetmap.org/way/82577994
$libraryName = 'Κεντρική Δημοτική Βιβλιοθήκη Αθηνών';
$libraryAddress = 'Δομοκού 2, 104 40 Αθήνα';
$latitude = '37.99322';
$longitude = '23.72139';
$mapUrl = sprintf(
    'https://www.openstreetmap.org/?mlat=%1$s&mlon=%2$s#map=18/%1$s/%2$s',
    $latitude,
    $longitude
);
$sourceUrl = 'https://www.opanda.gr/index.php/vivliothikes/item/kentriki-dimotiki-vivliothiki';
$publicHours = [
    ['Δευτέρα, Τρίτη και Παρασκευή', '09:00', '17:00'],
    ['Τετάρτη και Πέμπτη', '11:00', '19:00'],
    ['Πρώτο Σάββατο κάθε μήνα', '10:00', '14:00'],
];

?>
<!doctype html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Γνώρισε τις συλλογές και τις υπηρεσίες της Κεντρικής Δημοτικής Βιβλιοθήκης Αθηνών. Δες το ωράριο, τα στοιχεία επικοινωνίας και τον χάρτη.">
    <title><?= htmlspecialchars($libraryName, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/vendor/leaflet/leaflet.css">
    <link rel="stylesheet" href="assets/css/common.css">
    <link rel="stylesheet" href="assets/css/home.css">
    <script src="assets/vendor/leaflet/leaflet.js" defer></script>
    <script src="assets/js/home.js" defer></script>
</head>
<body>
    <a class="skip-link" href="#main">Μετάβαση στο περιεχόμενο</a>
    <!-- Στην κεφαλίδα οι επιλογές λογαριασμού αλλάζουν ανάλογα με το αν ο χρήστης έχει συνδεθεί. -->
    <header class="site-header home-header">
        <div class="container header-inner">
            <a class="brand" href="./" aria-label="Βιβλιοθήκη Αθηνών, αρχική σελίδα">
                <span class="brand-icon" aria-hidden="true"></span>
                <span>Βιβλιοθήκη Αθηνών</span>
            </a>
            <!-- Κάθε σύνδεσμος με # οδηγεί στην ενότητα με το αντίστοιχο id. -->
            <nav class="site-nav" aria-label="Κύρια πλοήγηση">
                <a href="#library">Η βιβλιοθήκη</a>
                <a href="#services">Υπηρεσίες</a>
                <a href="#visit">Επίσκεψη</a>
            </nav>
            <nav class="account-nav" aria-label="Λογαριασμός">
                <?php if ($signedIn): ?>
                    <a class="button button-primary" href="dashboard/">Λογαριασμός</a>
                <?php else: ?>
                    <a class="button button-outline" href="auth/login.php">Σύνδεση</a>
                    <a class="button button-primary" href="auth/register.php">Εγγραφή</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main id="main" class="container" tabindex="-1">
        <!-- Με το aria-labelledby ο κύριος τίτλος δίνει όνομα στην εισαγωγική ενότητα. -->
        <section class="hero" aria-labelledby="home-title">
            <div class="hero-copy">
                <p class="hero-location">Σταθμός Λαρίσης, Αθήνα</p>
                <h1 id="home-title"><?= htmlspecialchars($libraryName, ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="hero-description">Δανείσου ένα βιβλίο, διάβασε στο αναγνωστήριο ή γνώρισε την ιστορία της Αθήνας μέσα από τα αρχεία της βιβλιοθήκης.</p>
                <a class="button button-light" href="#visit">
                    Ωράριο και χάρτης <span aria-hidden="true">↓</span>
                </a>
            </div>
            <div class="hero-photo">
                <img src="assets/pictures/library-shelves.webp"
                     srcset="assets/pictures/library-shelves-small.webp 660w, assets/pictures/library-shelves.webp 1360w"
                     sizes="(max-width: 53rem) 94vw, (max-width: 77rem) 46vw, 35rem"
                     width="1360" height="1088" fetchpriority="high"
                     alt="Διάδρομος με ψηλά ράφια και τραπέζια μελέτης σε βιβλιοθήκη (ενδεικτική φωτογραφία)">
            </div>
        </section>

        <!-- Η παρουσίαση της βιβλιοθήκης παραπέμπει στον ηλεκτρονικό κατάλογο του ΟΠΑΝΔΑ. -->
        <section class="collection" id="library" aria-labelledby="library-title">
            <div class="collection-copy">
                <h2 id="library-title">Η βιβλιοθήκη</h2>
                <p>Η βιβλιοθήκη ιδρύθηκε το 1835 και σήμερα στεγάζεται στο ιστορικό κτίριο της οδού Δομοκού. Στα ράφια της θα βρεις λογοτεχνία και βιβλία γνώσεων. Αν σε ενδιαφέρει η ιστορία της Αθήνας, μπορείς να ανατρέξεις σε εφημερίδες, περιοδικά και φωτογραφίες από τις συλλογές της.</p>
                <a class="text-link" href="https://centralib.openabekt.gr/">Δες τον ηλεκτρονικό κατάλογο του ΟΠΑΝΔΑ <span aria-hidden="true">↗</span></a>
            </div>
            <img class="collection-photo" src="assets/pictures/reading-desk.webp"
                 width="960" height="710" loading="lazy"
                 alt="Ανοιχτά βιβλία και γυαλιά σε γραφείο δίπλα σε παράθυρο">
        </section>

        <!-- Κάθε υπηρεσία έχει τη δική της επικεφαλίδα μέσα στην κοινή λίστα. -->
        <section class="services" id="services" aria-labelledby="services-title">
            <h2 id="services-title">Υπηρεσίες της βιβλιοθήκης</h2>
            <ul class="service-list">
                <li class="service-card">
                    <h3>Δανεισμός βιβλίων</h3>
                    <p>Αν είσαι μέλος, μπορείς να δανειστείς βιβλία. Αναζήτησε τον τίτλο που σε ενδιαφέρει στον κατάλογο ή ζήτησε βοήθεια από το προσωπικό.</p>
                </li>
                <li class="service-card">
                    <h3>Μελέτη και έρευνα</h3>
                    <p>Στα δύο αναγνωστήρια με Wi-Fi μπορείς να διαβάσεις ή να μελετήσεις υλικό από τις συλλογές της βιβλιοθήκης.</p>
                </li>
                <li class="service-card">
                    <h3>Εκδηλώσεις και επισκέψεις</h3>
                    <p>Η βιβλιοθήκη διοργανώνει παρουσιάσεις βιβλίων και εκπαιδευτικά προγράμματα. Αν σχεδιάζεις ομαδική επίσκεψη, κλείσε πρώτα ραντεβού.</p>
                </li>
            </ul>
        </section>

        <section class="visit" id="visit" aria-labelledby="visit-title">
            <div class="visit-info">
                <h2 id="visit-title">Προγραμμάτισε την επίσκεψή σου</h2>
                <div class="visit-details">
                    <div>
                        <h3>Ωράριο λειτουργίας</h3>
                        <!-- Ο βρόχος foreach αντιστοιχίζει κάθε ομάδα ημερών στις ώρες έναρξης και λήξης. -->
                        <dl class="hours-list">
                            <?php foreach ($publicHours as [$days, $opens, $closes]): ?>
                                <div>
                                    <dt><?= htmlspecialchars($days, ENT_QUOTES, 'UTF-8') ?></dt>
                                    <dd><time><?= htmlspecialchars($opens, ENT_QUOTES, 'UTF-8') ?></time>–<time><?= htmlspecialchars($closes, ENT_QUOTES, 'UTF-8') ?></time></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    </div>
                    <div>
                        <h3>Επικοινωνία και πρόσβαση</h3>
                        <address>
                            <p><?= htmlspecialchars($libraryAddress, ENT_QUOTES, 'UTF-8') ?>, δίπλα στον Σταθμό Λαρίσης.</p>
                            <ul class="contact-list">
                                <li><a href="tel:+302108846011">210 884 6011</a></li>
                                <li><a href="tel:+302108236635">210 823 6635</a></li>
                                <li><a href="mailto:vivliothiki@opanda.gr">vivliothiki@opanda.gr</a></li>
                            </ul>
                        </address>
                        <!-- Ο σύνδεσμος προς το OpenStreetMap λειτουργεί και χωρίς JavaScript. -->
                        <a class="button button-outline map-link"
                           href="<?= htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8') ?>">
                            Άνοιξε το OpenStreetMap <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Το home.js διαβάζει τις συντεταγμένες και τη διεύθυνση από τα γνωρίσματα data-*. -->
            <div class="map-stage">
                <div id="library-map" role="region" aria-label="Διαδραστικός χάρτης της βιβλιοθήκης"
                     data-latitude="<?= htmlspecialchars($latitude, ENT_QUOTES, 'UTF-8') ?>"
                     data-longitude="<?= htmlspecialchars($longitude, ENT_QUOTES, 'UTF-8') ?>"
                     data-address="<?= htmlspecialchars($libraryAddress, ENT_QUOTES, 'UTF-8') ?>"></div>
                <p id="map-status" class="map-status" role="status">Ο χάρτης δεν φόρτωσε. Δες τη θέση της βιβλιοθήκης στο OpenStreetMap.</p>
            </div>
        </section>
    </main>

    <!-- Στο υποσέλιδο αναφέρουμε την επίσημη πηγή των πληροφοριών και τους φωτογράφους. -->
    <footer class="site-footer">
        <div class="container footer-inner">
            <div>
                <p class="footer-title">Εκπαιδευτικό πρωτότυπο CN5006</p>
                <a href="<?= htmlspecialchars($sourceUrl, ENT_QUOTES, 'UTF-8') ?>">Η βιβλιοθήκη στον ιστότοπο του ΟΠΑΝΔΑ</a>
            </div>
            <p class="photo-credit">
                Ενδεικτικές φωτογραφίες από τους
                <a href="https://unsplash.com/photos/a-long-library-aisle-with-bookshelves-and-study-desks-UG3SkpWhcKM">Declan Sun</a>
                και <a href="https://unsplash.com/photos/cx13wNqcqZ0">Jun Ren</a>
                στο Unsplash.
            </p>
        </div>
    </footer>
</body>
</html>
