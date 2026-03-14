<!DOCTYPE html>

<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Chỉ đường cứu hộ</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

</head>

<body class="bg-gray-100">

    <div class="p-6">

        <h1 class="text-2xl font-bold mb-4">
            🚑 Chỉ đường đến vị trí cứu hộ
        </h1>

        <div class="flex gap-4 mb-4">

            <button onclick="openGoogleMaps()"
                class="bg-green-500 text-white px-4 py-2 rounded">
                📱 Mở Google Maps </button>

            <span id="distance"
                class="bg-white px-4 py-2 rounded shadow">
                📏 Khoảng cách: -- </span>

            <span id="time"
                class="bg-white px-4 py-2 rounded shadow">
                ⏱ Thời gian: -- </span>

        </div>

        <div id="map"
            class="h-[600px] rounded shadow">
        </div>

    </div>

    <script>
        let rescueLat = Number("{{ $mission->latitude }}");
let rescueLng = Number("{{ $mission->longitude }}");
        let map = L.map('map').setView([rescueLat, rescueLng], 13)

        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19
            }
        ).addTo(map)



        /* MARKER NGƯỜI DÂN */

        let victimMarker =
            L.marker([rescueLat, rescueLng])
            .addTo(map)
            .bindPopup("👤 Người cần cứu hộ")
            .openPopup()



        /* LẤY GPS RESCUER */

        if (navigator.geolocation) {

            navigator.geolocation.getCurrentPosition(function(position) {

                let myLat = position.coords.latitude
                let myLng = position.coords.longitude



                /* MARKER RESCUER */

                let rescuerMarker = L.marker(
                    [myLat, myLng], {
                        icon: L.icon({
                            iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
                            iconSize: [35, 35]
                        })
                    }
                ).addTo(map)

                rescuerMarker.bindPopup("🚑 Vị trí của bạn")



                /* VẼ ĐƯỜNG ĐI */

                let route = L.Routing.control({

                    waypoints: [
                        L.latLng(myLat, myLng),
                        L.latLng(rescueLat, rescueLng)
                    ],

                    routeWhileDragging: false,
                    addWaypoints: false,
                    draggableWaypoints: false,
                    show: false

                }).addTo(map)



                /* TÍNH KHOẢNG CÁCH */

                route.on('routesfound', function(e) {

                    let routes = e.routes
                    let summary = routes[0].summary

                    let distanceKm =
                        (summary.totalDistance / 1000).toFixed(2)

                    let timeMin =
                        Math.round(summary.totalTime / 60)

                    document.getElementById("distance").innerHTML =
                        "📏 Khoảng cách: " + distanceKm + " km"

                    document.getElementById("time").innerHTML =
                        "⏱ Thời gian: " + timeMin + " phút"

                })

            })

        }



        /* GOOGLE MAPS */

        function openGoogleMaps() {

            let url =
                "https://www.google.com/maps/dir/?api=1&destination=" +
                rescueLat + "," + rescueLng

            window.open(url, "_blank")

        }
    </script>

</body>

</html>