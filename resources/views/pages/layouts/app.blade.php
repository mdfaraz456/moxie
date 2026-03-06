<!DOCTYPE html>
<html lang="en" dir="ltr" data-startbar="light" data-bs-theme="light">

<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Partner Dashboard') | CRM Dashboard</title>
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
    <link href="{{ asset('assets/admin/css/crm-theme.css') }}?v={{ time() }}" rel="stylesheet" type="text/css" />
    
    <!-- Line Awesome CDN for guaranteed support -->
    <link rel="stylesheet" href="https://maxst.icons8.com/foundation/icons8-fonts/line-awesome/1.3.0/css/line-awesome.min.css">
    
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
        .shadow-primary { box-shadow: 0 4px 6px -1px {{ $primaryColor }}33, 0 2px 4px -1px {{ $primaryColor }}1a !important; }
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

    @include('pages.partials.header')
    @include('pages.partials.sidebar')

    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid" id="ajax-content-inner">
                @yield('content')
            </div>
            @include('admin.partials.footer')
        </div>
    </div>
    
    @include('admin.partials.global-actions')
    @stack('modals')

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
            hidePreloader();
        });

        // Safety timeout (3 seconds)
        setTimeout(hidePreloader, 3000);

        function hidePreloader() {
            const $preloader = $('#preloader');
            if ($preloader.length) {
                $preloader.addClass('fade-out');
                setTimeout(function() { 
                    $preloader.hide().remove(); 
                    // Emergency UI Unblock: Force body to be interactive
                    $('body').removeClass('page-is-loading').css('pointer-events', 'auto');
                    $('#ajax-content-inner').removeClass('page-loading-out').addClass('page-ready');
                }, 500);
            }
        }

        // --- EMERGENCY GLOBAL UNBLOCKER ---
        // Runs after 1.5s to ensure user can ALWAYS click the dashboard
        setTimeout(function() {
            $('#preloader').hide().remove();
            $('body').removeClass('page-is-loading').css('pointer-events', 'auto');
            $('#ajax-content-inner').removeClass('page-loading-out').addClass('page-ready');
            $('.modal-backdrop').remove(); // Clean any stuck backdrops
        }, 3500);
    </script>

    @stack('scripts')
</body>
</html>
