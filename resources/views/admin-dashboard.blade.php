<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <nav class="bg-gray-800 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo / Title -->
            <h1 class="text-2xl font-semibold">Quiz System</h1>

            <!-- Menu -->
            <div class="space-x-6">
                <a href="#" class="hover:text-amber-400 transition">Categories</a>
                <a href="#" class="hover:text-amber-400 transition">Quizzes</a>
                <span class="text-gray-300">Welcome, {{ session('admin_name') }}</span>
                <a href="{{ route('admin-logout') }}"
                    class="bg-red-500 px-4 py-2 rounded-lg hover:bg-red-600 transition">
                    Logout
                </a>
            </div>
        </div>
    </nav>

</body>

</html>