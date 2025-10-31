<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->currentLocale()) }}" dir="{{ language_direction() }}" class="dark">

    <head>
        <meta charset="utf-8" />
        <link href="{{ asset('img/logo terbaru/newlogo(logoonly).png') }}" rel="apple-touch-icon" sizes="76x76">
        <link type="image/png" href="{{ asset('img/logo terbaru/newlogo(logoonly).png') }}" rel="icon">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
        <title>@yield('title') | {{ config('app.name') }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="{{ setting('meta_description') }}">
        <meta name="keyword" content="{{ setting('meta_keyword') }}">
        @include('frontend.includes.meta')

        <!-- Shortcut Icon -->
        <link href="{{ asset('img/logo terbaru/newlogo(logoonly).png') }}" rel="shortcut icon">
        <link type="image/ico" href="{{ asset('img/logo terbaru/newlogo(logoonly).png') }}" rel="icon" />

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @vite(['resources/css/app-frontend.css', 'resources/js/app-frontend.js'])
        <link rel="stylesheet" href="{{ asset('css/jfast-force.css') }}?v={{ hash_file('md5', public_path('css/jfast-force.css')) }}">

        <!-- Botman Widget -->
        <!-- Dihapus, kembali ke sistem chatbot custom -->

        @livewireStyles

        @stack('after-styles')

        <x-google-analytics />

        <style>
            html, body {
                margin: 0 !important;
                padding: 0 !important;
            }
            
            /* J-FAST Brand Colors - Force Override */
            :root {
                --jfast-primary: #2B6D59;
                --jfast-secondary: #3E8E72;
                --jfast-accent: #A0D9B1;
                /* neutral light background to avoid color clash with primary green */
                --jfast-background-light: #F3F4F6;
                --jfast-text-dark: #1A3D2E;
            }
            
            /* Override ALL blue colors to J-FAST green */
            .text-blue-500, .text-blue-600, .text-blue-700, .text-blue-800 {
                color: var(--jfast-primary) !important;
            }
            
            .bg-blue-500, .bg-blue-600, .bg-blue-700, .bg-blue-800 {
                background-color: var(--jfast-primary) !important;
            }
            
            .bg-blue-100 {
                background-color: var(--jfast-background-light) !important;
            }
            
            .border-blue-500, .border-blue-600, .border-blue-700, .border-blue-800 {
                border-color: var(--jfast-primary) !important;
            }
            
            .hover\:bg-blue-500:hover, .hover\:bg-blue-600:hover {
                background-color: var(--jfast-secondary) !important;
            }
            
            .hover\:text-blue-500:hover, .hover\:text-blue-600:hover {
                color: var(--jfast-secondary) !important;
            }
            
            /* Navigation active states */
            .nav-active, .active {
                color: var(--jfast-primary) !important;
                border-color: var(--jfast-primary) !important;
            }
            
            /* Universal blue override */
            [class*="text-blue"] {
                color: var(--jfast-primary) !important;
            }
            
            [class*="bg-blue"]:not(.bg-blue-100) {
                background-color: var(--jfast-primary) !important;
            }
            
            [class*="border-blue"] {
                border-color: var(--jfast-primary) !important;
            }
            
            /* Specific overrides for common elements */
            a[href*="maps"] {
                color: var(--jfast-primary) !important;
            }
            
            button[class*="blue"], .btn-primary {
                background-color: var(--jfast-primary) !important;
                border-color: var(--jfast-primary) !important;
            }
            
            button[class*="blue"]:hover, .btn-primary:hover {
                background-color: var(--jfast-secondary) !important;
                border-color: var(--jfast-secondary) !important;
            }
            
            /* Force all indigo colors to green */
            [class*="indigo"] {
                color: var(--jfast-primary) !important;
            }
            
            [class*="bg-indigo"] {
                background-color: var(--jfast-primary) !important;
            }
            
            [class*="border-indigo"] {
                border-color: var(--jfast-primary) !important;
            }
            
            .border-indigo-400, .border-indigo-600, .border-indigo-700, .border-indigo-300 {
                border-color: var(--jfast-primary) !important;
            }
            
            .text-indigo-700, .text-indigo-800, .text-indigo-300 {
                color: var(--jfast-primary) !important;
            }
            
            .bg-indigo-50, .bg-indigo-100 {
                background-color: var(--jfast-background-light) !important;
            }
            

        </style>
    </head>

    <body>

        @include('frontend.includes.header')

        <main class="bg-white">
            @yield('content')
        </main>

        @include('frontend.includes.footer')

        <!-- Scripts -->
        @livewireScripts
        @stack('after-scripts')
        @stack('scripts')
        <script src="{{ asset('js/custom-chatbot.js') }}"></script>

        
    </body>

</html>
