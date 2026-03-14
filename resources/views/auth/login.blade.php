<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg, #0ea5e9, #22c55e);
        }
    </style>

</head>

<body class="h-screen flex items-center justify-center font-sans">

    <div class="bg-white w-[420px] rounded-2xl shadow-2xl p-8">

        <h2 class="text-3xl font-bold text-center text-sky-600 mb-2">
            Đăng nhập hệ thống
        </h2>

        <p class="text-center text-gray-500 mb-6">
            Hệ thống hỗ trợ phòng chống lũ lụt
        </p>

        @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4 text-sm">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-sm">
            {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="/login">

            @csrf

            <!-- Email -->
            <div class="mb-4">

                <label class="block text-gray-600 mb-1">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    required
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-400 outline-none"
                    placeholder="Nhập email của bạn">

            </div>


            <!-- Password -->

            <div class="mb-4">

                <label class="block text-gray-600 mb-1">
                    Mật khẩu
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-400 outline-none"
                    placeholder="Nhập mật khẩu">

            </div>


            <!-- Role -->

            <div class="mb-6">

                <label class="block text-gray-600 mb-1">
                    Chọn vai trò
                </label>

                <select
                    name="role"
                    required
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-400 outline-none">

                    <option value="">-- Chọn vai trò --</option>

                    <option value="citizen">
                        Người dân
                    </option>

                    <option value="rescuer">
                        Cứu hộ
                    </option>
                    <option value="admin">
                        ADMIN
                    </option>
                </select>

            </div>


            <!-- Login Button -->

            <button
                class="w-full bg-gradient-to-r from-sky-500 to-green-500 text-white py-2 rounded-lg font-semibold hover:scale-105 transition duration-300">

                Đăng nhập

            </button>


            <!-- Register -->

            <p class="text-center text-gray-500 mt-5">

                Chưa có tài khoản?

                <a href="/register"
                    class="text-green-600 font-semibold hover:underline">

                    Đăng ký

                </a>

            </p>

        </form>

    </div>

</body>

</html>