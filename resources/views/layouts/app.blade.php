<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GO GALON — @yield('title', 'Dashboard')</title>
    <meta name="description" content="GO GALON - Sistem Manajemen Usaha Isi Ulang Air Galon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }

        /* Sidebar */
        .sidebar-link.active::before {
            content: '';
            position: absolute; left: 0; top: 50%; transform: translateY(-50%);
            width: 3px; height: 18px;
            background: #60a5fa; border-radius: 0 3px 3px 0;
        }
        .sidebar-link { position: relative; }

        /* Mobile sidebar */
        #mobile-sidebar { transform: translateX(-100%); transition: transform 0.25s cubic-bezier(0.4,0,0.2,1); }
        #mobile-sidebar.open { transform: translateX(0); }

        /* Toast animation */
        @keyframes toastIn {
            from { opacity: 0; transform: translateY(-12px) scale(0.96); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes toastOut {
            from { opacity: 1; transform: translateY(0) scale(1); }
            to   { opacity: 0; transform: translateY(-12px) scale(0.96); }
        }
        .toast-enter { animation: toastIn 0.35s cubic-bezier(0.16,1,0.3,1) forwards; }
        .toast-exit  { animation: toastOut 0.3s cubic-bezier(0.4,0,1,1) forwards; }

        /* Modal animation */
        @keyframes modalOverlayIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes modalCardIn { from { opacity: 0; transform: scale(0.95) translateY(8px); } to { opacity: 1; transform: scale(1) translateY(0); } }
        .modal-overlay { animation: modalOverlayIn 0.2s ease forwards; }
        .modal-card { animation: modalCardIn 0.3s cubic-bezier(0.16,1,0.3,1) forwards; }
    </style>
</head>
<body class="bg-[#f8fafc] antialiased flex h-screen overflow-hidden text-slate-700">

    @php
        $user = auth()->user();
        $isAdmin = $user?->isAdmin();
        $isPemilik = $user?->isPemilik();
        $hasFullAccess = $user?->hasFullAccess();
    @endphp

    <!-- ═══ Desktop Sidebar ═══ -->
    <aside class="hidden lg:flex w-[260px] shrink-0 bg-[#0f172a] text-white flex-col h-full z-30">
        <!-- Logo -->
        <div class="h-16 flex items-center px-6 border-b border-white/[0.06]">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-500/90 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
                <div>
                    <div class="font-bold text-sm text-white leading-none">GO GALON</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">Manajemen Depot Air</div>
                </div>
            </div>
        </div>

        <!-- Nav Links -->
        <nav class="flex-1 px-3 pt-6 pb-4 space-y-0.5 overflow-y-auto">
            <p class="px-4 text-[10px] font-semibold text-slate-500 uppercase tracking-[0.1em] mb-2">Menu Utama</p>

            <a href="{{ route('sales.index') }}" class="sidebar-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>Sales</span>
            </a>
            <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>Pelanggan</span>
            </a>
            <a href="{{ route('supplies.index') }}" class="sidebar-link {{ request()->routeIs('supplies.*') ? 'active' : '' }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span>Supply</span>
            </a>

            @if($hasFullAccess)
                <a href="{{ route('costs.index') }}" class="sidebar-link {{ request()->routeIs('costs.*') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span>Cost</span>
                </a>
                <a href="{{ route('assets.index') }}" class="sidebar-link {{ request()->routeIs('assets.*') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span>Asset</span>
                </a>
                <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span>Report</span>
                </a>
                <a href="{{ route('histories.index') }}" class="sidebar-link {{ request()->routeIs('histories.*') ? 'active' : '' }}">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>History</span>
                </a>

                @if($isAdmin)
                    <div class="pt-5 mt-3 border-t border-white/[0.06]">
                        <div class="px-5 mb-2 mt-6">
                            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Administrasi</p>
                        </div>
                        <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                            <span>Kelola Kategori</span>
                        </a>
                        @if(auth()->user()->role == 'admin')
                            <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                <span>Kelola User</span>
                            </a>
                        @endif
                    </div>
                @endif
            @endif
        </nav>

        <!-- User Profile -->
        <div class="p-4 border-t border-white/[0.06]">
            <div class="flex items-center gap-3 px-2 mb-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-xs font-bold shrink-0">
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-[13px] font-semibold text-white truncate leading-tight">{{ $user->name ?? 'Admin' }}</p>
                    <p class="text-[11px] mt-0.5 {{ $isAdmin ? 'text-blue-400' : ($isPemilik ? 'text-emerald-400' : 'text-amber-400') }}">{{ $user->role_label ?? 'Admin' }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-[13px] font-medium text-slate-400 hover:text-white hover:bg-white/[0.06] transition-all duration-200 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- ═══ Mobile Sidebar Overlay ═══ -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/40 backdrop-blur-[2px] z-40 hidden lg:hidden transition-opacity" onclick="toggleSidebar()"></div>

    <!-- ═══ Mobile Sidebar ═══ -->
    <aside id="mobile-sidebar" class="fixed inset-y-0 left-0 w-72 bg-[#0f172a] text-white flex flex-col h-full z-50 lg:hidden overflow-y-auto">
        <div class="h-16 flex items-center justify-between px-6 border-b border-white/[0.06] shrink-0">
            <span class="font-bold text-sm">GO GALON</span>
            <button onclick="toggleSidebar()" class="text-slate-400 hover:text-white p-1 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <nav class="flex-1 px-3 py-5 space-y-0.5">
            <a href="{{ route('sales.index') }}" class="sidebar-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" onclick="toggleSidebar()">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>Sales</span>
            </a>
            <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" onclick="toggleSidebar()">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>Pelanggan</span>
            </a>
            <a href="{{ route('supplies.index') }}" class="sidebar-link {{ request()->routeIs('supplies.*') ? 'active' : '' }}" onclick="toggleSidebar()">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span>Supply</span>
            </a>
            @if($hasFullAccess)
                <a href="{{ route('costs.index') }}" class="sidebar-link {{ request()->routeIs('costs.*') ? 'active' : '' }}" onclick="toggleSidebar()">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span>Cost</span>
                </a>
                <a href="{{ route('assets.index') }}" class="sidebar-link {{ request()->routeIs('assets.*') ? 'active' : '' }}" onclick="toggleSidebar()">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span>Asset</span>
                </a>
                <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" onclick="toggleSidebar()">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span>Report</span>
                </a>
                <a href="{{ route('histories.index') }}" class="sidebar-link {{ request()->routeIs('histories.*') ? 'active' : '' }}" onclick="toggleSidebar()">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>History</span>
                </a>
                @if($isAdmin)
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}" onclick="toggleSidebar()">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span>Kelola User</span>
                    </a>
                @endif
            @endif
        </nav>
        <div class="p-4 border-t border-white/[0.06] shrink-0">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-[13px] font-medium text-slate-400 hover:text-white hover:bg-white/[0.06] transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- ═══ Main Wrapper ═══ -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">

        <!-- Top Header -->
        <header class="h-14 bg-white border-b border-slate-100 flex items-center justify-between px-4 lg:px-6 z-20 shrink-0">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-50 transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div class="hidden lg:flex items-center gap-2 text-sm">
                    <span class="text-slate-300">GO GALON</span>
                    <svg class="w-3.5 h-3.5 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span class="font-semibold text-slate-700">@yield('title')</span>
                </div>
                <div class="lg:hidden">
                    <span class="font-bold text-sm text-slate-800">@yield('title')</span>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="hidden sm:block text-right">
                    <p class="text-[11px] text-slate-400 leading-none">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd') }}</p>
                    <p class="text-xs font-semibold text-slate-600 mt-0.5 leading-none">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMM YYYY') }}</p>
                </div>
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-xs font-bold shadow-sm shadow-blue-200">
                        {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-xs font-semibold text-slate-700 leading-none">{{ $user->name ?? 'Admin' }}</p>
                        <p class="text-[11px] mt-0.5 leading-none {{ $isAdmin ? 'text-blue-500' : ($isPemilik ? 'text-emerald-500' : 'text-amber-500') }}">{{ $user->role_label ?? 'Admin' }}</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- ═══ Toast Notifications ═══ -->
        <div id="toast-container" class="fixed top-4 right-4 z-[60] space-y-2 pointer-events-none"></div>

        <!-- ═══ Page Content ═══ -->
        <main class="flex-1 overflow-y-auto">
            <div class="p-4 lg:p-8 max-w-screen-2xl mx-auto">
                @yield('content')
            </div>
        </main>

        <!-- ═══ Mobile Bottom Nav ═══ -->
        <nav class="lg:hidden bg-white border-t border-slate-100 flex justify-around shrink-0 z-20 safe-area-bottom">
            <a href="{{ route('sales.index') }}" class="flex-1 flex flex-col items-center py-2 gap-0.5 {{ request()->routeIs('sales.*') ? 'text-blue-600' : 'text-slate-400' }} transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span class="text-[10px] font-semibold">Sales</span>
            </a>
            <a href="{{ route('supplies.index') }}" class="flex-1 flex flex-col items-center py-2 gap-0.5 {{ request()->routeIs('supplies.*') ? 'text-blue-600' : 'text-slate-400' }} transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span class="text-[10px] font-semibold">Supply</span>
            </a>
            @if($hasFullAccess)
                <a href="{{ route('costs.index') }}" class="flex-1 flex flex-col items-center py-2 gap-0.5 {{ request()->routeIs('costs.*') ? 'text-blue-600' : 'text-slate-400' }} transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span class="text-[10px] font-semibold">Cost</span>
                </a>
                <a href="{{ route('reports.index') }}" class="flex-1 flex flex-col items-center py-2 gap-0.5 {{ request()->routeIs('reports.*') ? 'text-blue-600' : 'text-slate-400' }} transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span class="text-[10px] font-semibold">Report</span>
                </a>
            @endif
        </nav>
    </div>

    <!-- ═══ Global JS ═══ -->
    <script>
        function toggleSidebar() {
            document.getElementById('mobile-sidebar').classList.toggle('open');
            document.getElementById('sidebar-overlay').classList.toggle('hidden');
        }

        // Global Delete Confirmation using SweetAlert2
        function confirmDelete(event, form, message) {
            event.preventDefault();
            Swal.fire({
                heightAuto: false,
                title: 'Konfirmasi Hapus',
                text: message || "Apakah Anda yakin ingin menghapus data ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl border border-slate-100 shadow-xl',
                    title: 'text-lg text-slate-800 font-bold',
                    htmlContainer: 'text-sm text-slate-500',
                    confirmButton: 'rounded-xl text-sm font-semibold px-5 py-2.5 ml-3',
                    cancelButton: 'rounded-xl text-sm font-semibold px-5 py-2.5 bg-slate-100 text-slate-600 hover:bg-slate-200'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        // Toast system
        function showToast(type, title, message) {
            const container = document.getElementById('toast-container');
            const colors = {
                success: { bg: 'bg-emerald-50', ring: 'ring-emerald-100', icon: 'text-emerald-500', iconBg: 'bg-emerald-100' },
                error:   { bg: 'bg-red-50',     ring: 'ring-red-100',     icon: 'text-red-500',     iconBg: 'bg-red-100' },
                info:    { bg: 'bg-blue-50',     ring: 'ring-blue-100',    icon: 'text-blue-500',    iconBg: 'bg-blue-100' },
            };
            const c = colors[type] || colors.info;
            const icons = {
                success: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
                error:   '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>',
                info:    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            };

            const el = document.createElement('div');
            el.className = `toast-enter pointer-events-auto flex items-start gap-3 ${c.bg} ring-1 ${c.ring} rounded-2xl p-4 min-w-[320px] max-w-sm shadow-lg shadow-slate-200/50`;
            el.innerHTML = `
                <div class="w-8 h-8 rounded-xl ${c.iconBg} flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 ${c.icon}" fill="none" stroke="currentColor" viewBox="0 0 24 24">${icons[type] || icons.info}</svg>
                </div>
                <div class="flex-1 min-w-0 pt-0.5">
                    <p class="text-sm font-semibold text-slate-700">${title}</p>
                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">${message}</p>
                </div>
                <button onclick="dismissToast(this.parentElement)" class="text-slate-300 hover:text-slate-500 p-0.5 cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            `;
            container.appendChild(el);
            setTimeout(() => dismissToast(el), 4500);
        }

        function dismissToast(el) {
            if (!el || el.classList.contains('toast-exit')) return;
            el.classList.remove('toast-enter');
            el.classList.add('toast-exit');
            setTimeout(() => el.remove(), 300);
        }

        // Show flash messages on load
        @if(session('success'))
            showToast('success', 'Berhasil!', @json(session('success')));
        @endif
        @if(session('error'))
            showToast('error', 'Gagal!', @json(session('error')));
        @endif
    </script>
    @yield('scripts')
</body>
</html>
