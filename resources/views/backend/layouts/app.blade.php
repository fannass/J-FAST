<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->currentLocale()) }}" dir="{{ language_direction() }}" class="dark">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <link type="image/png" href="{{ asset('img/logo terbaru/newlogo(logoonly).png') }}" rel="icon">
        <link href="{{ asset('img/logo terbaru/newlogo(logoonly).png') }}" rel="apple-touch-icon" sizes="76x76">
        <meta name="keyword" content="{{ setting('meta_keyword') }}">
        <meta name="description" content="{{ setting('meta_description') }}">

        <!-- Shortcut Icon -->
        <link href="{{ asset('img/logo terbaru/newlogo(logoonly).png') }}" rel="shortcut icon">
        <link type="image/ico" href="{{ asset('img/logo terbaru/newlogo(logoonly).png') }}" rel="icon" />

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title') | {{ config('app.name') }}</title>

        <script src="{{ asset('vendor/jquery/jquery-3.6.4.min.js') }}"></script>

        @vite(['resources/sass/app-backend.scss', 'resources/js/app-backend.js'])

        <link href="https://fonts.googleapis.com/css?family=Ubuntu&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Noto+Sans+Bengali+UI&display=swap" rel="stylesheet" />
        <style>
            body {
                font-family: Ubuntu, "Noto Sans Bengali UI", Arial, Helvetica, sans-serif
            }
            
            /* J-FAST Brand Colors for Backend */
            :root {
                --jfast-primary: #2B6D59;
                --jfast-secondary: #3E8E72;
                --jfast-accent: #A0D9B1;
                --jfast-background-light: #F3F4F6;
                --jfast-text-dark: #1A3D2E;
            }
            
            /* Override blue colors in backend */
            .text-primary, .btn-primary {
                color: var(--jfast-primary) !important;
                background-color: var(--jfast-primary) !important;
                border-color: var(--jfast-primary) !important;
            }
            
            .btn-primary:hover {
                background-color: var(--jfast-secondary) !important;
                border-color: var(--jfast-secondary) !important;
            }
            
            .bg-primary {
                background-color: var(--jfast-primary) !important;
            }
            
            .border-primary {
                border-color: var(--jfast-primary) !important;
            }
        </style>

        @stack('after-styles')

        <x-google-analytics />

        @livewireStyles

    </head>

    <body>
        <!-- Sidebar -->
        @include('backend.includes.sidebar')
        <!-- /Sidebar -->

        <div class="wrapper d-flex flex-column min-vh-100">
          
          {{-- header --}}
          @include('backend.includes.header')
          
          <div class="body flex-grow-1">
                <div class="container-lg">

                    @include('flash::message')

                    <!-- Errors block -->
                    @include('backend.includes.errors')
                    <!-- / Errors block -->

                    <!-- Main content block -->
                    @yield('content')
                    <!-- / Main content block -->

                </div>
            </div>            

            {{-- Footer block --}}
            <x-backend.includes.footer />
        </div>

        <!-- Scripts -->
        @livewireScripts

        @stack('after-scripts')
        <!-- / Scripts -->

    </body>

</html>
