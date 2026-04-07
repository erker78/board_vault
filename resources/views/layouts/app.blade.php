<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('ui.app_name') }}</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
        <script src="{{ mix('js/app.js') }}" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
        <style>
            body {
                font-family: "Segoe UI", "Noto Sans TC", system-ui, -apple-system, sans-serif;
                background: #f4f7fb;
                color: #1f2937;
            }

            .admin-shell {
                min-height: 100vh;
            }

            .admin-topbar {
                background: linear-gradient(135deg, #153c5a 0%, #235a7b 100%);
            }

            .admin-card {
                border: 0;
                border-radius: 1rem;
                box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            }

            .admin-page-header {
                border-bottom: 1px solid rgba(255, 255, 255, 0.18);
                background: linear-gradient(135deg, #173f62 0%, #2a6a8f 100%);
                color: #fff;
            }

            .admin-table thead th {
                background: #eef3f8;
                color: #526173;
                font-size: 0.75rem;
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }

            .admin-filter {
                background: #f8fbff;
                border: 1px solid #e2e8f0;
                border-radius: 0.9rem;
            }

            .badge-soft-success {
                background: #dcfce7;
                color: #166534;
            }

            .badge-soft-secondary {
                background: #e5e7eb;
                color: #374151;
            }

            .badge-soft-warning {
                background: #fef3c7;
                color: #92400e;
            }

            .badge-soft-danger {
                background: #fee2e2;
                color: #991b1b;
            }
        </style>
    </head>
    <body>
        <div class="admin-shell">
            @include('layouts.navigation')

            <header class="admin-page-header py-4">
                <div class="container">
                    {{ $header }}
                </div>
            </header>

            <main class="py-4">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
