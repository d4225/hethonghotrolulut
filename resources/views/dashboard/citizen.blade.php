<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">
<title>Flood Support</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<meta name="viewport" content="width=device-width, initial-scale=1">

</head>

<body class="bg-gray-100">

<!-- TOP BAR -->

<div class="fixed top-0 left-0 right-0 bg-blue-600 text-white p-4 flex justify-between items-center shadow z-50">

<div class="font-bold text-lg">
🌊 Flood Support
</div>

<div class="flex items-center gap-4">

<button onclick="toggleNotification()" class="text-xl">
🔔
</button>

<form action="/logout" method="POST">
@csrf
<a href="/login">🚪</a>
</form>

</div>

</div>


<!-- NOTIFICATION -->

<div id="notificationBox"
class="hidden fixed top-16 right-4 w-72 bg-white rounded-xl shadow-lg p-4 z-50">

<h3 class="font-semibold mb-2">
Thông báo
</h3>

<p id="notificationContent" class="text-gray-600 text-sm">
Không có thông báo
</p>

</div>


<!-- ALERT -->

<div id="dangerAlert"
class="hidden mt-16 bg-red-600 text-white text-center p-3 font-semibold">

⚠ Bạn đang ở trong khu vực nguy hiểm!

</div>


<!-- CONTENT -->

<div class="pt-20 pb-24 px-4 space-y-4">


<!-- MAP CARD -->

<div class="bg-white rounded-xl shadow p-4">

<h2 class="font-bold mb-2">
🗺 Bản đồ khu vực
</h2>

<div id="map" class="h-72 rounded"></div>

</div>


<!-- ACTION BUTTONS -->

<div class="grid grid-cols-2 gap-4">

<!-- CỨU HỘ -->

<a href="/rescue/create"
class="bg-red-500 text-white rounded-xl p-5 shadow flex flex-col items-center justify-center">

<div class="text-3xl mb-2">
🚨
</div>

<div class="font-semibold">
Cầu cứu
</div>

</a>


<!-- GPS -->

<button onclick="getLocation()"
class="bg-blue-500 text-white rounded-xl p-5 shadow flex flex-col items-center justify-center">

<div class="text-3xl mb-2">
📍
</div>

<div class="font-semibold">
Cập nhật vị trí
</div>

</button>


<!-- WEATHER -->

<div class="bg-green-500 text-white rounded-xl p-5 shadow flex flex-col items-center justify-center">

<div class="text-3xl mb-2">
🌧
</div>

<div class="font-semibold">
Thời tiết
</div>

</div>


<!-- FLOOD MAP -->

<div class="bg-purple-500 text-white rounded-xl p-5 shadow flex flex-col items-center justify-center">

<div class="text-3xl mb-2">
🌊
</div>

<div class="font-semibold">
Bản đồ lũ
</div>

</div>

</div>


</div>


<!-- FLOATING BUTTON -->

<button onclick="getLocation()"
class="fixed bottom-24 right-6 bg-blue-600 text-white w-14 h-14 rounded-full shadow-lg text-2xl">

📍

</button>


<!-- BOTTOM NAVIGATION -->

<div class="fixed bottom-0 left-0 right-0 bg-white border-t shadow flex justify-around p-3">

<button class="text-blue-600 font-semibold">
🏠
</button>

<button onclick="getLocation()">
📍
</button>

<a href="/rescue/create">
🚨
</a>

<button onclick="toggleNotification()">
🔔
</button>

</div>



</body>



<script>

let map = L.map('map').setView([21.0285,105.8542],13)

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
maxZoom:19
}).addTo(map)

let marker
let currentLat
let currentLng


function getLocation(){

if(!navigator.geolocation){
alert("Trình duyệt không hỗ trợ GPS")
return
}

navigator.geolocation.getCurrentPosition(function(position){

currentLat = position.coords.latitude
currentLng = position.coords.longitude

if(marker){
map.removeLayer(marker)
}

marker = L.marker([currentLat,currentLng]).addTo(map)

marker.bindPopup("📍 Vị trí của bạn").openPopup()

map.setView([currentLat,currentLng],15)

confirmLocation()

})

}


function confirmLocation(){

fetch('/user/save-location',{

method:'POST',

headers:{
'Content-Type':'application/json',
'X-CSRF-TOKEN':'{{ csrf_token() }}'
},

body:JSON.stringify({

latitude:currentLat,
longitude:currentLng

})

})
.then(res=>res.json())
.then(data=>{

checkDanger()

})

}



function showDanger(message){

document.getElementById("notificationContent").innerHTML = "⚠ "+message

document.getElementById("dangerAlert").classList.remove("hidden")

}



function checkDanger(){

fetch('/user/check-danger')

.then(res=>res.json())

.then(data=>{

if(data.danger){

showDanger(data.message)

}

})

}


setInterval(()=>{

checkDanger()

},30000)



function toggleNotification(){

let box=document.getElementById("notificationBox")

box.classList.toggle("hidden")

}

</script>


</html>