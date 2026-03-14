<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Duyệt tín hiệu cứu hộ</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

</head>

<body class="bg-gray-100 p-10">

    <h1 class="text-2xl font-bold mb-6">
        🚨 Yêu cầu cứu hộ chờ duyệt
    </h1>


    <table class="w-full bg-white shadow rounded-lg overflow-hidden">

        <thead class="bg-gray-200">

            <tr>
                <th class="p-3">Người gửi</th>
                <th class="p-3">Tình trạng cá nhân</th>
                <th class="p-3">Thiên tai</th>
                <th class="p-3">Bản đồ</th>
                <th class="p-3">Đánh giá</th>
                <th class="p-3">Duyệt</th>
            </tr>

        </thead>

        <tbody>

            @foreach($requests as $r)

            <tr class="border-t text-center hover:bg-gray-50">

                <td class="p-3 font-semibold">
                    {{ $r->user->name ?? 'Không xác định' }}
                </td>

                <td class="p-3">
                    {{ $r->personal_status }}
                </td>

                <td class="p-3">
                    {{ $r->disaster_status }}
                </td>

                <td class="p-3">

                    <button
                        class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded"
                        data-id="{{ $r->id }}"
                        data-lat="{{ $r->latitude }}"
                        data-lng="{{ $r->longitude }}"
                        onclick="toggleMap(this)">

                        Xem bản đồ

                    </button>

                </td>


                <td class="p-3">

                    <form method="POST" action="/admin/rescue/{{$r->id}}/approve">

                        @csrf

                        <select name="severity" class="border p-1 rounded">

                            <option value="nghiêm trọng">
                                Nghiêm trọng
                            </option>

                            <option value="nguy hiểm">
                                Nguy hiểm
                            </option>

                            <option value="đặc biệt nghiêm trọng">
                                Đặc biệt nghiêm trọng
                            </option>

                        </select>

                </td>


                <td class="p-3">

                    <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">

                        Duyệt

                    </button>

                    </form>

                </td>

            </tr>


            <tr id="mapRow{{ $r->id }}" style="display:none">

                <td colspan="6">

                    <div id="map{{ $r->id }}" class="h-80 w-full my-4 rounded"></div>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>



    <script>
        let maps = {}

        function toggleMap(button) {

            let id = button.dataset.id
            let lat = parseFloat(button.dataset.lat)
            let lng = parseFloat(button.dataset.lng)

            let row = document.getElementById("mapRow" + id)

            if (row.style.display === "none") {

                row.style.display = "table-row"

                setTimeout(function() {

                    if (!maps[id]) {

                        let map = L.map('map' + id).setView([lat, lng], 15)

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19
                        }).addTo(map)

                        L.marker([lat, lng])
                            .addTo(map)
                            .bindPopup("📍 Vị trí cầu cứu")
                            .openPopup()

                        maps[id] = map

                    }

                }, 200)

            } else {

                row.style.display = "none"

            }

        }
    </script>


</body>

</html>