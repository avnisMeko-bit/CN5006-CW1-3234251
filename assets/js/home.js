'use strict';

/**
 * Δείχνει τη θέση της βιβλιοθήκης στον χάρτη.
 */
function initialiseLibraryMap() {
    const mapContainer = document.getElementById('library-map');
    const mapStatus = document.getElementById('map-status');
    if (!window.L || !mapContainer || !mapStatus) {
        return;
    }

    const coordinates = [
        Number(mapContainer.dataset.latitude),
        Number(mapContainer.dataset.longitude)
    ];

    const map = window.L.map(mapContainer, { scrollWheelZoom: false })
        .setView(coordinates, 17);

    const popupAddress = document.createElement('span');
    popupAddress.textContent = mapContainer.dataset.address;
    window.L.marker(coordinates, {
        title: 'Κεντρική Δημοτική Βιβλιοθήκη Αθηνών',
        alt: 'Θέση της Κεντρικής Δημοτικής Βιβλιοθήκης Αθηνών'
    }).addTo(map).bindPopup(popupAddress);

    const tiles = window.L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    });

    // Κρατάμε το σφάλμα ώστε το συμβάν load να μην κρύψει την προειδοποίηση.
    let tileFailed = false;

    /**
     * Δείχνει ότι ο χάρτης φορτώνει.
     */
    function showLoading() {
        tileFailed = false;
        mapStatus.hidden = false;
        mapStatus.textContent = 'Ο χάρτης φορτώνει…';
    }

    /**
     * Παραπέμπει στο OpenStreetMap αν αποτύχει η φόρτωση.
     */
    function showMapError() {
        tileFailed = true;
        mapStatus.hidden = false;
        mapStatus.textContent = 'Ο χάρτης δεν φόρτωσε. Δες τη θέση της βιβλιοθήκης στο OpenStreetMap.';
    }

    /**
     * Κρύβει την ένδειξη μόνο αν η φόρτωση πέτυχε.
     */
    function finishLoading() {
        mapStatus.hidden = !tileFailed;
    }

    tiles.on('loading', showLoading);
    tiles.on('tileerror', showMapError);
    tiles.on('load', finishLoading);
    tiles.addTo(map);
}

document.addEventListener('DOMContentLoaded', initialiseLibraryMap);
