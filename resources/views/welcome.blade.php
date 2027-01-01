<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArahKuliah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ak-bg text-zinc-900 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <main class="w-full max-w-sm bg-white border border-ak-border rounded-xl p-6 sm:p-8 flex flex-col items-center space-y-6">
        <img src="{{ asset('Logo_full.png') }}" alt="ArahKuliah" class="h-12 sm:h-14 w-auto">

        <div class="w-full flex flex-col sm:flex-row gap-3">
            <a href="{{ route('login') }}"
                class="flex-1 text-center bg-ak-dark hover:bg-ak-darker text-white text-sm font-medium py-2.5 px-4 rounded-md transition">
                Login
            </a>
            <a href="{{ route('register') }}"
                class="flex-1 text-center border border-ak-border bg-white hover:bg-ak-soft text-ak-dark text-sm font-medium py-2.5 px-4 rounded-md transition">
                Register
            </a>
        </div>
    </main>

</body>
</html>
