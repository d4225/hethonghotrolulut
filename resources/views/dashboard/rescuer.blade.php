<!DOCTYPE html>

<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Bảng điều khiển cứu hộ</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <meta name="viewport" content="width=device-width, initial-scale=1">

</head>

<body class="bg-gray-100 flex">

    <!-- SIDEBAR -->

    <div class="w-64 bg-gray-900 text-white min-h-screen p-6">

        <h2 class="text-2xl font-bold mb-10">
            🚑 Rescue Panel
        </h2>

        <nav class="space-y-3">

            <a href="/rescuer/dashboard"
                class="block p-3 rounded hover:bg-gray-700">
                📊 Dashboard </a>

            <a href="/rescuer/rescue-list"
                class="block p-3 rounded hover:bg-gray-700">
                🚨 Danh sách cứu hộ </a>

            <a href="/rescuer/missions"
                class="block p-3 rounded hover:bg-gray-700">
                📋 Nhiệm vụ của tôi </a>

        </nav>

    </div>

    <!-- MAIN -->

    <div class="flex-1">

        <!-- TOPBAR -->

        <div class="bg-white shadow p-4 flex justify-between items-center">

            <h1 class="text-xl font-bold">
                Bảng điều khiển cứu hộ
            </h1>

            <form action="/logout" method="POST">
                @csrf

                <button class="bg-red-500 text-white px-3 py-1 rounded">
                    Đăng xuất
                </button>

            </form>

        </div>

        <!-- STATS -->

        <div class="p-6 grid grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-xl shadow text-center">

                <p class="text-gray-500">
                    Tổng nhiệm vụ
                </p>

                <p class="text-3xl font-bold text-blue-600">
                    {{ $total }}
                </p>

            </div>

            <div class="bg-white p-6 rounded-xl shadow text-center">

                <p class="text-gray-500">
                    Đang xử lý
                </p>

                <p class="text-3xl font-bold text-orange-500">
                    {{ $accepted }}
                </p>

            </div>

            <div class="bg-white p-6 rounded-xl shadow text-center">

                <p class="text-gray-500">
                    Hoàn thành
                </p>

                <p class="text-3xl font-bold text-green-600">
                    {{ $completed }}
                </p>

            </div>

        </div>

        <!-- ACTION CARDS -->

        <div class="px-6 grid grid-cols-3 gap-6">

            <!-- rescue list -->

            <a href="/rescuer/rescue-list"
                class="bg-white p-6 rounded-xl shadow hover:shadow-lg block">

                <h3 class="text-xl font-semibold text-red-600 mb-2">
                    🚨 Yêu cầu cứu hộ
                </h3>

                <p class="text-gray-500">
                    Xem danh sách người dân cần hỗ trợ
                </p>

            </a>

            <!-- rescue map -->

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg">

                <h3 class="text-xl font-semibold text-blue-600 mb-2">
                    🗺 Bản đồ cứu hộ
                </h3>

                <p class="text-gray-500 mb-4">
                    Xem các tín hiệu cứu hộ trên bản đồ
                </p>

                <button onclick="loadMap()"
                    class="bg-blue-500 text-white px-4 py-2 rounded">

                    Xem bản đồ

                </button>

            </div>

            <!-- missions -->

            <a href="/rescuer/missions"
                class="bg-white p-6 rounded-xl shadow hover:shadow-lg block">

                <h3 class="text-xl font-semibold text-green-600 mb-2">
                    📋 Nhiệm vụ của tôi
                </h3>

                <p class="text-gray-500">
                    Quản lý các nhiệm vụ đã nhận
                </p>

            </a>

        </div>

        <!-- RESCUE MAP -->

        <div id="mapContainer" class="hidden px-6 mt-10">

            <h2 class="text-xl font-bold mb-4">
                🗺 Bản đồ khu vực cứu hộ
            </h2>

            <div id="map" class="h-[500px] rounded-xl shadow"></div>

        </div>

        <!-- MY MISSIONS MAP -->

        <div class="px-6 mt-10 mb-10">

            <h2 class="text-xl font-bold mb-4">
                🚑 Bản đồ nhiệm vụ của tôi
            </h2>

            <div id="myMap" class="h-[500px] rounded-xl shadow"></div>

        </div>

    </div>

    <script>
        let mapLoaded = false

        function loadMap() {

            document.getElementById("mapContainer").classList.remove("hidden")

            if (mapLoaded) return

            mapLoaded = true

            let map = L.map('map').setView([16, 108], 6)

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19
            }).addTo(map)


            fetch('/rescuer/rescue-map-data')

                .then(res => res.json())

                .then(data => {

                    data.forEach(r => {

                        let lat = parseFloat(r.latitude)
                        let lng = parseFloat(r.longitude)

                        if (!lat || !lng) return

                        let color = "yellow"

                        if (r.severity === "nguy hiểm") color = "orange"
                        if (r.severity === "đặc biệt nghiêm trọng") color = "red"


                        let marker = L.circleMarker([lat, lng], {

                            radius: 10,
                            color: color,
                            fillColor: color,
                            fillOpacity: 0.8

                        }).addTo(map)


                        let popup = `

<b>👤 Người dân:</b> ${r.user?.name ?? 'Không rõ'} <br>
<b>🧍 Tình trạng:</b> ${r.personal_status} <br>
<b>🌊 Thiên tai:</b> ${r.disaster_status} <br>
<b>⚠ Mức độ:</b> ${r.severity} <br><br>

<form method="POST" action="/rescuer/accept/${r.id}">
<input type="hidden" name="_token" value="{{ csrf_token() }}">

<button class="bg-green-500 text-white px-3 py-1 rounded w-full">
🚑 Nhận nhiệm vụ
</button>

</form>

`

                        marker.bindPopup(popup)

                    })

                })

        }



        /* MY MISSIONS MAP */

        let myMap = L.map('myMap').setView([16, 108], 6)

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(myMap)


        fetch('/rescuer/my-map-data')

            .then(res => res.json())

            .then(data => {

                data.forEach(r => {

                    let lat = parseFloat(r.latitude)
                    let lng = parseFloat(r.longitude)

                    if (!lat || !lng) return

                    let color = "blue"

                    if (r.mission_status === "completed") {
                        color = "green"
                    }

                    L.circleMarker([lat, lng], {

                            radius: 10,
                            color: color,
                            fillColor: color,
                            fillOpacity: 0.8

                        })
                        .addTo(myMap)

                        .bindPopup(`

<b>${r.user?.name ?? 'Không rõ'}</b><br>
Tình trạng: ${r.personal_status}<br>
Thiên tai: ${r.disaster_status}<br>
Trạng thái: ${r.mission_status}

`)

                })

            })
    </script>

</body>

</html>