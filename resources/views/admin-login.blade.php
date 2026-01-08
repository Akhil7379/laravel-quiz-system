<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-sm">
        <h2 class="text-2xl text-center text-gray-800 mb-6">Admin Login</h2>
        @if(session('error'))
    <p class="text-red-500 text-center mb-3">{{ session('error') }}</p>
@endif


       

        <form action="{{ route('authenticate') }}" method="post" class="space-y-4">
            @csrf

            <div>
                <label class="text-gray-600 block mb-1">Admin Name</label>
                <input type="text" name="admin_name" placeholder="Enter Admin Name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400" >
                    @error('admin_name')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
            </div>

            <div>
                <label class="text-gray-600 block mb-1">Password</label>
                <input type="password" name="password" placeholder="Enter Admin Password"
                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('password')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
            </div>

            <button type="submit"
                class="w-full bg-blue-500 text-white py-2 rounded-xl hover:bg-blue-600 transition">
                Login
            </button>
        </form>
    </div>

</body>

</html>
