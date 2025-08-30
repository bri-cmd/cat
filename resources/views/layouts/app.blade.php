<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Madoxx.qwe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="flex justify-between items-center bg-gradient-to-r from-blue-900 to-blue-500 p-4 text-white">
        <h1 class="font-bold text-xl">Madoxx.qwe</h1>
        <div>
            <a href="#" class="px-2">Your Builds</a>
            <a href="#" class="px-2">Cart</a>
            <a href="#" class="px-2">Products</a>
        </div>
        <div>
            <a href="#" class="px-4">Sign In</a>
            <button class="bg-blue-600 px-4 py-2 rounded">Try the 3D PC Builder</button>
        </div>
    </nav>

    <div class="p-4">
        @yield('content')
    </div>
</body>
</html>
