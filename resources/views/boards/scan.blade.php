<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3">
            <div>
                <h1 class="h3 mb-1 text-white">{{ __('ui.scan_title') }}</h1>
                <p class="mb-0 text-white-50">{{ __('ui.scan_description') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card admin-card">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h3 class="h5 mb-0">{{ __('ui.camera_scanner') }}</h3>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div id="qr-reader" class="border rounded overflow-hidden"></div>
                        <div class="small text-secondary mt-3">
                            {{ __('ui.manual_lookup_hint') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card admin-card mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h3 class="h5 mb-0">{{ __('ui.manual_lookup') }}</h3>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <form method="GET" action="{{ route('boards.lookup') }}" class="d-grid gap-3">
                            <div>
                                <label for="code" class="form-label fw-semibold">{{ __('ui.qr_value_or_board_code') }}</label>
                                <input id="code" name="code" type="text" class="form-control" placeholder="{{ __('ui.paste_board_uid_or_code') }}" required>
                            </div>
                            <button type="submit" class="btn btn-primary">{{ __('ui.open_board') }}</button>
                        </form>
                    </div>
                </div>

                <div class="card admin-card">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h3 class="h5 mb-0">{{ __('ui.after_scan') }}</h3>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div class="d-grid gap-2">
                            <button id="open-board-btn" type="button" class="btn btn-outline-secondary" disabled>{{ __('ui.open_scanned_board') }}</button>
                            <button id="open-qr-transaction-btn" type="button" class="btn btn-dark" disabled>{{ __('ui.create_qr_transaction') }}</button>
                        </div>
                        <div id="scan-result" class="small text-secondary mt-3">{{ __('ui.no_qr_result_yet') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let latestValue = null;
            const resultEl = document.getElementById('scan-result');
            const openBoardBtn = document.getElementById('open-board-btn');
            const openTxBtn = document.getElementById('open-qr-transaction-btn');

            function updateActions(value) {
                latestValue = value;
                resultEl.textContent = value ? `{{ __('ui.scanned_value', ['value' => '']) }}`.replace(':value', value) : `{{ __('ui.no_qr_result_yet') }}`;
                openBoardBtn.disabled = !value;
                openTxBtn.disabled = !value;
            }

            openBoardBtn.addEventListener('click', function () {
                if (!latestValue) return;
                window.location.href = `{{ route('boards.lookup') }}?code=${encodeURIComponent(latestValue)}`;
            });

            openTxBtn.addEventListener('click', function () {
                if (!latestValue) return;
                window.location.href = `{{ route('boards.lookup') }}?code=${encodeURIComponent(latestValue)}&next=transaction`;
            });

            const startScanner = () => {
                if (typeof Html5Qrcode === 'undefined') {
                    resultEl.textContent = `{{ __('ui.scanner_library_failed') }}`;
                    return;
                }

                const qrReader = new Html5Qrcode('qr-reader');
                qrReader.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: 220 },
                    (decodedText) => updateActions(decodedText),
                    () => {}
                ).catch(() => {
                    resultEl.textContent = `{{ __('ui.camera_unavailable') }}`;
                });
            };

            setTimeout(startScanner, 300);
        });
    </script>
</x-app-layout>
