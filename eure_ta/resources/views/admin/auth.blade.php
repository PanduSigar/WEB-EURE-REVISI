<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EURE Admin Login</title>
    <link rel="stylesheet" href="{{ asset('css/eure-admin-owner-palette.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="eure-admin-theme flex min-h-screen items-center justify-center bg-gray-50">
    <div class="w-full max-w-md rounded-3xl border border-gray-200 bg-white p-8 shadow-sm">
        <div class="mb-6 text-center">
            <div class="text-4xl font-black tracking-[0.3rem]">EURE</div>
            <div class="mt-3 text-sm uppercase tracking-[0.2rem] text-gray-500">Admin Login</div>
        </div>
        <form method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium">Email</label>
                <input type="email" name="email" class="input-field" required>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Password</label>
                <input type="password" name="password" class="input-field" required>
            </div>
            <button type="submit" class="btn-primary w-full">Masuk</button>
        </form>
    </div>
</body>
</html>
