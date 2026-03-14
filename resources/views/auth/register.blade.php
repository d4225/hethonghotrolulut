<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg, #38bdf8, #22c55e);
        }
    </style>

</head>

<body class="h-screen flex items-center justify-center font-sans">

    <div class="bg-white shadow-2xl rounded-2xl w-[450px] p-8">

        <h2 class="text-3xl font-bold text-center text-green-600 mb-2">
            Tạo tài khoản
        </h2>

        <p class="text-center text-gray-500 mb-6">
            Hệ thống hỗ trợ phòng chống lũ lụt
        </p>

        <form method="POST" action="/register">

            @csrf

            <!-- Họ tên -->
            <div class="mb-4">
                <label class="block text-gray-600 mb-1">
                    Họ và tên
                </label>

                <input type="text" name="name" required
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-400 outline-none"
                    placeholder="Nhập họ và tên">
            </div>


            <!-- Email -->

            <div class="mb-4">

                <label class="block text-gray-600 mb-1">
                    Email
                </label>

                <input type="email" name="email" required
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-400 outline-none"
                    placeholder="Nhập email">

            </div>


            <!-- Số điện thoại -->

            <div class="mb-4">

                <label class="block text-gray-600 mb-1">
                    Số điện thoại
                </label>

                <input type="text" name="phone"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-400 outline-none"
                    placeholder="Nhập số điện thoại">

            </div>


            <!-- Vai trò -->

            <div class="mb-4">

                <label class="block text-gray-600 mb-1">
                    Chọn vai trò
                </label>

                <select name="role" required
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-400 outline-none">

                    <option value="">-- Chọn vai trò --</option>

                    <option value="citizen">
                        Người dân
                    </option>

                    <option value="rescuer">
                        Cứu hộ
                    </option>

                </select>

            </div>


            <!-- Mật khẩu -->

            <div class="mb-4">

                <label class="block text-gray-600 mb-1">
                    Mật khẩu
                </label>

                <input type="password" name="password" required
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-400 outline-none"
                    placeholder="Nhập mật khẩu">

            </div>


            <!-- Xác nhận mật khẩu -->

            <div class="mb-6">

                <label class="block text-gray-600 mb-1">
                    Xác nhận mật khẩu
                </label>

                <input type="password" name="password_confirmation" required
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-400 outline-none"
                    placeholder="Nhập lại mật khẩu">

            </div>


            <!-- Nút đăng ký -->

            <button
                class="w-full bg-gradient-to-r from-green-500 to-sky-500 text-white py-2 rounded-lg font-semibold hover:scale-105 transition duration-300">

                Đăng ký

            </button>


            <!-- Link login -->

            <p class="text-center text-gray-500 mt-5">

                Đã có tài khoản?

                <a href="/login" class="text-sky-600 font-semibold hover:underline">

                    Đăng nhập

                </a>

            </p>

        </form>

    </div>

</body>

</html>