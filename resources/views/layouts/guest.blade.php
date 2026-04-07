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
        <style>
            body {
                font-family: "Segoe UI", "Noto Sans TC", system-ui, -apple-system, sans-serif;
                min-height: 100vh;
                background:
                    radial-gradient(circle at top left, rgba(42, 106, 143, 0.2), transparent 28%),
                    linear-gradient(135deg, #123450 0%, #1d5a7d 55%, #2e7aa5 100%);
            }

            .auth-shell {
                min-height: 100vh;
            }

            .auth-panel {
                border: 0;
                border-radius: 1.25rem;
                box-shadow: 0 20px 50px rgba(15, 23, 42, 0.22);
            }

            .auth-brand {
                max-width: 520px;
            }
        </style>
    </head>
    <body>
        <div class="auth-shell">
            {{ $slot }}
        </div>
    </body>
</html>
