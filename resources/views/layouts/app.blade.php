<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Custom E-Money</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen flex flex-col justify-between">
    <nav class="bg-blue-600 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('cards.index') }}" class="text-xl font-bold tracking-wide">🪪 Custom E-Money Print</a>
            <a href="{{ route('cards.index') }}" class="hover:underline text-sm font-medium">Katalog Kartu</a>
        </div>
    </nav>

    <main class="container mx-auto my-8 px-4 flex-grow">
        @yield('content')
    </main>

    <footer class="bg-white border-t mt-12 py-4 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} Sistem Cetak E-Money Custom. All rights reserved.
    </footer>
</body>
</html>