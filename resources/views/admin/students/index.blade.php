<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ArahKuliah — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ak-bg text-zinc-900 font-sans antialiased min-h-screen">

    <nav class="bg-white border-b border-ak-border sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between">
            <div class="flex items-center gap-5 sm:gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center">
                    <img src="{{ asset('Logo_full.png') }}" alt="ArahKuliah" class="h-8 w-auto">
                </a>
                <a href="{{ route('admin.students.index') }}" class="text-sm font-medium text-ak-dark border-b-2 border-ak-dark h-14 flex items-center">
                    Mahasiswa
                </a>
            </div>

            <div class="relative">
                <button id="menuBtn" type="button" class="flex items-center gap-1.5 text-sm text-zinc-700 hover:text-ak-dark transition py-1">
                    <span class="hidden sm:inline font-medium">{{ Auth::user()->name }}</span>
                    <span class="sm:hidden font-medium text-xs bg-ak-soft text-ak-dark px-2.5 py-1 rounded-full">Admin</span>
                    <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="menuDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-ak-border rounded-lg shadow-sm py-1 text-sm z-40">
                    <div class="px-3 py-2 border-b border-ak-border sm:hidden">
                        <p class="font-medium text-zinc-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-zinc-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-zinc-700 hover:bg-ak-soft hover:text-ak-dark transition">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 text-red-700 hover:bg-red-50 transition">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-5 sm:py-6 space-y-4 sm:space-y-5">

        <div class="flex items-center justify-between gap-3">
            <h1 class="text-lg sm:text-xl font-semibold text-ak-dark">Kelola Mahasiswa</h1>
            <button id="openAddBtn" type="button" class="bg-ak-dark hover:bg-ak-darker text-white text-sm font-medium px-3.5 py-2 rounded-md transition whitespace-nowrap">
                + Tambah
            </button>
        </div>

        @if (session('success'))
            <div class="px-3.5 py-2.5 bg-ak-soft border border-ak-sage text-ak-dark rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="px-3.5 py-2.5 bg-red-50 border border-red-300 text-red-800 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="px-3.5 py-2.5 bg-red-50 border border-red-300 text-red-800 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- 2x2 di mobile, 1x4 di desktop -->
        <section class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="bg-white border border-ak-border rounded-lg px-4 py-3">
                <p class="text-xs text-zinc-500">Total Mahasiswa</p>
                <p class="text-xl font-semibold text-ak-dark mt-0.5">{{ $stats['total_students'] }}</p>
            </div>
            <div class="bg-white border border-ak-border rounded-lg px-4 py-3">
                <p class="text-xs text-zinc-500">Sesi Chat</p>
                <p class="text-xl font-semibold text-ak-dark mt-0.5">{{ $stats['total_sessions'] }}</p>
            </div>
            <div class="bg-white border border-ak-border rounded-lg px-4 py-3">
                <p class="text-xs text-zinc-500">Total Pesan</p>
                <p class="text-xl font-semibold text-ak-dark mt-0.5">{{ $stats['total_messages'] }}</p>
            </div>
            <div class="bg-white border border-ak-border rounded-lg px-4 py-3">
                <p class="text-xs text-zinc-500">Role Aktif</p>
                <p class="text-xl font-semibold text-ak-dark mt-0.5">User</p>
            </div>
        </section>

        <section id="addSection" class="{{ $errors->any() && old('_method') !== 'PUT' ? '' : 'hidden' }} bg-white border border-ak-border rounded-lg p-4">
            <form action="{{ route('admin.students.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                @csrf
                <div>
                    <label for="addName" class="block text-xs font-medium text-zinc-600 mb-1">Nama</label>
                    <input id="addName" type="text" name="name" value="{{ old('name') }}" required
                        class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0">
                </div>
                <div>
                    <label for="addEmail" class="block text-xs font-medium text-zinc-600 mb-1">Email</label>
                    <input id="addEmail" type="email" name="email" value="{{ old('email') }}" required
                        class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0">
                </div>
                <div>
                    <label for="addPassword" class="block text-xs font-medium text-zinc-600 mb-1">Password</label>
                    <input id="addPassword" type="password" name="password" required
                        class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-ak-dark hover:bg-ak-darker text-white text-sm font-medium px-3 py-2 rounded-md transition">
                        Simpan
                    </button>
                    <button id="cancelAddBtn" type="button" class="border border-ak-border text-zinc-600 hover:bg-zinc-50 text-sm px-3 py-2 rounded-md transition">
                        Batal
                    </button>
                </div>
            </form>
        </section>

        <section class="bg-white border border-ak-border rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-ak-soft text-ak-dark border-b border-ak-border">
                        <tr>
                            <th class="px-3 sm:px-4 py-2.5 font-medium w-12">ID</th>
                            <th class="px-3 sm:px-4 py-2.5 font-medium">Nama</th>
                            <th class="px-3 sm:px-4 py-2.5 font-medium hidden sm:table-cell">Email</th>
                            <th class="px-3 sm:px-4 py-2.5 font-medium text-right w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ak-border">
                        @forelse ($students as $student)
                            <tr class="hover:bg-ak-bg/60 transition">
                                <td class="px-3 sm:px-4 py-2.5 text-zinc-500 font-mono text-xs align-top sm:align-middle">{{ $student->id }}</td>
                                <td class="px-3 sm:px-4 py-2.5">
                                    <div class="font-medium text-zinc-900">{{ $student->name }}</div>
                                    <div class="text-xs text-zinc-500 sm:hidden break-all">{{ $student->email }}</div>
                                </td>
                                <td class="px-3 sm:px-4 py-2.5 text-zinc-600 hidden sm:table-cell">{{ $student->email }}</td>
                                <td class="px-3 sm:px-4 py-2.5 text-right whitespace-nowrap space-x-2 align-top sm:align-middle">
                                    @if ($student->id !== Auth::id() && $student->role !== 'admin')
                                        <button type="button"
                                            onclick='openEdit(@json($student->id), @json($student->name), @json($student->email))'
                                            class="text-xs font-medium text-ak-dark hover:underline">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus mahasiswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-red-700 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-zinc-500">Belum ada data mahasiswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <div id="editModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
        <div class="bg-white border border-ak-border rounded-lg w-full max-w-md p-5 space-y-4">
            <h2 class="text-base font-semibold text-ak-dark">Edit Data Mahasiswa</h2>
            <form id="editForm" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label for="editName" class="block text-xs font-medium text-zinc-600 mb-1">Nama</label>
                    <input id="editName" type="text" name="name" required
                        class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0">
                </div>
                <div>
                    <label for="editEmail" class="block text-xs font-medium text-zinc-600 mb-1">Email</label>
                    <input id="editEmail" type="email" name="email" required
                        class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0">
                </div>
                <div>
                    <label for="editPassword" class="block text-xs font-medium text-zinc-600 mb-1">Password Baru (opsional)</label>
                    <input id="editPassword" type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                        class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button id="cancelEditBtn" type="button" class="border border-ak-border text-zinc-700 hover:bg-zinc-50 text-sm px-3.5 py-2 rounded-md transition">
                        Batal
                    </button>
                    <button type="submit" class="bg-ak-dark hover:bg-ak-darker text-white text-sm font-medium px-3.5 py-2 rounded-md transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const menuBtn = document.getElementById('menuBtn');
        const menuDropdown = document.getElementById('menuDropdown');
        const addSection = document.getElementById('addSection');
        const editModal = document.getElementById('editModal');
        const editForm = document.getElementById('editForm');
        const updateUrlTemplate = @json(route('admin.students.update', ['id' => '__ID__']));

        menuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            menuDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', () => menuDropdown.classList.add('hidden'));

        document.getElementById('openAddBtn').addEventListener('click', () => {
            addSection.classList.toggle('hidden');
            if (!addSection.classList.contains('hidden')) {
                document.getElementById('addName').focus();
            }
        });
        document.getElementById('cancelAddBtn').addEventListener('click', () => {
            addSection.classList.add('hidden');
        });

        window.openEdit = (id, name, email) => {
            document.getElementById('editName').value = name;
            document.getElementById('editEmail').value = email;
            document.getElementById('editPassword').value = '';
            editForm.action = updateUrlTemplate.replace('__ID__', id);
            editModal.classList.remove('hidden');
        };

        document.getElementById('cancelEditBtn').addEventListener('click', () => editModal.classList.add('hidden'));
        editModal.addEventListener('click', (e) => {
            if (e.target === editModal) editModal.classList.add('hidden');
        });
    </script>
</body>
</html>
