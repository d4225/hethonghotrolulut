<!DOCTYPE html>

<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <meta name="viewport" content="width=device-width, initial-scale=1">

</head>

<body class="bg-gray-100 flex">

    <!-- SIDEBAR -->

    <div class="w-64 bg-gray-900 text-white min-h-screen p-6">

        <h2 class="text-2xl font-bold mb-10">
            🌊 Flood Admin
        </h2>

        <nav class="space-y-3">

            <a href="/admin/dashboard"
                class="block p-3 rounded hover:bg-gray-700">
                📊 Dashboard </a>

            <a href="/admin/citizens"
                class="block p-3 rounded hover:bg-gray-700">
                👥 Quản lý người dân </a>

            <a href="/admin/rescue"
                class="block p-3 rounded hover:bg-gray-700">
                🚨 Yêu cầu cứu hộ </a>

            <a href="/admin/danger-map"
                class="block p-3 rounded hover:bg-gray-700">
                ⚠ Danger Zone </a>

        </nav>

    </div>

    <!-- MAIN CONTENT -->

    <div class="flex-1">

        <!-- TOPBAR -->

        <div class="bg-white shadow p-4 flex justify-between items-center">

            <h1 class="text-xl font-bold">
                Admin Dashboard
            </h1>

            <div class="flex items-center gap-4">

                <span>
                    Xin chào <b>{{ $user->name }}</b>
                </span>

                <form action="/logout" method="POST">
                    @csrf

                    <button class="bg-red-500 text-white px-3 py-1 rounded">
                        Đăng xuất
                    </button>

                </form>

            </div>

        </div>

        <!-- STATS -->

        <div class="p-6 grid grid-cols-4 gap-6">

            <div class="bg-white p-6 rounded-xl shadow">

                <p class="text-gray-500 text-sm">
                    Người dân
                </p>

                <p class="text-3xl font-bold text-blue-600">
                    {{ $citizens->count() }}
                </p>

            </div>

            <div class="bg-white p-6 rounded-xl shadow">

                <p class="text-gray-500 text-sm">
                    Yêu cầu cứu hộ
                </p>

                <p class="text-3xl font-bold text-red-600">
                    --
                </p>

            </div>

            <div class="bg-white p-6 rounded-xl shadow">

                <p class="text-gray-500 text-sm">
                    Khu vực nguy hiểm
                </p>

                <p class="text-3xl font-bold text-orange-500">
                    --
                </p>

            </div>

            <div class="bg-white p-6 rounded-xl shadow">

                <p class="text-gray-500 text-sm">
                    Trạng thái hệ thống
                </p>

                <p class="text-xl font-bold text-green-600">
                    Hoạt động
                </p>

            </div>

        </div>

        <!-- MAP -->

        <div class="px-6 pb-6">

            <h2 class="text-xl font-bold mb-4">
                🗺 Bản đồ yêu cầu cứu hộ
            </h2>

            <div id="map" class="h-[450px] rounded-xl shadow"></div>

        </div>

        <!-- TABLE -->

        <div class="px-6 pb-10">

            <h2 class="text-xl font-bold mb-4">
                👥 Danh sách người dân
            </h2>

            <div class="bg-white rounded-xl shadow overflow-hidden">

                <table class="w-full">

                    <thead class="bg-gray-200">

                        <tr>

                            <th class="p-3 text-left">ID</th>
                            <th class="p-3 text-left">Tên</th>
                            <th class="p-3 text-left">Email</th>
                            <th class="p-3 text-left">SĐT</th>
                            <th class="p-3 text-left">Hành động</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($citizens as $citizen)

                        <tr class="border-t hover:bg-gray-50">

                            <td class="p-3">{{ $citizen->id }}</td>

                            <td class="p-3">{{ $citizen->name }}</td>

                            <td class="p-3">{{ $citizen->email }}</td>

                            <td class="p-3">{{ $citizen->phone }}</td>

                            <td class="p-3">

                                <form action="/admin/delete-user/{{ $citizen->id }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">

                                        Xóa

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <script>
        let map = L.map('map').setView([16, 108], 6)

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map)



        fetch('/admin/rescue-map-data')

            .then(res => res.json())

            .then(data => {

                data.forEach(r => {

                    let lat = parseFloat(r.latitude)
                    let lng = parseFloat(r.longitude)

                    if (!lat || !lng) return

                    let color = "yellow"

                    if (r.severity === "nguy hiểm") color = "orange"
                    if (r.severity === "đặc biệt nghiêm trọng") color = "red"


                    L.circleMarker([lat, lng], {

                            radius: 10,
                            color: color,
                            fillColor: color,
                            fillOpacity: 0.8

                        })
                        .addTo(map)

                        .bindPopup(`
<b>👤 Người dân:</b> ${r.user?.name ?? 'Không rõ'} <br>
<b>🧍 Tình trạng:</b> ${r.personal_status} <br>
<b>🌊 Thiên tai:</b> ${r.disaster_status} <br>
<b>⚠ Mức độ:</b> ${r.severity}
`)

                })

            })
    </script>

</body>

</html>