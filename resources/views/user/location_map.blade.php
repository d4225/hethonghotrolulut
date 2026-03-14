<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Xác nhận vị trí</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

</head>

<body class="bg-gray-100 p-10">

    <h1 class="text-2xl font-bold mb-4">
        📍 Xác nhận vị trí hiện tại
    </h1>

    <div id="map" class="h-[500px] w-full rounded shadow"></div>

    <button onclick="confirmLocation()"
        class="mt-4 bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">

        ✅ Xác nhận vị trí

    </button>

    <script>
        let map
        let marker
        let currentLat
        let currentLng

        /* Lấy vị trí GPS */

        if (navigator.geolocation) {

            navigator.geolocation.getCurrentPosition(function(position) {

                currentLat = position.coords.latitude
                currentLng = position.coords.longitude

                /* Tạo bản đồ */

                map = L.map('map').setView([currentLat, currentLng], 15)

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19
                }).addTo(map)

                /* Đặt marker vị trí */

                marker = L.marker([currentLat, currentLng]).addTo(map)

                marker.bindPopup("📍 Vị trí hiện tại của bạn").openPopup()

            }, function() {

                alert("Không thể lấy vị trí GPS")

            })

        } else {

            alert("Trình duyệt không hỗ trợ GPS")

        }


        /* Xác nhận vị trí */

        function confirmLocation() {

            fetch('/user/save-location', {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },

                    body: JSON.stringify({
                        latitude: currentLat,
                        longitude: currentLng
                    })

                })
                .then(res => res.json())
                .then(data => {

                    if (data.success) {
                        alert(data.message)
                        window.location.href = "/dashboard"
                    }

                })
                .catch(error => {
                    alert("❌ Lỗi khi lưu vị trí")
                    console.log(error)
                })

        }
    </script>

</body>

</html>