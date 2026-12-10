
// Membuat peta Kabupaten TTS
var map = L.map('map').setView([-9.86, 124.28], 9);

// Menampilkan OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap'
}).addTo(map);

// Data lokasi wisata
var wisata = [
    {
        nama: "Pantai Oetune",
        koordinat: [-10.05, 124.20]
    },
    {
        nama: "Pantai Kolbano",
        koordinat: [-10.05, 124.53]
    },
    {
        nama: "Air Terjun Oehala",
        koordinat: [-9.83, 124.29]
    },
    {
        nama: "Gunung Mutis",
        koordinat: [-9.57, 124.22]
    }
];

// Menampilkan marker wisata
wisata.forEach(function(item) {
    L.marker(item.koordinat)
        .addTo(map)
        .bindPopup("<b>" + item.nama + "</b>");
});
