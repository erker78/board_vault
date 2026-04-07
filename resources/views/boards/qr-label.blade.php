<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $board->board_code }} {{ __('ui.board_qr_label') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .label-sheet {
            max-width: 420px;
            margin: 24px auto;
        }

        .label-card {
            border: 2px solid #1f2937;
            border-radius: 18px;
            background: #fff;
        }

        @media print {
            body {
                background: #fff;
            }

            .no-print {
                display: none !important;
            }

            .label-sheet {
                margin: 0;
                max-width: none;
            }
        }
    </style>
</head>
<body>
    <div class="label-sheet">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="{{ route('boards.show', $board) }}" class="btn btn-outline-secondary">{{ __('ui.back') }}</a>
            <button class="btn btn-dark" onclick="window.print()">{{ __('ui.print') }}</button>
        </div>

        <div class="label-card p-4 text-center">
            <div class="small text-uppercase text-secondary fw-semibold">{{ __('ui.board_qr_label') }}</div>
            <div class="h4 mt-2 mb-1">{{ $board->board_code }}</div>
            <div class="text-secondary mb-3">{{ optional($board->material)->name }}</div>
            <div id="print-qr" class="d-inline-flex align-items-center justify-content-center border rounded p-3 bg-white" data-qr-value="{{ $board->board_uid }}"></div>
            <div class="mt-3 fw-semibold">{{ $board->length_mm }} x {{ $board->width_mm }} x {{ $board->thickness_mm }} mm</div>
            <div class="mt-1 text-secondary">{{ __('ui.location') }}: {{ optional($board->location)->code ?: '-' }}</div>
            <div class="mt-3 small text-break">{{ $board->board_uid }}</div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const qrContainer = document.getElementById('print-qr');
            const value = qrContainer.dataset.qrValue;

            if (!value || typeof QRCode === 'undefined') {
                qrContainer.textContent = value || 'QR';
                return;
            }

            qrContainer.innerHTML = '';

            try {
                new QRCode(qrContainer, {
                    text: value,
                    width: 220,
                    height: 220,
                    correctLevel: QRCode.CorrectLevel.M,
                });
            } catch (error) {
                qrContainer.textContent = value;
            }
        });
    </script>
</body>
</html>
