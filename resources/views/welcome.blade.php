<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('ui.app_name') }}</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                font-family: "Segoe UI", "Noto Sans TC", system-ui, -apple-system, sans-serif;
                min-height: 100vh;
                background:
                    radial-gradient(circle at top left, rgba(56, 189, 248, 0.18), transparent 24%),
                    radial-gradient(circle at bottom right, rgba(14, 165, 233, 0.15), transparent 28%),
                    linear-gradient(135deg, #102c45 0%, #174869 48%, #245f87 100%);
            }

            .landing-hero {
                min-height: 100vh;
            }

            .glass-card {
                background: rgba(255, 255, 255, 0.12);
                border: 1px solid rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(16px);
                box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);
            }

            .feature-card {
                background: rgba(255, 255, 255, 0.08);
                border: 1px solid rgba(255, 255, 255, 0.12);
                border-radius: 1rem;
            }
        </style>
    </head>
    <body class="text-white">
        <div class="container landing-hero d-flex align-items-center py-5">
            <div class="row align-items-center g-5 w-100">
                <div class="col-lg-7">
                    <div class="small text-uppercase fw-semibold opacity-75 mb-3">{{ __('ui.board_vault_admin') }}</div>
                    <h1 class="display-4 fw-bold mb-3">{{ __('ui.dashboard_title') }}</h1>
                    <p class="lead opacity-75 mb-4">{{ __('ui.dashboard_intro') }}</p>

                    <div class="d-flex flex-wrap gap-3 mb-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-light btn-lg px-4">{{ __('ui.dashboard') }}</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light btn-lg px-4">{{ __('Log in') }}</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">{{ __('Register') }}</a>
                            @endif
                        @endauth
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="feature-card p-3 h-100">
                                <div class="fw-semibold mb-2">{{ __('ui.materials') }}</div>
                                <div class="small opacity-75">{{ __('ui.workflow_step_1') }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-card p-3 h-100">
                                <div class="fw-semibold mb-2">{{ __('ui.boards') }}</div>
                                <div class="small opacity-75">{{ __('ui.workflow_step_2') }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-card p-3 h-100">
                                <div class="fw-semibold mb-2">{{ __('ui.transactions') }}</div>
                                <div class="small opacity-75">{{ __('ui.workflow_step_3') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="glass-card rounded-4 p-4 p-lg-5">
                        <div class="small text-uppercase fw-semibold opacity-75 mb-3">{{ __('ui.workflow') }}</div>
                        <h2 class="h3 fw-bold mb-4">{{ __('ui.board_inventory_management') }}</h2>

                        <div class="d-grid gap-3">
                            <div class="feature-card p-3">
                                <div class="fw-semibold mb-1">01</div>
                                <div class="small opacity-75">{{ __('ui.workflow_step_1') }}</div>
                            </div>
                            <div class="feature-card p-3">
                                <div class="fw-semibold mb-1">02</div>
                                <div class="small opacity-75">{{ __('ui.workflow_step_2') }}</div>
                            </div>
                            <div class="feature-card p-3">
                                <div class="fw-semibold mb-1">03</div>
                                <div class="small opacity-75">{{ __('ui.workflow_step_3') }}</div>
                            </div>
                        </div>

                        <div class="mt-4 small opacity-75">
                            Laravel v{{ Illuminate\Foundation\Application::VERSION }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
