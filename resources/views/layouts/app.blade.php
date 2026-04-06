<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sewa Motor')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
@php
    $isAdminArea = auth()->check() && request()->routeIs('admin.*');
    $isOwnerArea = auth()->check() && request()->routeIs('owner.*');
    $isRenterArea = auth()->check() && request()->routeIs('renter.*');
@endphp
<body class="min-h-screen antialiased {{ $isAdminArea ? 'bg-slate-50 text-slate-800' : ($isRenterArea ? 'bg-zinc-100 text-zinc-800' : 'bg-stone-100 text-stone-800') }}">
    @php
        $adminMenus = [
            ['label' => 'Ringkasan', 'route' => 'admin.dashboard'],
            ['label' => 'Verifikasi Motor', 'route' => 'admin.motor-verification'],
            ['label' => 'Harga Sewa', 'route' => 'admin.rental-rates'],
            ['label' => 'Kelola Pemesanan', 'route' => 'admin.booking-management'],
            ['label' => 'Kelola Pembayaran', 'route' => 'admin.payment-management'],
            ['label' => 'Laporan Penyewaan', 'route' => 'admin.rental-report'],
            ['label' => 'Laporan Pendapatan', 'route' => 'admin.income-report'],
            ['label' => 'Laporan Sistem', 'route' => 'admin.system-report'],
        ];

        $adminPageTitle = 'Dashboard';
        $adminPageSubtitle = 'Ringkasan data dan statistik rental';

        $adminPageMap = [
            'admin.dashboard' => ['title' => 'Dashboard', 'subtitle' => 'Ringkasan data dan statistik rental'],
            'admin.motor-verification' => ['title' => 'Verifikasi Motor', 'subtitle' => 'Validasi kelayakan unit motor pemilik'],
            'admin.rental-rates' => ['title' => 'Harga Sewa', 'subtitle' => 'Pengaturan paket harga sewa motor'],
            'admin.booking-management' => ['title' => 'Kelola Pemesanan', 'subtitle' => 'Monitoring seluruh pemesanan penyewa'],
            'admin.payment-management' => ['title' => 'Kelola Pembayaran', 'subtitle' => 'Verifikasi transaksi dan bagi hasil'],
            'admin.rental-report' => ['title' => 'Laporan Penyewaan', 'subtitle' => 'Analisis aktivitas penyewaan'],
            'admin.income-report' => ['title' => 'Laporan Pendapatan', 'subtitle' => 'Analisis pemasukan owner dan admin'],
            'admin.system-report' => ['title' => 'Laporan Sistem', 'subtitle' => 'Ringkasan performa sistem secara keseluruhan'],
        ];

        foreach ($adminPageMap as $routeName => $meta) {
            if (request()->routeIs($routeName)) {
                $adminPageTitle = $meta['title'];
                $adminPageSubtitle = $meta['subtitle'];
                break;
            }
        }

        $ownerMenus = [
            ['label' => 'Dashboard', 'route' => 'owner.dashboard'],
            ['label' => 'Status Motor', 'route' => 'owner.motor-status'],
            ['label' => 'Motor Saya', 'route' => 'owner.motors-list'],
            ['label' => 'Titipkan Motor', 'route' => 'owner.create-motor'],
            ['label' => 'Laporan Bagi Hasil', 'route' => 'owner.profit-report'],
            ['label' => 'Laporan Owner', 'route' => 'owner.report'],
        ];

        $renterMenus = [
            ['label' => 'Dashboard', 'route' => 'renter.dashboard', 'patterns' => ['renter.dashboard']],
            ['label' => 'Cari Motor', 'route' => 'renter.search-motors', 'patterns' => ['renter.search-motors', 'renter.motor-detail', 'renter.create-booking', 'renter.store-booking']],
            ['label' => 'Status Sewa', 'route' => 'renter.rental-status', 'patterns' => ['renter.rental-status', 'renter.booking-detail', 'renter.process-payment']],
            ['label' => 'Riwayat Sewa', 'route' => 'renter.rental-history', 'patterns' => ['renter.rental-history']],
            ['label' => 'Laporan Penyewa', 'route' => 'renter.report', 'patterns' => ['renter.report']],
        ];
    @endphp

    @if($isAdminArea)
        <div class="min-h-screen lg:grid lg:grid-cols-[260px_minmax(0,1fr)] lg:gap-5 lg:px-5 lg:py-5">
            <aside class="h-fit rounded-3xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-5">
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Admin Panel</p>
                    <h2 class="mt-1 text-2xl font-black text-slate-900">Rental Center</h2>
                    <p class="mt-1 text-sm text-slate-600">Management System</p>
                </div>

                <nav class="mt-4 space-y-1.5">
                    @foreach($adminMenus as $menu)
                        @php
                            $isActiveMenu = request()->routeIs($menu['route']);
                        @endphp

                        <a href="{{ route($menu['route']) }}" class="block rounded-xl px-4 py-3 text-sm font-semibold transition {{ $isActiveMenu ? 'border-l-2 border-slate-900 text-slate-900' : 'text-slate-600 hover:text-slate-900' }}">
                            {{ $menu['label'] }}
                        </a>
                    @endforeach
                </nav>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Logout
                    </button>
                </form>
            </aside>

            <div class="min-w-0">
                <header class="border-b border-slate-200 bg-white px-5 py-4 lg:px-8">
                    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h1 class="text-4xl font-bold text-blue-800">{{ $adminPageTitle }}</h1>
                            <p class="text-sm text-slate-500">{{ $adminPageSubtitle }}</p>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-right">
                            <p class="text-sm font-bold text-blue-900">Administrator</p>
                            <p class="text-sm text-slate-600">{{ auth()->user()->name }}</p>
                        </div>
                    </div>
                </header>

                <main class="px-4 py-5 lg:px-8 lg:py-6">
                    @if(session('success'))
                        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">
                            <strong class="font-semibold">Validasi gagal:</strong>
                            <ul class="mt-1 list-disc pl-5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    @elseif($isOwnerArea)
        <div class="min-h-screen lg:grid lg:grid-cols-[260px_minmax(0,1fr)] lg:gap-5 lg:px-5 lg:py-5">
            <aside class="h-fit rounded-3xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-5">
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Owner Panel</p>
                    <h2 class="mt-1 text-2xl font-black text-slate-900">Motor Studio</h2>
                    <p class="mt-1 text-sm text-slate-600">{{ auth()->user()->name }}</p>
                </div>

                <nav class="mt-4 space-y-1.5">
                    @foreach($ownerMenus as $menu)
                        @php
                            $isActiveOwnerMenu = request()->routeIs($menu['route']);
                        @endphp

                        <a href="{{ route($menu['route']) }}" class="block rounded-xl px-4 py-3 text-sm font-semibold transition {{ $isActiveOwnerMenu ? 'border-l-2 border-slate-900 text-slate-900' : 'text-slate-600 hover:text-slate-900' }}">
                            {{ $menu['label'] }}
                        </a>
                    @endforeach
                </nav>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Logout
                    </button>
                </form>
            </aside>

            <div class="min-w-0 px-4 py-5 lg:px-0 lg:py-0">
                @if(session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <strong class="font-semibold">Validasi gagal:</strong>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <main>
                    @yield('content')
                </main>
            </div>
        </div>
    @elseif($isRenterArea)
        <div class="min-h-screen lg:grid lg:grid-cols-[260px_minmax(0,1fr)] lg:gap-5 lg:px-5 lg:py-5">
            <aside class="h-fit rounded-3xl border border-zinc-200 bg-white p-4 shadow-sm lg:sticky lg:top-5">
                <div class="rounded-2xl border border-zinc-200 bg-white p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-zinc-500">Renter Area</p>
                    <h2 class="mt-1 text-2xl font-black text-zinc-900">Ride Lounge</h2>
                    <p class="mt-1 text-sm text-zinc-600">{{ auth()->user()->name }}</p>
                </div>

                <nav class="mt-4 space-y-1.5">
                    @foreach($renterMenus as $menu)
                        @php
                            $isActiveRenterMenu = false;
                            foreach ($menu['patterns'] as $pattern) {
                                if (request()->routeIs($pattern)) {
                                    $isActiveRenterMenu = true;
                                    break;
                                }
                            }
                        @endphp

                        <a href="{{ route($menu['route']) }}" class="block rounded-xl px-4 py-3 text-sm font-semibold transition {{ $isActiveRenterMenu ? 'border-l-2 border-zinc-900 text-zinc-900' : 'text-zinc-600 hover:text-zinc-900' }}">
                            {{ $menu['label'] }}
                        </a>
                    @endforeach
                </nav>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-50">
                        Logout
                    </button>
                </form>
            </aside>

            <div class="min-w-0 px-4 py-5 lg:px-0 lg:py-0">
                @if(session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <strong class="font-semibold">Validasi gagal:</strong>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <main>
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <div class="mx-auto w-full max-w-[1160px] px-4 py-5 lg:px-6">
            <header class="rounded-2xl border border-slate-200 bg-white/95 p-4 shadow-sm backdrop-blur">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div class="text-lg font-extrabold tracking-tight text-slate-700">
                        Sewa <span class="text-slate-500">Motor</span> Studio
                    </div>

                    <nav class="flex flex-wrap items-center gap-2 text-sm font-semibold">
                        @auth
                            @if(auth()->user()->role === 'owner')
                                <a href="{{ route('owner.dashboard') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('owner.dashboard') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Owner</a>
                                <a href="{{ route('owner.motor-status') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('owner.motor-status') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Status Motor</a>
                                <a href="{{ route('owner.motors-list') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('owner.motors-list') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Motor Saya</a>
                                <a href="{{ route('owner.profit-report') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('owner.profit-report') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Bagi Hasil</a>
                                <a href="{{ route('owner.report') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('owner.report') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Laporan</a>
                            @else
                                <a href="{{ route('renter.dashboard') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('renter.dashboard') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Penyewa</a>
                                <a href="{{ route('renter.search-motors') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('renter.search-motors') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Cari Motor</a>
                                <a href="{{ route('renter.rental-status') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('renter.rental-status') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Status Sewa</a>
                                <a href="{{ route('renter.rental-history') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('renter.rental-history') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Riwayat</a>
                                <a href="{{ route('renter.report') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('renter.report') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Laporan</a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="inline-block">
                                @csrf
                                <button type="submit" class="rounded-full border border-slate-300 px-3 py-2 text-slate-700 transition hover:bg-slate-100">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('home') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('home') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Beranda</a>
                            <a href="{{ route('login') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('login') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Login</a>
                            <a href="{{ route('register') }}" class="rounded-full px-3 py-2 transition {{ request()->routeIs('register') ? 'bg-slate-200 text-slate-800' : 'text-slate-600 hover:bg-slate-100' }}">Register</a>
                        @endauth
                    </nav>
                </div>
            </header>

            @if(session('success'))
                <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <strong class="font-semibold">Validasi gagal:</strong>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <main class="mt-5">
                @yield('content')
            </main>
        </div>
    @endif
</body>
</html>
