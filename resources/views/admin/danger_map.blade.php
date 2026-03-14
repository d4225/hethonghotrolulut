<!DOCTYPE html>
<html>

<head>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

</head>

<body class="p-10 bg-gray-100">

    <h1 class="text-2xl font-bold mb-4">
        ⚠ Khoanh vùng khu vực nguy hiểm
    </h1>

    <div id="map" class="h-[600px] w-full"></div>

    <script>
        let map = L.map('map').setView([16, 108], 6)

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map)


        let drawnItems = new L.FeatureGroup()

        map.addLayer(drawnItems)


        let drawControl = new L.Control.Draw({

            draw: {

                polygon: true,
                rectangle: false,
                circle: false,
                marker: false,
                polyline: false

            },

            edit: {

                featureGroup: drawnItems

            }

        })

        map.addControl(drawControl)



        map.on(L.Draw.Event.CREATED, function(e) {

            let layer = e.layer

            drawnItems.addLayer(layer)

            let coordinates = layer.getLatLngs()[0].map(p => [p.lat, p.lng])


            fetch('/admin/save-danger-zone', {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },

                    body: JSON.stringify({

                        name: 'Vùng nguy hiểm',
                        coordinates: coordinates

                    })

                })

                .then(res => res.json())
                .then(data => alert(data.message))

        })
    </script>

</body>

</html>