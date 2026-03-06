<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Css -->
    <link href="{{ asset('bootstrap/font/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <!-- Tambahan CSS untuk loading -->
    <style>
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            z-index: 9999;
        }
        .loading-spinner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">
    <!-- Loading Overlay -->
    <div class="loading-overlay">
        <div class="loading-spinner">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <a href="/" class="text-decoration-none">
                    <x-application-logo class="fill-current" style="width: 5.314em" />
                    <h4 class="mt-2 text-dark">InvenBar</h4>
                </a>
            </div>
            <div class="card shadow-lg rounded-4">
                <div class="card-body p-4">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    
    <!-- Prevent form auto-submission -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Disable form auto-completion
        const loginForm = document.querySelector('form');
        if (loginForm) {
            loginForm.setAttribute('autocomplete', 'off');
            
            // Prevent auto-submission
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Show loading overlay
                document.querySelector('.loading-overlay').style.display = 'block';
                
                // Delay form submission
                setTimeout(() => {
                    this.submit();
                }, 500);
            });
            
            // Clear form fields on page load
            const formInputs = loginForm.querySelectorAll('input:not([type="hidden"])');
            formInputs.forEach(input => {
                input.value = '';
                
                // Prevent browser auto-fill
                input.addEventListener('focus', function() {
                    this.setAttribute('autocomplete', 'off');
                });
            });
        }
    });
    </script>
</body>

</html>
