/**
 * Αρχικοποίηση χάρτη Δημοτικής Βιβλιοθήκης με Leaflet.js και marker.
 */
document.addEventListener("DOMContentLoaded", function () {
    const mapElement = document.getElementById("library-map");
    if (!mapElement || typeof L === "undefined") {
        return;
    }

    // Κολοκοτρώνη 110, Πλατεία Τερψιθέας, 185 35 Πειραιάς
    const lat = 37.9412844;
    const lng = 23.6441871;

    const map = L.map("library-map").setView([lat, lng], 16);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: "&copy; OpenStreetMap contributors",
        maxZoom: 19
    }).addTo(map);

    L.marker([lat, lng])
        .addTo(map)
        .bindPopup("<strong>Δημοτική Βιβλιοθήκη</strong><br>Κολοκοτρώνη 110, Πλ. Τερψιθέας, 185 35 Πειραιάς")
        .openPopup();
});