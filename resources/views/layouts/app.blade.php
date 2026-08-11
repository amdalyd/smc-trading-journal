<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SMC Trading Journal') }} - @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen">
        @include('layouts.navigation')
        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">{{ $header }}</div>
            </header>
        @elseif (View::hasSection('header'))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">@yield('header')</div>
            </header>
        @endif
        <main>{{ $slot ?? '' }}@yield('content')</main>
        
        <!-- Toast Notifications -->
        @if (session('success'))
            <x-toast type="success" :message="session('success')" :duration="4000" />
        @endif
        
        @if (session('error'))
            <x-toast type="error" :message="session('error')" :duration="4000" />
        @endif
        
        @if (session('warning'))
            <x-toast type="warning" :message="session('warning')" :duration="4000" />
        @endif
        
        @if (session('info'))
            <x-toast type="info" :message="session('info')" :duration="4000" />
        @endif
    </div>
    @livewireScripts
    @stack('scripts')
</body>
</html>