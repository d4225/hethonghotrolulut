<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Gửi tín hiệu cứu hộ</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

</head>

<body class="bg-gray-100">

    <div class="max-w-3xl mx-auto mt-10 bg-white p-6 rounded shadow">

        <h2 class="text-2xl font-bold mb-6 text-red-600">

            🚨 Gửi tín hiệu cứu hộ

        </h2>

        @if(session('success'))

        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">

            {{ session('success') }}

        </div>

        @endif

        <form method="POST" action="/rescue/store">

            @csrf

            <!-- Map -->

            <label class="font-semibold">Chọn vị trí trên bản đồ</label>

            <div id="map" class="h-80 my-4 rounded"></div>

            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">

            <!-- Personal status -->

            <div class="mb-4">

                <label class="font-semibold">

                    Tình trạng cá nhân

                </label>

                <textarea name="personal_status"
                    class="w-full border p-2 rounded"
                    placeholder="Ví dụ: 2 người lớn, 1 trẻ em, bị mắc kẹt trên tầng 2"></textarea>

            </div>

            <!-- Disaster status -->

            <div class="mb-4">

                <label class="font-semibold">

                    Tình trạng thiên tai

                </label>

                <textarea name="disaster_status"
                    class="w-full border p-2 rounded"
                    placeholder="Ví dụ: nước ngập 1.5m, dòng nước chảy mạnh"></textarea>

            </div>

            <button class="bg-red-500 text-white px-6 py-2 rounded">

                Gửi tín hiệu cứu hộ

            </button>

        </form>

    </div>


    <script>
        var map = L.map('map').setView([21.0285, 105.8542], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

            maxZoom: 19

        }).addTo(map);

        var marker;

        map.on('click', function(e) {

            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            if (marker) {
                map.removeLayer(marker);
            }

            marker = L.marker([lat, lng]).addTo(map);

        });
    </script>

</body>

</html>