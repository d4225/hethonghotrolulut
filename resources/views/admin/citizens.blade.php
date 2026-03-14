<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Quản lý người dân</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

</head>

<body class="bg-gray-100">

    <!-- NAVBAR -->

    <div class="bg-gradient-to-r from-purple-600 to-sky-500 text-white p-4 flex justify-between">

        <h1 class="font-bold text-lg">
            👥 Quản lý người dân
        </h1>

        <a href="/admin/dashboard"
            class="bg-white text-purple-600 px-3 py-1 rounded">
            ⬅ Quay lại
        </a>

    </div>


    <div class="p-10">

        <table class="w-full bg-white shadow rounded">

            <thead class="bg-gray-200">

                <tr>

                    <th class="p-3">ID</th>
                    <th class="p-3">Tên</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">SĐT</th>
                    <th class="p-3">Vị trí</th>
                    <th class="p-3">Xóa</th>

                </tr>

            </thead>

            <tbody>

                @foreach($citizens as $citizen)

                <tr class="border-t text-center">

                    <td class="p-3">{{ $citizen->id }}</td>

                    <td class="p-3">{{ $citizen->name }}</td>

                    <td class="p-3">{{ $citizen->email }}</td>

                    <td class="p-3">{{ $citizen->phone }}</td>

                    <td class="p-3">

                        <button
                            data-lat="{{ $citizen->latitude }}"
                            data-lng="{{ $citizen->longitude }}"
                            data-name="{{ $citizen->name }}"
                            onclick="showLocation(this)"
                            class="bg-blue-500 text-white px-3 py-1 rounded">

                            Xem bản đồ

                        </button>

                    </td>

                    <td class="p-3">

                        <form method="POST" action="/admin/citizens/{{ $citizen->id }}">

                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 text-white px-3 py-1 rounded"
                                onclick="return confirm('Bạn chắc chắn muốn xóa?')">

                                Xóa

                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>


    <!-- MAP -->

    <div class="px-10 pb-10 hidden" id="mapContainer">

        <h2 class="text-2xl font-bold mb-4">
            🗺 Vị trí người dân
        </h2>

        <div id="map" class="h-[500px] w-full rounded shadow"></div>

    </div>



    <script>
        let map
        let marker

        function showLocation(lat, lng, name) {

            if (!lat || !lng) {

                alert("Người dân chưa cập nhật vị trí")

                return

            }

            document.getElementById("mapContainer").classList.remove("hidden")

            if (!map) {

                map = L.map('map').setView([lat, lng], 15)

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19
                }).addTo(map)

            }

            if (marker) {

                map.removeLayer(marker)

            }

            marker = L.marker([lat, lng]).addTo(map)

            marker.bindPopup("👤 " + name).openPopup()

            map.setView([lat, lng], 15)

        }
    </script>

</body>

</html>