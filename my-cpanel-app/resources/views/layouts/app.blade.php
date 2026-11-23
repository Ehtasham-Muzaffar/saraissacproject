<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $adminTitle = \App\Models\Setting::get('site_title', 'Sara & Issac') . ' — Store Administration';
            $customFavicon = \App\Models\Setting::get('site_favicon');
        @endphp
        <title>{{ $title ?? $adminTitle }}</title>

        <!-- Favicons -->
        @if($customFavicon)
            <link rel="icon" href="{{ $customFavicon }}">
            <link rel="shortcut icon" href="{{ $customFavicon }}">
            <link rel="apple-touch-icon" href="{{ $customFavicon }}">
        @else
            <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
            <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
            <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
            <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    </head>
    <body x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', sidebarOpen: true }" 
          x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))"
          :class="{ 'dark': darkMode }" 
          class="font-sans antialiased text-gray-900 dark:text-gray-100 bg-gray-100 dark:bg-gray-900 overflow-hidden">
        <div class="flex h-screen w-full">
            
            <!-- Sidebar -->
            <livewire:layout.sidebar />

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                <!-- Topbar -->
                <livewire:layout.topbar />

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                    @if (isset($header))
                        <header class="bg-white dark:bg-gray-800 shadow mb-6 rounded-lg">
                            <div class="py-4 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
