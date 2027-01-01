<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ArahKuliah — Penasihat Akademik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .ai-markdown > *:first-child { margin-top: 0; }
        .ai-markdown > *:last-child { margin-bottom: 0; }
        .ai-markdown p { margin: 0.45rem 0; line-height: 1.55; }
        .ai-markdown h1, .ai-markdown h2, .ai-markdown h3 { font-weight: 600; color: #1B4327; margin: 0.65rem 0 0.3rem; }
        .ai-markdown ol { list-style-type: decimal; padding-left: 1.25rem; margin: 0.45rem 0; }
        .ai-markdown ul { list-style-type: disc; padding-left: 1.25rem; margin: 0.35rem 0; }
        .ai-markdown li { margin: 0.25rem 0; line-height: 1.5; }
        .ai-markdown li > ul, .ai-markdown li > ol { margin: 0.2rem 0; }
        .ai-markdown strong { font-weight: 600; color: #18181b; }
        .ai-markdown code { background: #EBF0E9; color: #1B4327; padding: 0.1rem 0.35rem; border-radius: 0.25rem; font-size: 0.8em; }
        .ai-markdown pre { background: #F4F4F0; border: 1px solid #DCE0D9; padding: 0.65rem; border-radius: 0.5rem; overflow-x: auto; margin: 0.5rem 0; }
        .ai-markdown pre code { background: transparent; padding: 0; }
    </style>
</head>
<body class="bg-ak-bg text-zinc-900 font-sans antialiased h-[100dvh] flex flex-col overflow-hidden">

    <nav class="bg-white border-b border-ak-border shrink-0 z-30">
        <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between">
            <div class="flex items-center gap-4 sm:gap-6">
                <button id="openDrawerBtn" type="button" class="md:hidden p-1.5 -ml-1.5 rounded-md text-ak-dark hover:bg-ak-soft transition" aria-label="Buka daftar sesi">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"/>
                    </svg>
                </button>
                <a href="{{ route('dashboard') }}" class="flex items-center">
                    <img src="{{ asset('Logo_full.png') }}" alt="ArahKuliah" class="h-8 w-auto">
                </a>
                <a href="{{ route('chat.index') }}" class="hidden sm:flex text-sm font-medium text-ak-dark border-b-2 border-ak-dark h-14 items-center">
                    Penasihat Akademik
                </a>
            </div>

            <div class="relative">
                <button id="menuBtn" type="button" class="flex items-center gap-1.5 text-sm text-zinc-700 hover:text-ak-dark transition py-1">
                    <span class="hidden sm:inline font-medium">{{ Auth::user()->name }}</span>
                    <span class="sm:hidden font-medium text-xs bg-ak-soft text-ak-dark px-2.5 py-1 rounded-full">
                        {{ \Illuminate\Support\Str::words(Auth::user()->name, 1, '') }}
                    </span>
                    <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="menuDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-ak-border rounded-lg shadow-sm py-1 text-sm z-50">
                    <div class="px-3 py-2 border-b border-ak-border sm:hidden">
                        <p class="font-medium text-zinc-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-zinc-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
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

    <div class="flex-1 max-w-6xl w-full mx-auto flex overflow-hidden relative">

        <div id="drawerOverlay" class="hidden fixed inset-0 bg-black/40 z-40 md:hidden"></div>

        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-ak-border flex flex-col transform -translate-x-full transition-transform duration-200 md:static md:translate-x-0 md:z-auto shrink-0">
            <div class="h-14 px-4 border-b border-ak-border flex items-center justify-between md:hidden">
                <span class="font-semibold text-sm text-ak-dark">Sesi &amp; Riwayat</span>
                <button id="closeDrawerBtn" type="button" class="p-1 text-zinc-500 hover:text-zinc-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-5">
                <section>
                    <h2 class="text-xs font-semibold text-zinc-500 uppercase tracking-wide mb-2">Buat Sesi Baru</h2>
                    <form action="{{ route('chat.session.store') }}" method="POST" class="space-y-2">
                        @csrf
                        <input type="text" name="title" placeholder="Judul topik konsultasi..." required
                            class="w-full border border-ak-border rounded-md px-3 py-2 text-sm focus:outline-none focus:border-ak-dark focus:ring-0">
                        <select name="category_id"
                            class="w-full border border-ak-border rounded-md px-3 py-2 text-sm bg-white focus:outline-none focus:border-ak-dark focus:ring-0">
                            <option value="">Kategori (Opsional)</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full bg-ak-dark hover:bg-ak-darker text-white text-sm font-medium py-2 rounded-md transition">
                            + Buat Sesi
                        </button>
                    </form>
                </section>

                <hr class="border-ak-border">

                <section>
                    <h2 class="text-xs font-semibold text-zinc-500 uppercase tracking-wide mb-2">Cari &amp; Filter</h2>
                    <form action="{{ route('chat.index') }}" method="GET" class="space-y-2">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul sesi..."
                            class="w-full border border-ak-border rounded-md px-3 py-1.5 text-sm focus:outline-none focus:border-ak-dark focus:ring-0">
                        <select name="category_id"
                            class="w-full border border-ak-border rounded-md px-3 py-1.5 text-sm bg-white focus:outline-none focus:border-ak-dark focus:ring-0">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 bg-ak-soft hover:bg-ak-border text-ak-dark font-medium text-xs py-1.5 rounded-md transition">
                                Filter
                            </button>
                            <a href="{{ route('chat.index') }}" class="border border-ak-border text-zinc-600 hover:bg-zinc-50 text-xs px-3 py-1.5 rounded-md transition">
                                Reset
                            </a>
                        </div>
                    </form>
                </section>

                <hr class="border-ak-border">

                <section>
                    <h2 class="text-xs font-semibold text-zinc-500 uppercase tracking-wide mb-2">
                        Daftar Sesi ({{ $sessions->count() }})
                    </h2>
                    <ul class="space-y-1.5">
                        @forelse ($sessions as $session)
                            @php
                                $isActive = $activeSession && $activeSession->id === $session->id;
                            @endphp
                            <li class="border rounded-md px-2.5 py-2 flex items-center justify-between gap-2 transition {{ $isActive ? 'bg-ak-soft border-ak-sage' : 'border-ak-border hover:bg-ak-bg/60' }}">
                                <a href="{{ route('chat.index', ['session_id' => $session->id, 'search' => $search, 'category_id' => $categoryId]) }}" class="flex-1 min-w-0">
                                    <div class="text-xs font-medium text-zinc-900 truncate">{{ $session->title }}</div>
                                    <div class="text-[11px] text-zinc-500 truncate">
                                        {{ $session->category?->name ?? 'Tanpa Kategori' }}
                                    </div>
                                </a>
                                <form action="{{ route('chat.session.destroy', $session->id) }}" method="POST" onsubmit="return confirm('Hapus sesi chat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[11px] font-medium text-red-700 hover:underline shrink-0">
                                        Hapus
                                    </button>
                                </form>
                            </li>
                        @empty
                            <li class="text-xs text-zinc-500">Belum ada sesi chat.</li>
                        @endforelse
                    </ul>
                </section>
            </div>
        </aside>

        <main class="flex-1 flex flex-col bg-white md:border-r md:border-ak-border overflow-hidden">

            <div class="px-4 py-2.5 border-b border-ak-border flex items-center justify-between gap-2 shrink-0 bg-white">
                <div class="min-w-0">
                    <h1 class="text-sm sm:text-base font-semibold text-ak-dark truncate">
                        {{ $activeSession ? $activeSession->title : 'Konsultasi Baru' }}
                    </h1>
                    @if ($activeSession && $activeSession->category)
                        <p class="text-[11px] text-zinc-500 truncate">{{ $activeSession->category->name }}</p>
                    @endif
                </div>
                <span class="text-[11px] font-medium text-ak-dark shrink-0">AI Advisor</span>
            </div>

            @if (session('success'))
                <div class="mx-4 mt-3 px-3 py-2 bg-ak-soft border border-ak-sage text-ak-dark rounded-md text-xs shrink-0">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mx-4 mt-3 px-3 py-2 bg-red-50 border border-red-300 text-red-800 rounded-md text-xs shrink-0">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mx-4 mt-3 px-3 py-2 bg-red-50 border border-red-300 text-red-800 rounded-md text-xs shrink-0">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div id="chatMessages" class="flex-1 overflow-y-auto px-4 py-4 space-y-3 bg-ak-bg/50">
                @if ($activeSession && $activeSession->chatMessages->isNotEmpty())
                    @foreach ($activeSession->chatMessages as $msg)
                        @if ($msg->sender === 'user')
                            <div class="flex justify-end">
                                <div class="bg-ak-dark text-white text-sm px-3.5 py-2.5 rounded-2xl rounded-tr-sm max-w-[85%] sm:max-w-[75%] whitespace-pre-wrap">{{ $msg->message }}</div>
                            </div>
                        @else
                            <div class="flex justify-start">
                                <div class="bg-white border border-ak-border text-zinc-900 text-sm px-3.5 py-2.5 rounded-2xl rounded-tl-sm max-w-[85%] sm:max-w-[75%]">
                                    <div class="text-[11px] font-semibold text-ak-sage mb-1">ArahKuliah AI</div>
                                    <div class="ai-markdown">{!! \Illuminate\Support\Str::markdown($msg->message, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @else
                    <div class="h-full flex flex-col items-center justify-center text-center px-4">
                        <p class="text-sm font-medium text-ak-dark">Mulai konsultasi akademik</p>
                        <p class="text-xs text-zinc-500 mt-1 max-w-xs">
                            Tulis pertanyaan di bawah atau pilih salah satu prompt cepat untuk mulai.
                        </p>
                    </div>
                @endif
            </div>

            <div class="border-t border-ak-border bg-white p-3 space-y-2.5 shrink-0">

                <div class="flex gap-1.5 overflow-x-auto no-scrollbar pb-0.5">
                    @foreach ($promptTemplates as $template)
                        <button type="button"
                            data-prompt="{{ $template->prompt_text }}"
                            title="{{ $template->category?->name }}"
                            class="quick-prompt shrink-0 text-xs border border-ak-border bg-ak-bg hover:bg-ak-soft hover:border-ak-sage text-zinc-700 hover:text-ak-dark px-2.5 py-1 rounded-full transition">
                            {{ $template->title }}
                        </button>
                    @endforeach
                </div>

                <form action="{{ route('chat.send') }}" method="POST" class="space-y-2">
                    @csrf
                    <input type="hidden" name="session_id" value="{{ $activeSession?->id }}">

                    @if (! $activeSession)
                        <select name="category_id"
                            class="w-full border border-ak-border rounded-md px-2.5 py-1.5 text-xs bg-white text-zinc-700 focus:outline-none focus:border-ak-dark focus:ring-0">
                            <option value="">Kategori Sesi Baru (Opsional)</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    @endif

                    <div class="flex items-end gap-2">
                        <textarea id="chatInput" name="message" rows="2" placeholder="Tulis pertanyaan akademik..." required
                            class="flex-1 border border-ak-border rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:border-ak-dark focus:ring-0">{{ old('message') }}</textarea>
                        <button type="submit" class="bg-ak-dark hover:bg-ak-darker text-white p-2.5 rounded-lg transition shrink-0" aria-label="Kirim pesan">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        const menuBtn = document.getElementById('menuBtn');
        const menuDropdown = document.getElementById('menuDropdown');
        const sidebar = document.getElementById('sidebar');
        const drawerOverlay = document.getElementById('drawerOverlay');
        const chatInput = document.getElementById('chatInput');
        const chatMessages = document.getElementById('chatMessages');

        menuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            menuDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', () => menuDropdown.classList.add('hidden'));

        function openDrawer() {
            sidebar.classList.remove('-translate-x-full');
            drawerOverlay.classList.remove('hidden');
        }
        function closeDrawer() {
            sidebar.classList.add('-translate-x-full');
            drawerOverlay.classList.add('hidden');
        }
        document.getElementById('openDrawerBtn').addEventListener('click', openDrawer);
        document.getElementById('closeDrawerBtn').addEventListener('click', closeDrawer);
        drawerOverlay.addEventListener('click', closeDrawer);

        document.querySelectorAll('.quick-prompt').forEach(btn => {
            btn.addEventListener('click', () => {
                chatInput.value = btn.dataset.prompt;
                chatInput.focus();
            });
        });

        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    </script>
</body>
</html>
