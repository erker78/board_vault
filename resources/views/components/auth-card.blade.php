<div class="container py-5">
    <div class="row min-vh-100 align-items-center justify-content-center g-4">
        <div class="col-lg-5 d-none d-lg-block">
            <div class="auth-brand text-white">
                <div class="small text-uppercase fw-semibold opacity-75 mb-3">{{ __('ui.board_vault_admin') }}</div>
                <h1 class="display-6 fw-bold mb-3">{{ __('ui.dashboard_title') }}</h1>
                <p class="lead opacity-75 mb-0">{{ __('ui.dashboard_intro') }}</p>
            </div>
        </div>
        <div class="col-md-8 col-lg-5 col-xl-4">
            <div class="card auth-panel">
                <div class="card-body p-4 p-lg-5">
                    <div class="text-center mb-4">
                        {{ $logo }}
                    </div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</div>
