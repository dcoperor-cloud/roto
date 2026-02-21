<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}?v=2">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #e5e7eb;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 40;
            display: flex;
            flex-direction: column;
        }

        .admin-sidebar .brand {
            padding: 24px 20px;
            border-bottom: 1px solid #e5e7eb;
            text-align: center;
        }

        .admin-sidebar .brand img {
            height: 60px;
            width: auto;
            margin: 0 auto 8px;
        }

        .admin-sidebar .brand h1 {
            color: #d32f2f;
            font-size: 26px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
        }

        .admin-sidebar .brand p {
            color: #888;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 4px 0 0;
        }

        .admin-sidebar nav {
            flex: 1;
            padding: 16px 12px;
        }

        .admin-sidebar nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            color: #4b5563;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 2px;
        }

        .admin-sidebar nav a:hover {
            background: #fef2f2;
            color: #d32f2f;
        }

        .admin-sidebar nav a.active {
            background: #d32f2f;
            color: #fff;
            font-weight: 600;
        }

        .admin-sidebar nav a.active svg {
            color: #fff;
        }

        .admin-sidebar nav a svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            color: #9ca3af;
        }

        .admin-sidebar nav a:hover svg {
            color: #d32f2f;
        }

        .admin-sidebar .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid #e5e7eb;
        }

        .admin-main {
            margin-left: 260px;
            min-height: 100vh;
            background: #f3f4f6;
        }

        .admin-topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-topbar .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-content {
            padding: 32px;
        }
    </style>
</head>

<body class="font-sans antialiased" x-data="{ showLogoutModal: false }">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="brand">
            <img src="{{ asset('admin/images/logo/logo.png') }}" alt="ROTO Logo">
            <p>Quality is our Speciality</p>
        </div>

        <nav>
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z" />
                </svg>
                Dashboard
            </a>

            {{-- Banners --}}
            <a href="{{ route('admin.banners') }}" class="{{ request()->routeIs('admin.banners') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Banners
            </a>

            {{-- Products --}}
            <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                Products
            </a>

            {{-- Certifications --}}
            <a href="{{ route('admin.certifications') }}"
                class="{{ request()->routeIs('admin.certifications') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                </svg>
                Certifications
            </a>

            {{-- Clientele --}}
            <a href="{{ route('admin.clientele') }}"
                class="{{ request()->routeIs('admin.clientele') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Clientele
            </a>

            {{-- News & Events --}}
            <a href="{{ route('admin.news-events') }}"
                class="{{ request()->routeIs('admin.news-events') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                News & Events
            </a>

            {{-- Profile --}}
            <a href="{{ route('admin.profile') }}" class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Profile
            </a>
        </nav>

        {{-- Logout --}}
        <div class="sidebar-footer">
            <a href="#" @click.prevent="showLogoutModal = true"
                style="display: flex; align-items: center; gap: 12px; padding: 10px 16px; border-radius: 10px; font-size: 14px; font-weight: 500; color: #4b5563; text-decoration: none; transition: all 0.2s ease;"
                onmouseover="this.style.background='#fef2f2'; this.style.color='#d32f2f'"
                onmouseout="this.style.background=''; this.style.color='#4b5563'">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    style="width: 20px; height: 20px; color: #9ca3af;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="admin-main">
        <div class="admin-topbar">
            <div>
                @isset($header)
                    <h2 style="font-size: 20px; font-weight: 700; color: #1f2937; margin: 0;">{{ $header }}</h2>
                @endisset
            </div>
            <div class="user-info">
                <span style="font-size: 14px; color: #6b7280;">{{ Auth::user()->name ?? 'Admin' }}</span>
                <button @click="showLogoutModal = true"
                    style="width: 36px; height: 36px; background: #d32f2f; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 14px; border: none; cursor: pointer; transition: transform 0.2s ease;"
                    onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </button>
            </div>
        </div>

        <div class="admin-content">
            {{ $slot }}
        </div>
    </div>

    {{-- Logout Confirmation Modal --}}
    <div x-show="showLogoutModal" x-cloak style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999;"
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        {{-- Backdrop --}}
        <div @click="showLogoutModal = false"
            style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5);"></div>

        {{-- Modal Box - centered with transform --}}
        <div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #fff; border-radius: 16px; padding: 32px; width: 400px; max-width: 90%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.15); z-index: 10000;"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 transform scale-95"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-95">

            {{-- Icon --}}
            <div
                style="width: 56px; height: 56px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                <svg fill="none" viewBox="0 0 24 24" stroke="#d32f2f" style="width: 28px; height: 28px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </div>

            <h3 style="font-size: 18px; font-weight: 700; color: #1f2937; margin: 0 0 8px;">Logout</h3>
            <p style="font-size: 14px; color: #6b7280; margin: 0 0 24px;">Are you sure you want to logout?</p>

            <div style="display: flex; gap: 12px; justify-content: center;">
                {{-- No Button --}}
                <button @click="showLogoutModal = false"
                    style="padding: 10px 32px; border-radius: 10px; font-size: 14px; font-weight: 600; background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; cursor: pointer; transition: all 0.2s ease;"
                    onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                    No
                </button>

                {{-- Yes Button --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        style="padding: 10px 32px; border-radius: 10px; font-size: 14px; font-weight: 600; background: #d32f2f; color: #fff; border: none; cursor: pointer; transition: all 0.2s ease;"
                        onmouseover="this.style.background='#b71c1c'" onmouseout="this.style.background='#d32f2f'">
                        Yes
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>