<!DOCTYPE html>
<html lang="en" dir="ltr" data-startbar="light" data-bs-theme="light">

<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Admin') | CRM DASHBOARD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">



    <link href="{{ asset('assets/admin/css/bootstrap.min.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/admin/css/icons.min.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/admin/css/animate.min.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/admin/css/toastr.min.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/admin/css/app.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/admin/css/inter.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/admin/css/custom-smooth.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/admin/css/investefy-parity.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    
    <!-- Line Awesome CDN for guaranteed support -->
    <link rel="stylesheet" href="https://maxst.icons8.com/foundation/icons8-fonts/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    @php
        $primaryColor = '#FF5A00';
        $primaryRgb = '255, 90, 0';
    @endphp
    <style>
        :root {
            --bs-primary: {{ $primaryColor }};
            --bs-primary-rgb: {{ $primaryRgb }};
        }
        .btn-primary {
            background-color: var(--bs-primary) !important;
            border-color: var(--bs-primary) !important;
        }
        .text-primary { color: var(--bs-primary) !important; }
        .bg-primary { background-color: var(--bs-primary) !important; }
        .border-primary { border-color: var(--bs-primary) !important; }
        .bg-soft-primary { background-color: rgba({{ $primaryRgb }}, 0.1) !important; }
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #fff;
            z-index: 99999;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 0.5s ease;
        }
        #preloader.fade-out {
            opacity: 0;
            pointer-events: none;
        }
        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba({{ $primaryRgb }}, 0.1);
            border-left-color: var(--bs-primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .startbar-menu .nav-link.active {
            background-color: rgba({{ $primaryRgb }}, 0.1) !important;
            color: var(--bs-primary) !important;
            font-weight: 700 !important;
            border-radius: 8px !important;
            margin: 0 10px !important;
            padding-left: 15px !important;
        }
        .startbar-menu .nav-link:hover {
            color: var(--bs-primary) !important;
        }
    </style>

    @stack('styles')
    
    <script>
        (function() {
            try {
                function getThemeFromCookie() {
                    const cookieString = document.cookie;
                    if (!cookieString) return 'light';
                    const cookies = cookieString.split(';');
                    for (let i = 0; i < cookies.length; i++) {
                        let cookie = cookies[i].trim();
                        if (cookie.startsWith('theme=')) {
                            return cookie.substring('theme='.length, cookie.length);
                        }
                    }
                    return 'light';
                }
                const savedTheme = getThemeFromCookie();
                document.documentElement.setAttribute('data-bs-theme', savedTheme);
            } catch (e) {
                document.documentElement.setAttribute('data-bs-theme', 'light');
            }
        })();
    </script>
</head>

<body>
    <div id="top-progress-bar"></div>
    <div id="preloader"><div class="spinner"></div></div>

    @include('admin.partials.header')
    @include('admin.partials.sidebar')

    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid" id="ajax-content-inner">
                @yield('content')
            </div>
            @include('admin.partials.footer')
        </div>
    </div>
    
    @include('admin.partials.global-actions')

    <script src="{{ asset('assets/admin/js/jquery-3.6.0.js') }}"></script>
    <script src="{{ asset('assets/admin/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/app.js') }}"></script>

    <script>
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });
        
        // Preloader handle
        $(window).on('load', function() {
            $('#preloader').addClass('fade-out');
            setTimeout(function() { $('#preloader').remove(); }, 500);
        });
    </script>

    @stack('scripts')
</body>
</html>
