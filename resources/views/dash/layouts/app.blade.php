<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') | JaStock</title>
    <link rel="icon" type="image/webp" href="{{ asset('favicon.webp') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('head')
</head>


<style>
    #sidebar::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 2px;
        background-color: #2563eb;
        pointer-events: none;
    }

    #sidebar.sidebar-collapsed {
        width: 4rem;
    }

    #sidebar.sidebar-collapsed .sidebar-label {
        width: 0;
        opacity: 0;
        pointer-events: none;
    }

    #sidebar.sidebar-collapsed #sidebarChevron {
        transform: rotate(180deg);
    }

    #mainContent.sidebar-collapsed {
        margin-left: 4rem;
    }
</style>

<body class="bg-slate-100">

    @php
        $user = auth()->user();

        if ($user->role === 'team') {
            $menuItems = [
                ['route' => 'team.dashboard', 'label' => 'Beranda', 'icon' => 'home'],
            ];
        } else {
            $menuItems = [
                ['route' => 'dashboard', 'label' => 'Beranda', 'icon' => 'home'],
                ['route' => 'stock-in.index', 'label' => 'Input Stok Masuk', 'icon' => 'in'],
                ['route' => 'stock.index', 'label' => 'Stok Gudang', 'icon' => 'box'],
                [
                    'route' => 'stock-out.index',
                    'label' => 'Input Stok Keluar',
                    'icon' => 'out',
                    'children' => [['route' => 'stock-out.history', 'label' => 'Riwayat Keluar', 'icon' => 'history']],
                ],
            ];

            if ($user->role === 'director') {
                $menuItems[] = ['route' => 'foreman.index', 'label' => 'Data Mandor', 'icon' => 'foreman'];
                $menuItems[] = ['route' => 'track.index', 'label' => 'Lacak Aktivitas', 'icon' => 'track'];
            }
        }

        $icons = [
            'home' =>
                '<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.5c0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75V15a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75v5.25c0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75V9.75M8.25 21h8.25" />',
            'in' =>
                '<path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M12 3v13.5m0 0 4.5-4.5m-4.5 4.5L7.5 12" />',
            'box' =>
                '<path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />',
            'out' =>
                '<path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M12 16.5V3m0 0 4.5 4.5M12 3 7.5 7.5" />',
            'building' =>
                '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />',
            'logout' =>
                '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />',
            'history' =>
                '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />',
            'foreman' =>
                '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />',
            'track' =>
                '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />',
        ];

        $initials = strtoupper(mb_substr($user->name, 0, 1));
    @endphp

    <aside id="sidebar"
        class="hidden lg:flex fixed inset-y-0 left-0 w-64 flex-col z-40 transition-[width] duration-200">

        <div class="flex items-center h-16 bg-blue-900 border-b-2 border-blue-600 overflow-hidden">
            <div class="flex items-center justify-center w-16 flex-shrink-0">
                <img src="{{ asset('logo.webp') }}" alt="JaStock" class="w-10 h-10 object-contain">
            </div>
            <span
                class="sidebar-label text-lg font-extrabold tracking-tight text-white whitespace-nowrap overflow-hidden transition-all duration-200">
                JaStock
            </span>
        </div>

        <div class="flex flex-col bg-blue-900 h-[calc(100%-4rem)] overflow-hidden">
            <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto overflow-x-hidden">
                @foreach ($menuItems as $item)
                    @php
                        $isActive = request()->routeIs($item['route']);
                        $hasChildren = !empty($item['children']);
                        $childActive =
                            $hasChildren &&
                            collect($item['children'])->contains(fn($c) => request()->routeIs($c['route']));
                    @endphp
                    <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                          {{ $isActive ? 'bg-blue-700 text-white' : 'text-slate-300 hover:bg-blue-800/70 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5 flex-shrink-0">
                            {!! $icons[$item['icon']] !!}
                        </svg>
                        <span class="sidebar-label whitespace-nowrap overflow-hidden transition-all duration-200">
                            {{ $item['label'] }}
                        </span>
                    </a>

                    @if ($hasChildren)
                        <div class="sidebar-label pl-3 space-y-0.5 overflow-hidden transition-all duration-200">
                            @foreach ($item['children'] as $child)
                                @php $childIsActive = request()->routeIs($child['route']); @endphp
                                <a href="{{ route($child['route']) }}" title="{{ $child['label'] }}"
                                    class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium transition
                                      {{ $childIsActive ? 'bg-blue-700 text-white' : 'text-slate-400 hover:bg-blue-800/70 hover:text-white' }}">
                                    <span class="w-4 h-4 flex-shrink-0 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                            {!! $icons[$child['icon']] !!}
                                        </svg>
                                    </span>
                                    <span class="whitespace-nowrap overflow-hidden">{{ $child['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                @endforeach
            </nav>

            <div class="px-2 pb-4 border-t border-blue-800 pt-3 flex-shrink-0">
                <button type="button" onclick="confirmLogout()"
                    class="sidebar-label-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                           text-slate-300 hover:bg-red-600/80 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5 flex-shrink-0">
                        {!! $icons['logout'] !!}
                    </svg>
                    <span class="sidebar-label whitespace-nowrap overflow-hidden transition-all duration-200">
                        Keluar
                    </span>
                </button>
            </div>
        </div>

        <button type="button" id="sidebarToggleBtn" onclick="toggleSidebar()" title="Buka/Tutup Sidebar"
            class="absolute top-1/2 -translate-y-1/2 -right-3.5 z-50
                   w-7 h-7 rounded-full bg-white border-2 border-blue-600
                   flex items-center justify-center
                   text-blue-600 hover:bg-blue-600 hover:text-white
                   transition shadow-sm">
            <svg id="sidebarChevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 transition-transform duration-200">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
            </svg>
        </button>
    </aside>

    <div id="mainContent" class="lg:ml-64 min-h-screen flex flex-col transition-[margin] duration-200">

        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6">
                <h1 class="text-base sm:text-lg font-semibold text-slate-800">@yield('title', 'Beranda')</h1>
                <a href="{{ route('profile.user') }}"
                    class="flex items-center gap-3 rounded-lg p-1.5 hover:bg-slate-100 transition">
                    @if ($user->avatar)
                        <img id="avatarPreview" src="{{ route('private.file', ['path' => $user->avatar]) }}"
                            alt="Foto profil" class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                        <div id="avatarInitials"
                            class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-semibold hidden">
                            {{ $initials }}
                        </div>
                    @else
                        <div id="avatarInitials"
                            class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-semibold">
                            {{ $initials }}
                        </div>
                        <img id="avatarPreview" src="" alt="Foto profil"
                            class="w-8 h-8 rounded-full object-cover flex-shrink-0 hidden">
                    @endif
                    <div class="hidden sm:block text-left">
                        <p class="text-sm font-medium text-slate-800 leading-tight">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500 leading-tight">{{ $user->username }}</p>
                    </div>
                </a>
            </div>
        </header>

        <main class="flex-1 p-3 sm:p-6 pb-24 lg:pb-6">
            @yield('content')
        </main>
    </div>

    <script>
        (function() {
            const sidebar = document.getElementById('sidebar');
            const main = document.getElementById('mainContent');
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';

            if (isCollapsed) {
                sidebar.classList.add('sidebar-collapsed');
                main.classList.add('sidebar-collapsed');
            }

            window.toggleSidebar = function() {
                const nowCollapsed = sidebar.classList.toggle('sidebar-collapsed');
                main.classList.toggle('sidebar-collapsed', nowCollapsed);
                localStorage.setItem('sidebarCollapsed', nowCollapsed);
            };
        })();
    </script>

    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-slate-200 z-40">
        <div class="flex items-stretch justify-around">

            @php
                $isHomeActive = request()->routeIs('dashboard') || request()->routeIs('team.dashboard');
                $homeRoute = $user->role === 'team' ? route('team.dashboard') : route('dashboard');
            @endphp

            {{-- Beranda --}}
            <a href="{{ $homeRoute }}"
                class="relative flex flex-col items-center gap-1 py-2.5 px-2 flex-1 min-w-0 transition
                  {{ $isHomeActive ? 'text-blue-700' : 'text-slate-400 hover:text-blue-600' }}">
                @if ($isHomeActive)
                    <span class="absolute top-0 inset-x-1/4 h-0.5 rounded-b-full bg-blue-600"></span>
                @endif
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="{{ $isHomeActive ? '2' : '1.5' }}"
                    stroke="currentColor" class="w-6 h-6">
                    {!! $icons['home'] !!}
                </svg>
                <span class="text-[10px] leading-none {{ $isHomeActive ? 'font-bold' : 'font-medium' }}">Beranda</span>
            </a>

            @if (in_array($user->role, ['director', 'foreman']))
                @php
                    $isHistoryActive = request()->routeIs('stock-out.history');
                @endphp
                {{-- Riwayat Keluar --}}
                <a href="{{ route('stock-out.history') }}"
                    class="relative flex flex-col items-center gap-1 py-2.5 px-2 flex-1 min-w-0 transition
                      {{ $isHistoryActive ? 'text-blue-700' : 'text-slate-400 hover:text-blue-600' }}">
                    @if ($isHistoryActive)
                        <span class="absolute top-0 inset-x-1/4 h-0.5 rounded-b-full bg-blue-600"></span>
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="{{ $isHistoryActive ? '2' : '1.5' }}"
                        stroke="currentColor" class="w-6 h-6">
                        {!! $icons['history'] !!}
                    </svg>
                    <span class="text-[10px] leading-none {{ $isHistoryActive ? 'font-bold' : 'font-medium' }}">Riwayat</span>
                </a>
            @endif

            {{-- Logout --}}
            <button type="button" onclick="confirmLogout()"
                class="flex flex-col items-center gap-1 py-2.5 px-2 flex-1 min-w-0 text-slate-400 hover:text-red-500 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    {!! $icons['logout'] !!}
                </svg>
                <span class="text-[10px] font-medium leading-none">Log Out</span>
            </button>

        </div>
    </nav>

    <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    <div id="logoutModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden"
        onclick="if(event.target===this) closeLogoutModal()">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>

        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
            <div class="mx-auto mb-4 w-14 h-14 rounded-full bg-red-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-7 h-7 text-red-500">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                </svg>
            </div>
            <h3 class="text-base font-semibold text-slate-800 mb-1">Keluar dari akun?</h3>
            <p class="text-sm text-slate-500 mb-6">Kamu akan keluar dari sesi ini. Pastikan semua data sudah tersimpan.
            </p>

            <div class="flex gap-3">
                <button type="button" onclick="closeLogoutModal()"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="button" onclick="document.getElementById('logoutForm').submit()"
                    class="flex-1 px-4 py-2.5 rounded-xl bg-red-500 hover:bg-red-600 text-white text-sm font-medium transition">
                    Ya, Keluar
                </button>
            </div>
        </div>
    </div>

    <script>
        function confirmLogout() {
            document.getElementById('logoutModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.add('hidden');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLogoutModal();
            }
        });
    </script>

</body>

</html>
