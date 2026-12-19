# CN5006 — Κεντρική Δημοτική Βιβλιοθήκη Αθηνών

Στο Α΄ Μέρος μπορείς να δεις το ωράριο και τις υπηρεσίες, να κάνεις εγγραφή και να συνδεθείς. Στον λογαριασμό σου θα βρεις μια προεπισκόπηση των ενοτήτων που αντιστοιχούν στον ρόλο σου.

## Εγκατάσταση στο XAMPP

1. Αντέγραψε τον φάκελο `prototype` στο `C:\xampp\htdocs\` και ξεκίνησε τον Apache και τη MySQL από το XAMPP.
2. Στο [phpMyAdmin](http://localhost/phpmyadmin/) επίλεξε **Εισαγωγή** και φόρτωσε το `prototype/database/cn5006_library.sql`. Θα δημιουργηθεί η βάση `cn5006_library` με δύο ρόλους και έξι αντίτυπα βιβλίων.
3. Άνοιξε την [αρχική σελίδα](http://localhost/prototype/). Για να δεις τον χάρτη, χρειάζεσαι σύνδεση στο διαδίκτυο.

**Προσοχή!** Αν φορτώσεις ξανά το αρχείο SQL, θα χάσεις τα υπάρχοντα δεδομένα της εφαρμογής.
Οι ρυθμίσεις σύνδεσης βρίσκονται στο `app/config/database.php`. Χρησιμοποίησε τον λογαριασμό `root` με κενό κωδικό μόνο για τοπικές δοκιμές.

## Δοκιμή των δύο ρόλων

1. Κάνε μία εγγραφή για κάθε ρόλο με τον αντίστοιχο κωδικό της εκφώνησης. Για κάθε λογαριασμό χρησιμοποίησε διαφορετικό όνομα χρήστη και email.
2. Συνδέσου ως μέλος και άνοιξε τον [κατάλογο](http://localhost/prototype/dashboard/?page=catalogue). Έπειτα, συνδέσου ως βιβλιοθηκονόμος και άνοιξε τη [διαχείριση βιβλίων](http://localhost/prototype/dashboard/?page=manage-books).
3. Αν ανοίξεις τη σελίδα του άλλου ρόλου, θα δεις **Forbidden Action** (HTTP 403). Αποσυνδέσου και άνοιξε ξανά τον [λογαριασμό σου](http://localhost/prototype/dashboard/) για να δεις τη φόρμα σύνδεσης.

## Πηγές

- Δες το ωράριο και τα στοιχεία της βιβλιοθήκης στον [ΟΠΑΝΔΑ](https://www.opanda.gr/index.php/vivliothikes/item/kentriki-dimotiki-vivliothiki) και στον [Δήμο Αθηναίων](https://www.cityofathens.gr/deltio-typoy/dimos-athinaion-epanaleitourgei-i-dim/).
- Ο χάρτης χρησιμοποιεί [Leaflet](https://leafletjs.com/) και δεδομένα των συντελεστών του [OpenStreetMap](https://www.openstreetmap.org/way/82577994). Δες την [άδεια του Leaflet](assets/vendor/leaflet/LICENSE).
- Οι φωτογραφίες των [Declan Sun](https://unsplash.com/photos/a-long-library-aisle-with-bookshelves-and-study-desks-UG3SkpWhcKM) και [Jun Ren](https://unsplash.com/photos/cx13wNqcqZ0) στο Unsplash είναι ενδεικτικές. Δεν έχει επιβεβαιωθεί ότι απεικονίζουν το κτίριο στη Δομοκού 2.
