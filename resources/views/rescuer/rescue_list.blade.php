<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Danh sách yêu cầu cứu hộ</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

</head>

<body class="bg-gray-100 p-10">

    <h1 class="text-2xl font-bold mb-6">
        🚨 Danh sách yêu cầu cứu hộ
    </h1>

    <table class="w-full bg-white shadow rounded">

        <thead class="bg-gray-200">

            <tr>

                <th class="p-3">Người dân</th>
                <th class="p-3">Tình trạng cá nhân</th>
                <th class="p-3">Thiên tai</th>
                <th class="p-3">Mức độ</th>
                <th class="p-3">Bản đồ</th>
                <th class="p-3">Nhiệm vụ</th>

            </tr>

        </thead>

        <tbody>

            @foreach($requests as $r)

            <tr class="border-t text-center">

                <td class="p-3">
                    {{ $r->user->name ?? 'Không rõ' }}
                </td>

                <td class="p-3">
                    {{ $r->personal_status }}
                </td>

                <td class="p-3">
                    {{ $r->disaster_status }}
                </td>

                <td class="p-3">

                    <span class="px-3 py-1 rounded text-white
@if($r->severity=='nghiêm trọng') bg-yellow-500
@elseif($r->severity=='nguy hiểm') bg-orange-500
@else bg-red-600
@endif
">

                        {{ $r->severity }}

                    </span>

                </td>

                <td class="p-3">

                    <button
                        data-id="{{ $r->id }}"
                        data-lat="{{ $r->latitude }}"
                        data-lng="{{ $r->longitude }}"
                        onclick="showMap(this)"
                        class="bg-blue-500 text-white px-3 py-1 rounded">
                        Xem bản đồ
                    </button>

                </td>

                <td class="p-3">

                    <form method="POST" action="/rescuer/accept/{{$r->id}}">
                        @csrf

                        <button class="bg-green-500 text-white px-3 py-1 rounded">

                            🚑 Nhận nhiệm vụ

                        </button>

                    </form>

                </td>

            </tr>

            <tr id="mapRow{{ $r->id }}" style="display:none">

                <td colspan="6">

                    <div id="map{{ $r->id }}" class="h-80 w-full my-3 rounded"></div>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>


    <script>
        function showMap(btn) {

            let id = btn.dataset.id
            let lat = parseFloat(btn.dataset.lat)
            let lng = parseFloat(btn.dataset.lng)

            let row = document.getElementById("mapRow" + id)

            if (row.style.display === "none") {

                row.style.display = "table-row"

                setTimeout(function() {

                    let map = L.map('map' + id).setView([lat, lng], 15)

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19
                    }).addTo(map)

                    L.marker([lat, lng])
                        .addTo(map)
                        .bindPopup("📍 Vị trí người cần cứu")
                        .openPopup()

                }, 200)

            } else {

                row.style.display = "none"

            }

        }
    </script>

</body>

</html>