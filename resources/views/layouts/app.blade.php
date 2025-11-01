<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoneyTrackr</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center p-4">
    <div class="w-full max-w-3xl bg-white shadow rounded p-6">
        <h1 class="text-2xl font-bold mb-4 text-center">💰 MoneyTracker</h1>   
    <div class="flex justify-center mb-4 space-x-4">
        <a href="{{ route('transactions.index') }}" class="text-blue-600">Daftar Transaksi</a>
        <a href="{{ route('transactions.dashboard') }}" class="text-blue-600">Dashboard</a>
    </div>
        @if (session('success'))
            <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </div>
</body>
</html>
