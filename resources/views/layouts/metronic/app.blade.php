<!DOCTYPE html>
<html lang="id">
@php
    $__pageTitle = trim($__env->yieldContent('title'));
    if ($__pageTitle === '') { $__pageTitle = trim($__env->yieldContent('menu')); }
    if ($__pageTitle === '') { $__pageTitle = 'Dashboard'; }
@endphp
<head>
    <title>{{ $__pageTitle }} &middot; Sistem Remunerasi Poltekkes Bengkulu</title>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.svg') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="{{ asset('metronic/assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic/assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic/assets/css/poltekkes-theme.css') }}" rel="stylesheet" type="text/css" />
    @stack('styles')
</head>
<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">
    <script>
        var defaultThemeMode = "light";
        var themeMode;
        if (document.documentElement) {
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
            } else {
                themeMode = localStorage.getItem("data-bs-theme") || defaultThemeMode;
            }
            if (themeMode === "system") {
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
            }
            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>

    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <div id="kt_app_header" class="app-header" data-kt-sticky="true" data-kt-sticky-activate="{default: true, lg: true}" data-kt-sticky-name="app-header-minimize" data-kt-sticky-offset="{default: '200px', lg: '0'}" data-kt-sticky-animation="false">
                <div class="app-container container-fluid d-flex align-items-stretch justify-content-between" id="kt_app_header_container">
                    <div class="d-flex align-items-center d-lg-none ms-n3 me-1 me-md-2" title="Buka menu">
                        <div class="btn btn-icon btn-active-color-primary w-35px h-35px" id="kt_app_sidebar_mobile_toggle">
                            <i class="ki-duotone ki-abstract-14 fs-2 fs-md-1"><span class="path1"></span><span class="path2"></span></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
                        <a href="{{ route_metronic('dashboard') }}" class="d-lg-none">
                            <img alt="Logo" src="{{ asset('assets/img/logo.svg') }}" class="h-30px" />
                        </a>
                    </div>
                    <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1" id="kt_app_header_wrapper">
                        <div class="app-header-menu app-header-mobile-drawer align-items-stretch" data-kt-drawer="true" data-kt-drawer-name="app-header-menu" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="end" data-kt-drawer-toggle="#kt_app_header_menu_toggle" data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_wrapper'}">
                            <div class="menu menu-rounded menu-column menu-lg-row my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0" id="kt_app_header_menu" data-kt-menu="true">
                                <div class="menu-item here show menu-here-bg menu-lg-down-accordion me-0 me-lg-2">
                                    <span class="menu-link"><span class="menu-title fw-bold text-gray-800">Sistem Informasi Remunerasi</span><span class="menu-arrow d-lg-none"></span></span>
                                </div>
                            </div>
                        </div>
                        <div class="app-navbar flex-shrink-0">
                            <div class="app-navbar-item ms-1 ms-md-4">
                                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light-primary">
                                    <i class="ki-duotone ki-time fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>
                                    Versi Lama
                                </a>
                            </div>

                            {{-- Theme mode toggle --}}
                            <div class="app-navbar-item ms-2 ms-md-4">
                                <a href="#" class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-35px h-35px" data-kt-menu-trigger="{default:'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
                                    <i class="ki-duotone ki-night-day theme-light-show fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span><span class="path6"></span><span class="path7"></span><span class="path8"></span><span class="path9"></span><span class="path10"></span></i>
                                    <i class="ki-duotone ki-moon theme-dark-show fs-1"><span class="path1"></span><span class="path2"></span></i>
                                </a>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-4 fs-base w-150px" data-kt-menu="true" data-kt-element="theme-mode-menu">
                                    <div class="menu-item px-3 my-0">
                                        <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="light">
                                            <span class="menu-icon" data-kt-element="icon"><i class="ki-duotone ki-night-day fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span><span class="path6"></span><span class="path7"></span><span class="path8"></span><span class="path9"></span><span class="path10"></span></i></span>
                                            <span class="menu-title">Light</span>
                                        </a>
                                    </div>
                                    <div class="menu-item px-3 my-0">
                                        <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="dark">
                                            <span class="menu-icon" data-kt-element="icon"><i class="ki-duotone ki-moon fs-2"><span class="path1"></span><span class="path2"></span></i></span>
                                            <span class="menu-title">Dark</span>
                                        </a>
                                    </div>
                                    <div class="menu-item px-3 my-0">
                                        <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="system">
                                            <span class="menu-icon" data-kt-element="icon"><i class="ki-duotone ki-screen fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i></span>
                                            <span class="menu-title">System</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @php
                                $namaUser = Auth::user()->nama_user ?? (Auth::user()->name ?? 'Pengguna');
                                $emailUser = Auth::user()->email ?? '-';
                                $roleUser = optional(Auth::user()->roles->first())->name;
                                $inisial = strtoupper(mb_substr(trim($namaUser), 0, 1));
                            @endphp
                            <div class="app-navbar-item ms-2 ms-md-4" id="kt_header_user_menu_toggle">
                                <div class="cursor-pointer d-flex align-items-center gap-2 user-menu-trigger px-2 py-1 rounded"
                                     data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
                                    <div class="symbol symbol-35px symbol-md-40px">
                                        <span class="symbol-label fw-bold text-white" style="background: linear-gradient(135deg, #0ea5e9, #22d3ee);">{{ $inisial }}</span>
                                    </div>
                                    <div class="d-none d-md-flex flex-column text-start lh-1">
                                        <span class="fw-bold text-gray-800 fs-7">{{ \Illuminate\Support\Str::limit($namaUser, 22) }}</span>
                                        <span class="text-muted fw-semibold fs-8 mt-1">{{ $roleUser ? ucfirst($roleUser) : 'Pengguna' }}</span>
                                    </div>
                                    <i class="ki-duotone ki-down fs-6 text-gray-500 d-none d-md-inline"></i>
                                </div>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
                                    <div class="menu-item px-3">
                                        <div class="menu-content d-flex align-items-center px-3">
                                            <div class="symbol symbol-50px me-5">
                                                <span class="symbol-label fw-bold text-white fs-3" style="background: linear-gradient(135deg, #0ea5e9, #22d3ee);">{{ $inisial }}</span>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <div class="fw-bold d-flex align-items-center fs-5">
                                                    {{ \Illuminate\Support\Str::limit($namaUser, 20) }}
                                                    @if($roleUser)
                                                        <span class="badge badge-light-success fw-bold fs-8 px-2 py-1 ms-2">{{ ucfirst($roleUser) }}</span>
                                                    @endif
                                                </div>
                                                <span class="fw-semibold text-muted fs-7">{{ $emailUser }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="separator my-2"></div>
                                    <div class="menu-item px-5">
                                        <a href="{{ route('dashboard') }}" class="menu-link px-5">
                                            <span class="menu-icon"><i class="ki-duotone ki-time fs-4"><span class="path1"></span><span class="path2"></span></i></span>
                                            <span class="menu-title">Versi Lama</span>
                                        </a>
                                    </div>
                                    <div class="separator my-2"></div>
                                    <div class="menu-item px-5">
                                        <a href="javascript:void(0);" class="menu-link px-5 text-danger" onclick="document.getElementById('header-logout-form').submit();">
                                            <span class="menu-icon"><i class="ki-duotone ki-exit-right fs-4 text-danger"><span class="path1"></span><span class="path2"></span></i></span>
                                            <span class="menu-title text-danger">Keluar</span>
                                        </a>
                                        <form id="header-logout-form" action="{{ route_metronic('logout') }}" method="POST" class="d-none">@csrf</form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                <div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
                    <div class="app-sidebar-logo px-5" id="kt_app_sidebar_logo">
                        <a href="{{ route_metronic('dashboard') }}" class="sidebar-brand d-flex align-items-center gap-3">
                            <span class="sidebar-brand-badge d-flex align-items-center justify-content-center flex-shrink-0">
                                <img alt="Logo" src="{{ asset('assets/img/logo.svg') }}" class="sidebar-brand-img" />
                            </span>
                            <span class="d-flex flex-column sidebar-brand-text">
                                <span class="sidebar-brand-title">REMUNERASI</span>
                                <span class="sidebar-brand-sub">Poltekkes Kemenkes Bengkulu</span>
                            </span>
                        </a>
                        <div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary h-30px w-30px position-absolute top-50 start-100 translate-middle rotate" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
                            <i class="ki-duotone ki-black-left-line fs-3 rotate-180"><span class="path1"></span><span class="path2"></span></i>
                        </div>
                    </div>
                    <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
                        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
                            <div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
                                <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
                                    @yield('sidebar')
                                </div>
                            </div>
                        </div>
                    </div>

                    @php
                        $periodeSidebar = \App\Models\Periode::where('is_active', 1)->first();
                    @endphp
                    <div class="app-sidebar-footer flex-column-auto px-5 py-4" id="kt_app_sidebar_footer">
                        <div class="sidebar-footer-card d-flex flex-column gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="symbol symbol-40px flex-shrink-0">
                                    <span class="symbol-label fw-bold text-white" style="background: linear-gradient(135deg, #064e3b, #00843d);">{{ strtoupper(mb_substr(trim($namaUser ?? 'P'), 0, 1)) }}</span>
                                </div>
                                <div class="d-flex flex-column overflow-hidden">
                                    <span class="fw-bold text-truncate" style="color:#064e3b; font-size:.82rem;">{{ \Illuminate\Support\Str::limit($namaUser ?? 'Pengguna', 18) }}</span>
                                    <span class="fw-semibold text-truncate" style="color:#065f46; font-size:.68rem; opacity:.85;">{{ isset($roleUser) && $roleUser ? ucfirst($roleUser) : 'Pengguna' }}</span>
                                </div>
                            </div>
                            <div class="sidebar-footer-period d-flex align-items-center gap-2">
                                <i class="ki-duotone ki-calendar-tick fs-3" style="color:#064e3b;"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span><span class="path6"></span></i>
                                <span class="fw-semibold text-truncate" style="color:#064e3b; font-size:.7rem;">
                                    {{ $periodeSidebar ? $periodeSidebar->nama_periode : 'Tidak ada periode aktif' }}
                                </span>
                            </div>
                            <div class="text-center fw-semibold" style="color:#065f46; font-size:.62rem; opacity:.7; letter-spacing:.04em;">
                                Sistem Remunerasi &bull; v2.0
                            </div>
                        </div>
                    </div>
                </div>

                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                    <div class="d-flex flex-column flex-column-fluid">
                        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">{{ $__pageTitle }}</h1>
                                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                                        <li class="breadcrumb-item text-muted">
                                            <a href="{{ route_metronic('dashboard') }}" class="text-muted text-hover-primary d-inline-flex align-items-center">
                                                <i class="ki-duotone ki-home-2 fs-7 me-1"><span class="path1"></span><span class="path2"></span></i> Beranda
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
                                        <li class="breadcrumb-item text-gray-700">@yield('breadcrumb', $__pageTitle)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @yield('content')
                    </div>
                    <div id="kt_app_footer" class="app-footer">
                        <div class="app-container container-fluid d-flex flex-column flex-md-row flex-center flex-md-stack py-3">
                            <div class="text-gray-900 order-2 order-md-1">
                                <span class="text-muted fw-semibold me-1">2026&copy;</span>
                                <a href="https://poltekkesbengkulu.ac.id/" target="_blank" class="text-gray-800 text-hover-primary">Poltekkes Kemenkes Bengkulu</a>
                            </div>
                            <div class="text-muted order-1 order-md-2">Sistem Informasi Remunerasi Poltekkes Kemenkes Bengkulu</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
        <i class="ki-duotone ki-arrow-up"><span class="path1"></span><span class="path2"></span></i>
    </div>

    <script>var hostUrl = "{{ asset('metronic/assets/') }}/";</script>
    <script src="{{ asset('metronic/assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('metronic/assets/js/scripts.bundle.js') }}"></script>
    @stack('scripts')
</body>
</html>
