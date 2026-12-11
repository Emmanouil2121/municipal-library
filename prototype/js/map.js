
// Συντεταγμένες ενδεικτικής τοποθεσίας.
const latitude = 37.9755;
const longitude = 23.7348;

// Αρχικοποίηση του χάρτη.
const map = L.map('map').setView(
    [latitude, longitude], 16
);

// Φόρτωση χάρτη από το OpenStreetMap.
L.tileLayer(
    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }
).addTo(map);

// Προσθήκη marker στον χάρτη.
L.marker([latitude, longitude])
    .addTo(map)
    .bindPopup('Δημοτική Βιβλιοθήκη')
    .openPopup();
