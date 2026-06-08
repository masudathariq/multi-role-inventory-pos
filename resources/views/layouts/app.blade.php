@php
    $user = auth()->user();
    $roleLabels = [
        'super_admin' => 'Super Admin',
        'owner' => 'Owner',
        'kasir' => 'Kasir',
        'staff_gudang' => 'Staff Gudang',
    ];

    // Menu groups definition per role (sama seperti sebelumnya)
    $menuGroups = [];

    $dashboard = [['label' => 'Dashboard', 'route' => $user->dashboardRoute(), 'icon' => 'ri-dashboard-line']];

    if ($user->role === 'super_admin') {
        $menuGroups = [
            'Utama' => $dashboard,
            'Analitik & Logs' => [
                ['label' => 'Analytics', 'route' => 'super-admin.analytics', 'icon' => 'ri-bar-chart-2-line'],
                ['label' => 'Activity Logs', 'route' => 'super-admin.activity-logs.index', 'icon' => 'ri-history-line'],
            ],
            'Manajemen User' => [
                ['label' => 'Manajemen User', 'route' => 'super-admin.users.index', 'icon' => 'ri-user-settings-line'],
            ],
            'Kelola Produk' => [
                ['label' => 'Manajemen Produk', 'route' => 'super-admin.products.index', 'icon' => 'ri-box-3-line'],
                ['label' => 'Kategori', 'route' => 'super-admin.categories.index', 'icon' => 'ri-price-tag-3-line'],
                ['label' => 'Supplier', 'route' => 'super-admin.suppliers.index', 'icon' => 'ri-truck-line'],
            ],
            'Inventory & Pembelian' => [
                ['label' => 'Inventory', 'route' => 'super-admin.inventories.index', 'icon' => 'ri-stack-line'],
                ['label' => 'Purchases', 'route' => 'super-admin.purchases.index', 'icon' => 'ri-shopping-cart-2-line'],
            ],
            'Transaksi' => [
                ['label' => 'POS', 'route' => 'super-admin.pos.index', 'icon' => 'ri-calculator-line'],
            ],
            'Laporan' => [
                ['label' => 'Laporan', 'route' => 'super-admin.reports.sales', 'icon' => 'ri-file-chart-line'],
            ],
            'Pengaturan' => [
                ['label' => 'Pengaturan', 'route' => 'super-admin.settings.index', 'icon' => 'ri-settings-4-line'],
            ],
        ];
    } elseif ($user->role === 'owner') {
        $menuGroups = [
            'Utama' => $dashboard,
            'Laporan' => [
                ['label' => 'Sales Reports', 'route' => 'owner.reports.sales', 'icon' => 'ri-file-chart-line'],
                ['label' => 'Inventory Reports', 'route' => 'owner.inventories.index', 'icon' => 'ri-file-chart-line'],
            ],
        ];
    } elseif ($user->role === 'kasir') {
        $menuGroups = [
            'Utama' => $dashboard,
            'Kasir' => [
                ['label' => 'Penjualan (POS)', 'route' => 'kasir.pos.index', 'icon' => 'ri-calculator-line'],
                ['label' => 'Riwayat Transaksi', 'route' => 'kasir.pos.history', 'icon' => 'ri-time-line'],
            ],
        ];
    } elseif ($user->role === 'staff_gudang') {
        $menuGroups = [
            'Utama' => $dashboard,
            'Gudang' => [
                ['label' => 'Inventory', 'route' => 'staff-gudang.inventories.index', 'icon' => 'ri-stack-line'],
                ['label' => 'Pembelian', 'route' => 'staff-gudang.purchases.index', 'icon' => 'ri-shopping-cart-2-line'],
                 ['label' => 'Supplier', 'route' => 'staff-gudang.suppliers.index', 'icon' => 'ri-truck-line'],
            ],
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'POS Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #1e293b;
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
        /* Style lebih rapat */
        .compact-nav .space-y-1 {
            gap: 0.25rem !important;
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
    <div class="relative min-h-screen lg:flex">
        <div id="sidebarBackdrop" class="fixed inset-0 z-20 bg-black/50 backdrop-blur-sm lg:hidden hidden transition-all duration-300"></div>

        <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-gradient-to-b from-slate-900 to-slate-950 text-white shadow-2xl lg:relative lg:translate-x-0 sidebar-transition -translate-x-full">
            <div class="flex h-full flex-col">
                <!-- Header lebih rapat -->
                <div class="flex items-center justify-between border-b border-slate-800/60 px-4 py-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-r from-emerald-500 to-emerald-700">
                                <i class="ri-store-3-line text-base"></i>
                            </div>
                            <div class="text-base font-bold tracking-tight">POS Laravel</div>
                        </div>
                        <div class="mt-0.5 text-[11px] text-slate-400">{{ $roleLabels[$user->role] ?? $user->role }}</div>
                    </div>
                    <button id="closeSidebarBtn" class="rounded-lg p-1 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden">
                        <i class="ri-close-line text-lg"></i>
                    </button>
                </div>

                <!-- Navigasi dengan jarak lebih rapat -->
                <nav class="sidebar-scroll flex-1 overflow-y-auto px-3 py-3">
                    @foreach ($menuGroups as $groupName => $items)
                        <div class="mb-4">
                            <h3 class="mb-1.5 px-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ $groupName }}</h3>
                            <div class="space-y-0.5">
                                @foreach ($items as $item)
                                    @php
                                        $isActive = request()->routeIs($item['route']);
                                    @endphp
                                    <a href="{{ route($item['route']) }}"
                                       class="group flex items-center gap-2.5 rounded-lg px-2 py-1.5 text-xs font-medium transition-all duration-150 {{ $isActive ? 'bg-gradient-to-r from-emerald-600/20 to-emerald-700/20 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/50 hover:text-white' }}">
                                        <i class="{{ $item['icon'] }} text-base {{ $isActive ? 'text-emerald-400' : 'text-slate-400 group-hover:text-emerald-300' }}"></i>
                                        <span>{{ $item['label'] }}</span>
                                        @if($isActive)
                                            <span class="ml-auto h-1 w-1 rounded-full bg-emerald-400"></span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </nav>

                <!-- Profile & Logout lebih rapat -->
                <div class="border-t border-slate-800/60 p-3">
                    <div class="flex items-center gap-2.5 rounded-lg bg-slate-800/30 p-2">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-r from-emerald-500 to-emerald-700 text-white shadow-md">
                            <span class="text-xs font-bold">{{ substr($user->name, 0, 2) }}</span>
                        </div>
                        <div class="flex-1 overflow-hidden">
                            <p class="truncate text-xs font-semibold">{{ $user->name }}</p>
                            <p class="text-[10px] text-slate-400">{{ $user->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-800 hover:text-white" title="Logout">
                                <i class="ri-logout-box-r-line text-base"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Konten utama -->
        <div class="flex-1 lg:ml-0">
            <header class="sticky top-0 z-10 border-b border-slate-200 bg-white/95 backdrop-blur-md">
                <div class="flex items-center justify-between gap-4 px-4 py-2 sm:px-6">
                    <button id="openSidebarBtn" class="rounded-lg p-1.5 text-slate-600 hover:bg-slate-100 lg:hidden">
                        <i class="ri-menu-line text-xl"></i>
                    </button>
                    <div class="flex items-center gap-2">
                        <div class="hidden sm:block">
                            <p class="text-right text-[10px] text-slate-500">Masuk sebagai</p>
                            <h1 class="text-right text-xs font-semibold">{{ $user->name }}</h1>
                        </div>
                        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-r from-emerald-500 to-emerald-700 text-white shadow sm:hidden">
                            <span class="text-[11px] font-bold">{{ substr($user->name, 0, 2) }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="px-4 py-5 sm:px-6">
                @if (session('status'))
                    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-medium text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- JavaScript untuk mobile drawer (sama seperti sebelumnya) -->
    <script>
        (function() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const openBtn = document.getElementById('openSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');

            function openSidebar() {
                if (window.innerWidth < 1024) {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                    backdrop.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                }
            }

            function closeSidebar() {
                if (window.innerWidth < 1024) {
                    sidebar.classList.remove('translate-x-0');
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                    document.body.style.overflow = '';
                }
            }

            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);

            const navLinks = sidebar.querySelectorAll('a');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) {
                        closeSidebar();
                    }
                });
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) {
                    sidebar.classList.remove('-translate-x-full', 'translate-x-0');
                    sidebar.classList.add('lg:relative');
                    backdrop.classList.add('hidden');
                    document.body.style.overflow = '';
                } else {
                    if (!sidebar.classList.contains('translate-x-0')) {
                        sidebar.classList.add('-translate-x-full');
                        sidebar.classList.remove('translate-x-0');
                        backdrop.classList.add('hidden');
                    }
                }
            });
        })();
    </script>
</body>
</html>
