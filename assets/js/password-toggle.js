'use strict';

for (const toggle of document.querySelectorAll('.password-toggle[hidden]')) {
    // Το aria-controls κάθε κουμπιού περιέχει το id του πεδίου που ελέγχει.
    const input = document.getElementById(toggle.getAttribute('aria-controls'));
    if (!input) {
        continue;
    }

    const showLabel = toggle.getAttribute('aria-label');

    /**
     * Δείχνει ή κρύβει τον κωδικό και ενημερώνει την ετικέτα του κουμπιού.
     */
    function togglePassword() {
        const reveal = input.type === 'password';
        // Η εναλλαγή μεταξύ password και text διατηρεί την ίδια τιμή στο πεδίο.
        input.type = reveal ? 'text' : 'password';
        toggle.setAttribute('aria-label', reveal ? toggle.dataset.hideLabel : showLabel);
    }

    // Το κουμπί γίνεται ορατό μόλις συνδέσουμε το click με την togglePassword.
    toggle.addEventListener('click', togglePassword);
    toggle.hidden = false;
}
