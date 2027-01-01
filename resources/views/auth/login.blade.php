<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — ArahKuliah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ak-bg text-zinc-900 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <main class="w-full max-w-sm bg-white border border-ak-border rounded-xl p-6 sm:p-7 space-y-5">

        <!-- Logo di Tengah -->
        <div class="text-center space-y-2">
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center">
                <img src="{{ asset('Logo_full.png') }}" alt="ArahKuliah" class="h-10 w-auto">
            </a>
            <h1 class="text-sm font-medium text-zinc-500">Masuk ke akun Anda</h1>
        </div>

        @if (session('status'))
            <div class="bg-ak-soft border border-ak-border text-ak-dark rounded-md px-3 py-2 text-xs">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-medium text-zinc-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@arahkuliah.test" required autofocus autocomplete="username"
                    class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0 transition">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-zinc-700 mb-1">Password</label>
                <input id="password" type="password" name="password" placeholder="Masukkan password" required autocomplete="current-password"
                    class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0 transition">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-ak-dark hover:bg-ak-darker text-white text-sm font-medium py-2.5 rounded-md transition">
                Masuk
            </button>
        </form>

        <!-- Pengganti Forgot Password -->
        <div class="bg-ak-soft border border-ak-border rounded-md px-3 py-2.5 text-center text-xs text-zinc-700">
            Lupa password? Kirim email ke
            <a href="mailto:admin@arahkuliah.test" class="font-semibold text-ak-dark hover:underline">admin@arahkuliah.test</a>
        </div>

        <!-- Link ke Register -->
        <p class="text-center text-xs text-zinc-600 pt-1 border-t border-ak-border">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-ak-dark hover:underline">Daftar sekarang</a>
        </p>

    </main>

</body>
</html>
