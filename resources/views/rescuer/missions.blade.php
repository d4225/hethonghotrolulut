<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <title>Quản lý nhiệm vụ</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 p-10">

    <h1 class="text-2xl font-bold mb-6">
        📋 Quản lý nhiệm vụ cứu hộ
    </h1>


    <!-- NHIỆM VỤ ĐÃ NHẬN -->

    <h2 class="text-xl font-semibold mb-3">
        🚑 Nhiệm vụ đã nhận
    </h2>

    <table class="w-full bg-white shadow rounded mb-10">

        <thead class="bg-gray-200">

            <tr>

                <th class="p-3">Người dân</th>
                <th class="p-3">Tình trạng</th>
                <th class="p-3">Thiên tai</th>
                <th class="p-3">Mức độ</th>
                <th class="p-3">Trạng thái</th>
                <th class="p-3">Bản đồ</th>

            </tr>

        </thead>

        <tbody>

            @foreach($accepted as $r)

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
                    {{ $r->severity }}
                </td>

                <td class="p-3">

                    <form method="POST" action="/rescuer/complete/{{$r->id}}">
                        @csrf

                        <button class="bg-green-500 text-white px-3 py-1 rounded">

                            ✅ Hoàn thành

                        </button>

                    </form>

                </td>

                <td class="p-3">

                    <a href="/rescuer/navigation/{{$r->id}}"
                        class="bg-blue-500 text-white px-3 py-1 rounded">

                        🗺 Xem bản đồ

                    </a>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>


    <!-- NHIỆM VỤ HOÀN THÀNH -->

    <h2 class="text-xl font-semibold mb-3">
        ✅ Nhiệm vụ đã hoàn thành
    </h2>

    <table class="w-full bg-white shadow rounded">

        <thead class="bg-gray-200">

            <tr>

                <th class="p-3">Người dân</th>
                <th class="p-3">Tình trạng</th>
                <th class="p-3">Thiên tai</th>
                <th class="p-3">Mức độ</th>

            </tr>

        </thead>

        <tbody>

            @foreach($completed as $r)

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
                    {{ $r->severity }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</body>

</html>