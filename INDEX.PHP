
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIS Wisata TTS</title>

    <link rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        header {
            background: #176b45;
            color: white;
            padding: 20px;
            text-align: center;
        }

        #map {
            height: 75vh;
            width: 95%;
            margin: 20px auto;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<header>
    <h2>GIS TEMPAT WISATA TTS</h2>
    <p>Sistem Informasi Geografis Kabupaten Timor Tengah Selatan</p>
</header>

<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Posisi awal peta Kabupaten TTS
    var map = L.map('map').setView([-9.86, 124.28], 9);

    // Menggunakan OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);
</script>

</body>
</html>
