'use strict';

const accountForm = document.querySelector('#login-form, #registration-form');

if (accountForm) {
    const isRegistration = accountForm.id === 'registration-form';
    const fields = accountForm.elements;

    /**
     * Ενημερώνει το μήνυμα και το aria-invalid του πεδίου.
     *
     * @param {string} name Το όνομα του πεδίου ή της ομάδας επιλογών.
     * @param {string} message Το μήνυμα σφάλματος. Το κενό κείμενο το κρύβει.
     */
    function showError(name, message) {
        const error = document.getElementById(name + '-error');
        error.textContent = message;
        error.hidden = message === '';

        for (const input of accountForm.querySelectorAll('input[name="' + name + '"]')) {
            input.setAttribute('aria-invalid', message === '' ? 'false' : 'true');
        }
    }

    /**
     * Ελέγχει το email και το ελάχιστο μήκος κωδικού για την τρέχουσα φόρμα.
     */
    function validateCredentials() {
        const email = fields.email;
        email.value = email.value.trim();
        // Ελέγχουμε χωριστά τις τελείες πριν από το @ και την κατάληξη του email.
        const [local, domain] = email.value.split('@');
        const validEmail = email.validity.valid && email.value.length <= 254
            && local.length <= 64 && !local.startsWith('.') && !local.endsWith('.')
            && !local.includes('..') && /\.[a-z][a-z0-9-]*$/i.test(domain);
        showError('email', validEmail ? '' : 'Γράψε ένα έγκυρο email, έως 254 χαρακτήρες, π.χ. maria@example.com.');

        const password = fields.password.value;
        const minimum = isRegistration ? 8 : 1;
        const message = isRegistration
            ? 'Διάλεξε κωδικό με τουλάχιστον 8 χαρακτήρες.'
            : 'Γράψε τον κωδικό πρόσβασής σου.';
        showError('password', [...password].length >= minimum ? '' : message);
    }

    /**
     * Ελέγχει το όνομα χρήστη, τον ρόλο και τη μορφή του κωδικού εγγραφής.
     */
    function validateRegistration() {
        fields.username.value = fields.username.value.trim();
        const validName = /^[\p{L}\p{M}\p{N}._-]{3,30}$/u.test(fields.username.value);
        const validRole = ['member', 'librarian'].includes(fields.role.value);
        const validCode = /^[A-Za-z0-9]{8}$/.test(fields.registration_code.value.trim());

        showError('username', validName ? '' : 'Το όνομα χρήστη πρέπει να έχει 3–30 χαρακτήρες: γράμματα, αριθμούς, τελεία, _ ή -.');
        showError('role', validRole ? '' : 'Διάλεξε «Μέλος» ή «Βιβλιοθηκονόμος».');
        showError('registration_code', validCode ? '' : 'Γράψε τον κωδικό 8 χαρακτήρων που σου έδωσε η βιβλιοθήκη.');
    }

    /**
     * Ζητά από την PHP να ελέγξει τον κωδικό για τον ρόλο που επιλέχθηκε.
     *
     * @returns {Promise<boolean>} Η τιμή είναι false μόνο όταν η PHP απορρίψει τον συνδυασμό ρόλου και κωδικού.
     */
    async function checkRegistrationCode() {
        const data = new URLSearchParams({
            check_code: '1',
            csrf_token: fields.csrf_token.value,
            role: fields.role.value,
            registration_code: fields.registration_code.value.trim()
        });
        const response = await fetch(accountForm.action, { method: 'POST', body: data });
        // Το response.ok δείχνει αν πέτυχε το αίτημα. Το JSON δείχνει αν ταιριάζει ο κωδικός.
        if (response.ok && await response.json() === false) {
            showError('registration_code', 'Ο κωδικός εγγραφής δεν ταιριάζει με τον ρόλο που διάλεξες.');
            fields.registration_code.focus();
            return false;
        }
        return true;
    }

    /**
     * Ελέγχει τη φόρμα και εστιάζει στο πρώτο πεδίο με λάθος.
     *
     * @param {SubmitEvent} event Το συμβάν υποβολής που διακόπτουμε μέχρι να ολοκληρωθούν οι έλεγχοι.
     * @returns {Promise<void>} Ολοκληρώνεται όταν η φόρμα υποβληθεί ή εντοπιστεί σφάλμα.
     */
    async function validateForm(event) {
        event.preventDefault();
        validateCredentials();
        if (isRegistration) {
            validateRegistration();
        }

        const firstError = accountForm.querySelector('[aria-invalid="true"]');
        if (firstError) {
            firstError.focus();
            return;
        }

        if (isRegistration) {
            const button = accountForm.querySelector('[type="submit"]');
            button.disabled = true;
            try {
                if (!await checkRegistrationCode()) {
                    return;
                }
            } catch {
                // Η PHP ελέγχει όλα τα πεδία και στην τελική υποβολή.
            } finally {
                button.disabled = false;
            }
        }
        // Η submit() στέλνει τη φόρμα χωρίς να καλέσει ξανά τη validateForm.
        accountForm.submit();
    }

    /**
     * Κρύβει το σφάλμα μόλις αλλάξει η τιμή του πεδίου.
     *
     * @param {Event} event Το συμβάν input που προσδιορίζει ποιο πεδίο άλλαξε.
     */
    function clearError(event) {
        if (event.target.getAttribute('aria-invalid') === 'true') {
            showError(event.target.name, '');
        }
    }

    accountForm.addEventListener('input', clearError);
    accountForm.addEventListener('submit', validateForm);
    // Αν δεν φορτώσει η JavaScript, παραμένει ενεργός ο έλεγχος της φόρμας από τον browser.
    accountForm.noValidate = true;
    const initialError = document.querySelector('.account-alert')
        ?? accountForm.querySelector('[aria-invalid="true"]');
    initialError?.focus();
}
