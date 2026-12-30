<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="theme-color" content="#22315f">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Trijaya">

    <!-- Icons -->
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/icons/icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/icons/icon-96x96.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192x192.png') }}">

    <!-- Manifest Link -->
    <link rel="manifest" href="/manifest.json">


    <title>Toko Trijaya - @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ auth()->id() }}">
    <meta name="vapid-public-key" content="{{ config('services.webpush.vapid_public_key') }}">
    <meta name="app-base-path" content="{{ request()->getBasePath() }}">
    <script src="{{ secure_asset('js/idb-keyval.min.js') }}"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:700|hanken-grotesk:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}">
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar Backdrop (Mobile Only) -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- Sidebar -->
        <div class="sidebar text-white" id="sidebar">
            <div class="sidebar-header">
                <h4 class="sidebar-brand">
                    <a href="{{ route('dashboard') }}" class="text-white text-decoration-none">
                        <x-kancing color="Emas" style="width:32px;height:32px;margin:0" /> <span>Toko Trijaya</span>
                    </a>
                </h4>

                <button type="button" class="toggle-btn d-md-none text-white mt-2" id="sidebarCollapseMobile" aria-label="Buka atau tutup menu">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            @auth
            <div class="sidebar-content">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-house me-2"></i> Beranda
                        </a>
                    </li>
                     @if(auth()->user()->role == 'admin')

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('transaction*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                                <i class="bi bi-cash-coin me-2"></i> Kelola Transaksi
                            </a>
                        </li>
                         <li class="nav-item">
                            <a class="nav-link {{ request()->is('reports/daily') ? 'active' : '' }}" href="{{ route('reports.daily') }}">
                                <i class="bi bi-file-earmark-text me-2"></i> Laporan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('charts*') ? 'active' : '' }}" href="{{ route('charts.index') }}">
                                <i class="bi bi-bar-chart-line me-2"></i> Grafik Penjualan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('inventories*') ? 'active' : '' }}" href="{{ route('inventories.index') }}">
                                <i class="bi bi-box-seam me-2"></i> Inventory Produk
                                @if(isset($inventoryAlertCount) && $inventoryAlertCount > 0)
                                    <span class="badge bg-danger ms-2">{{ $inventoryAlertCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('whatsapp/orders*') ? 'active' : '' }}" href="{{ route('whatsapp.orders.index') }}">
                                <i class="bi bi-whatsapp me-2"></i> Whatsapp
                            </a>
                        </li>

                    @else

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('transactions*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                                <i class="bi bi-cash-coin me-2"></i> Kelola Transaksi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('purchases*') ? 'active' : '' }}" href="{{ route('purchases.index') }}">
                                <i class="bi bi-cart-check me-2"></i> Pembelian Produk
                            </a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link {{ request()->is('reports/x') ? 'active' : '' }}" href="">
                                <i class="bi bi-file-earmark-text me-2"></i> Laporan Harian (X)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('reports/z') ? 'active' : '' }}" href="">
                                <i class="bi bi-file-earmark-lock me-2"></i> Laporan Harian (Z)
                            </a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('reports/daily') ? 'active' : '' }}" href="{{ route('reports.daily') }}">
                                <i class="bi bi-file-earmark-text me-2"></i> Laporan Harian
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('charts*') ? 'active' : '' }}" href="{{ route('charts.index') }}">
                                <i class="bi bi-bar-chart-line me-2"></i> Grafik Penjualan
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('inventories*') ? 'active' : '' }}" href="{{ route('inventories.index') }}">
                                <i class="bi bi-box-seam me-2"></i> Inventory Produk
                                @if(isset($inventoryAlertCount) && $inventoryAlertCount > 0)
                                    <span class="badge bg-danger ms-2">{{ $inventoryAlertCount }}</span>
                                @endif
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('products*') ? 'active' : '' }}" href="{{ route ('products.index') }}">
                                <i class="bi-bag-fill me-2"></i> Manajemen Produk
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('users*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                <i class="bi bi-people me-2"></i> Manajemen User
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('cash-flow*') ? 'active' : '' }}" href="{{ route('cashflow.index') }}">
                                <i class="bi bi-wallet2 me-2"></i> Buku Kas (Cash Flow)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('whatsapp/orders*') ? 'active' : '' }}" href="{{ route('whatsapp.orders.index') }}">
                                <i class="bi bi-whatsapp me-2"></i> Whatsapp
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('reports/download') ? 'active' : '' }}" href="{{ route('reports.download') }}">
                                <i class="bi bi-download me-2"></i> Unduh Laporan
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
             @endauth
        </div>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <nav class="navbar navbar-expand-md navbar-light" style="position: sticky; top: 0; z-index: 999;">
                <div class="container-fluid">
                    <div class="d-flex align-items-center flex-grow-1">
                        <button type="button" class="toggle-btn me-3 d-none d-md-block" id="sidebarCollapse" aria-label="Buka atau tutup menu">
                            <i class="bi bi-list"></i>
                        </button>
                        <button type="button" class="toggle-btn me-2 d-md-none" id="sidebarCollapseMobileNav" aria-label="Buka atau tutup menu">
                            <i class="bi bi-list"></i>
                        </button>
                        <span class="navbar-brand mb-0 h1 text-truncate">@yield('title')</span>
                    </div>
                    @auth
                    <div class="text-end flex-shrink-0">
                        <a href="{{ route('profile.edit') }}" class="user-badge bg-primary text-white text-decoration-none d-flex align-items-center">
                            <i class="bi bi-person-circle me-1"></i>
                            <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                            <span class="d-inline d-sm-none">{{ Str::limit(auth()->user()->name, 10) }}</span>
                            <span class="d-none d-md-inline ms-1">({{ ucfirst(auth()->user()->role) }})</span>
                        </a>
                    </div>
                    @endauth
                </div>
            </nav>

            <div class="content-container">
                @if(request()->has('success'))
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill me-2"></i> Transaksi berhasil disimpan!
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    {{-- ... (kode error) ... --}}
                @endif

                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

        @yield('content')
    </div>

    <!-- PWA Install Banner -->
    <div id="pwa-install-banner" class="pwa-banner pwa-install-banner" style="display: none;">
        <div class="pwa-banner-content">
            <div class="pwa-banner-icon">
                <i class="bi bi-download"></i>
            </div>
            <div class="pwa-banner-text">
                <strong>Install Aplikasi Toko Trijaya</strong>
                <small>Untuk pengalaman yang lebih baik, install aplikasi ke perangkat Anda</small>
            </div>
            <div class="pwa-banner-actions">
                <button id="pwa-install-button" class="btn btn-primary btn-sm">
                    <i class="bi bi-download me-1"></i> Install
                </button>
                <button id="pwa-dismiss-install" class="btn btn-link btn-sm text-white">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- PWA Update Banner -->
    <div id="pwa-update-banner" class="pwa-banner pwa-update-banner" style="display: none;">
        <div class="pwa-banner-content">
            <div class="pwa-banner-icon">
                <i class="bi bi-arrow-clockwise"></i>
            </div>
            <div class="pwa-banner-text">
                <strong>Update Tersedia</strong>
                <small>Versi baru aplikasi tersedia. Update sekarang untuk fitur terbaru.</small>
            </div>
            <div class="pwa-banner-actions">
                <button id="pwa-update-button" class="btn btn-success btn-sm">
                    <i class="bi bi-arrow-clockwise me-1"></i> Update
                </button>
                <button id="pwa-dismiss-update" class="btn btn-link btn-sm text-white">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- PWA Offline Indicator -->
    <div id="pwa-offline-indicator" class="pwa-offline-indicator" style="display: none;">
        <i class="bi bi-wifi-off me-2"></i>
        <span>Anda sedang offline</span>
    </div>

    <!-- PWA Sync Indicator -->
    <div id="pwa-sync-indicator" class="pwa-sync-indicator" style="display: none;">
        <i class="bi bi-arrow-repeat me-2"></i>
        <span id="pwa-sync-text">Menunggu sinkronisasi...</span>
    </div>
        </div>

        <!-- Back to Top Button -->
        <div class="back-to-top" id="backToTop">
            <i class="bi bi-arrow-up"></i>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/idb@7/build/umd.js"></script>

    <!-- Helper kita (akan kita buat di Langkah 2) -->
    <script src="{{ secure_asset('js/idb-helper.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            const sidebarCollapseMobile = document.getElementById('sidebarCollapseMobile');
            const sidebarBackdrop = document.getElementById('sidebarBackdrop');
            const backToTop = document.getElementById('backToTop');
            let isCollapsed = false;

            // Toggle sidebar untuk desktop
            sidebarCollapse.addEventListener('click', function() {
                toggleSidebar();
            });

            // Toggle sidebar untuk mobile (dari sidebar)
            if (sidebarCollapseMobile) {
                sidebarCollapseMobile.addEventListener('click', function() {
                    sidebar.classList.remove('sidebar-show');
                    if (sidebarBackdrop) {
                        sidebarBackdrop.classList.remove('show');
                    }
                });
            }

            // Toggle sidebar untuk mobile (dari navbar)
            const sidebarCollapseMobileNav = document.getElementById('sidebarCollapseMobileNav');
            if (sidebarCollapseMobileNav) {
                sidebarCollapseMobileNav.addEventListener('click', function() {
                    sidebar.classList.toggle('sidebar-show');
                    if (sidebarBackdrop) {
                        sidebarBackdrop.classList.toggle('show');
                    }
                });
            }

            // Close sidebar when clicking backdrop
            if (sidebarBackdrop) {
                sidebarBackdrop.addEventListener('click', function() {
                    sidebar.classList.remove('sidebar-show');
                    sidebarBackdrop.classList.remove('show');
                });
            }

            // Back to top button
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTop.style.display = 'block';
                } else {
                    backToTop.style.display = 'none';
                }
            });

            backToTop.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Cek state sidebar dari localStorage
            if (localStorage.getItem('sidebarCollapsed') === 'true') {
                collapseSidebar();
            }

            // Responsif: Sembunyikan sidebar saat resize ke mobile
            function handleResize() {
                if (window.innerWidth <= 768) {
                    collapseSidebar();
                } else {
                    if (localStorage.getItem('sidebarCollapsed') === 'true') {
                        collapseSidebar();
                    } else {
                        expandSidebar();
                    }
                }
            }

            function toggleSidebar() {
                isCollapsed = !isCollapsed;
                if (isCollapsed) {
                    collapseSidebar();
                } else {
                    expandSidebar();
                }
            }

            function collapseSidebar() {
                sidebar.classList.add('sidebar-collapsed');
                mainContent.classList.add('main-content-expanded');
                localStorage.setItem('sidebarCollapsed', 'true');
                isCollapsed = true;
            }

            function expandSidebar() {
                sidebar.classList.remove('sidebar-collapsed');
                mainContent.classList.remove('main-content-expanded');
                localStorage.setItem('sidebarCollapsed', 'false');
                isCollapsed = false;
            }

            // Jalankan saat pertama load dan saat resize
            handleResize();
            window.addEventListener('resize', handleResize);

            // Add animation to elements when they come into view
            const animateOnScroll = function() {
                const elements = document.querySelectorAll('.animate-on-scroll');
                elements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;

                    if (elementPosition < windowHeight - 100) {
                        element.classList.add('animate__animated', 'animate__fadeInUp');
                    }
                });
            };

            window.addEventListener('scroll', animateOnScroll);
            animateOnScroll(); // Run once on page load
        });
    </script>
    @stack('scripts')

    <!-- PWA Enhancements Script -->
    <script src="{{ secure_asset('js/pwa-enhancements.js') }}"></script>

    {{-- Service Worker Registration (Fallback jika @laravelPWA tidak load) --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                // IMPORTANT: support subfolder/base-path deployments (ngrok -> /toko_trijaya, etc)
                var basePathMeta = document.querySelector('meta[name="app-base-path"]')?.content || '';
                if (basePathMeta.endsWith('/')) basePathMeta = basePathMeta.slice(0, -1);
                var swPath = basePathMeta + '/serviceworker.js';
                var scope = (basePathMeta ? (basePathMeta + '/') : '/');

                navigator.serviceWorker.register(swPath, { scope: scope })
                .then(function(registration) {
                    // ok
                }).catch(function(error) {
                    // silent fail in UI, but useful for debugging
                    console.error('Service Worker registration failed:', error);
                });
            });
        }
    </script>
</body>
</html>
