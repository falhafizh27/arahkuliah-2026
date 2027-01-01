<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar — ArahKuliah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ak-bg text-zinc-900 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <main class="w-full max-w-sm bg-white border border-ak-border rounded-xl p-6 sm:p-7 space-y-5">

        <!-- Logo di Tengah -->
        <div class="text-center space-y-2">
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center">
                <img src="{{ asset('Logo_full.png') }}" alt="ArahKuliah" class="h-10 w-auto">
            </a>
            <h1 class="text-sm font-medium text-zinc-500">Buat akun mahasiswa baru</h1>
        </div>

        <!-- Form Register -->
        <form action="{{ route('register') }}" method="POST" class="space-y-3.5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-medium text-zinc-700 mb-1">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap Anda" required autofocus autocomplete="name"
                    class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0 transition">
                @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-medium text-zinc-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@arahkuliah.test" required autocomplete="username"
                    class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0 transition">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-zinc-700 mb-1">Password</label>
                <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password"
                    class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0 transition">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-zinc-700 mb-1">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password"
                    class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0 transition">
                @error('password_confirmation')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-ak-dark hover:bg-ak-darker text-white text-sm font-medium py-2.5 rounded-md transition mt-1">
                Daftar
            </button>
        </form>

        <!-- Link ke Login -->
        <p class="text-center text-xs text-zinc-600 pt-2 border-t border-ak-border">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-ak-dark hover:underline">Masuk di sini</a>
        </p>

    </main>

</body>
</html>
