
@extends('app')

@section('content')

<style>
    .btn-custom-dark {
        background-color: #112A53;
        color: white !important;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-custom-dark:hover {
        background-color: #1a3f7a;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(17, 42, 83, 0.3);
    }

    .payment-card {
        border-radius: 24px;
        background: white;
        border: none;
    }

    .qr-container {
        border-radius: 20px;
        background-color: #f8f9fa;
        border: 1px solid #eee;
        min-height: 270px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .qr-container img {
        width: 250px;
        height: 250px;
        object-fit: contain;
    }

    .amount-display {
        background: #f0f4f8;
        border-radius: 15px;
        padding: 15px;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 text-center">

            <div class="card payment-card shadow-lg p-4">

                <h4 class="fw-bold text-uppercase mb-2">
                    ABA PayWay Sandbox
                </h4>

                <p class="text-muted small mb-1">
                    {{ $description ?? 'Complete your payment' }}
                </p>

                <p class="text-muted small mb-3">
                    Order #{{ $order_id }}
                    | Tran ID: <strong>{{ $tran_id }}</strong>
                </p>

                {{-- TOTAL AMOUNT --}}
                <div class="amount-display mb-4">
                    <div class="small text-muted text-uppercase fw-semibold">
                        Total to Pay
                    </div>

                    <h2 class="text-primary fw-bold mb-0">
                        ${{ number_format((float) $amount, 2) }}
                    </h2>
                </div>

                {{-- ABA QR CODE --}}
                <div class="mb-4">

                    <h5 class="fw-bold mb-3">
                        Scan to Pay
                    </h5>

                    <div class="qr-container p-3">

                        {{-- QR IMAGE --}}
                        @if(!empty($qrImage))

                            <img
                                src="{{ $qrImage }}"
                                alt="ABA KHQR Code"
                            >

                        {{-- CHECKOUT QR URL --}}
                        @elseif(!empty($checkoutQrUrl))

                            <iframe
                                src="{{ $checkoutQrUrl }}"
                                title="ABA PayWay QR Checkout"
                                style="width: 250px; height: 280px; border: none;"
                            ></iframe>

                        {{-- QR STRING --}}
                        @elseif(!empty($qrString))

                            <div>
                                <p class="text-muted small mb-2">
                                    QR data received from ABA PayWay.
                                </p>

                                <button
                                    type="button"
                                    class="btn btn-outline-primary btn-sm"
                                    onclick="copyQrString()"
                                >
                                    Copy QR String
                                </button>

                                <textarea
                                    id="qrString"
                                    class="form-control mt-2"
                                    rows="3"
                                    readonly
                                >{{ $qrString }}</textarea>
                            </div>

                        @else

                            <div class="text-danger">
                                <i class="bi bi-exclamation-circle fs-2"></i>
                                <p class="mb-0 mt-2">
                                    QR Code is not available.
                                </p>
                            </div>

                        @endif

                    </div>

                    <p class="text-muted small mt-3 mb-0">
                        Open your ABA Mobile App and scan the QR code.
                    </p>

                </div>

                {{-- OPEN ABA APP --}}
                @if(!empty($abaDeepLink))
                    <a
                        href="{{ $abaDeepLink }}"
                        class="btn btn-custom-dark w-100 py-3 rounded-pill fw-bold mb-3"
                    >
                        OPEN ABA PAY
                    </a>
                @endif

                {{-- CANCEL ORDER --}}
                <form
                    action="{{ route('order.cancel', $order_id) }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to cancel this order?');"
                >
                    @csrf

                    <button
                        type="submit"
                        class="btn btn-outline-danger w-100 rounded-pill py-2 fw-semibold"
                    >
                        Cancel Order & Go Back
                    </button>
                </form>

                <p class="text-muted small mt-3 mb-0">
                    This is an ABA PayWay Sandbox transaction.
                </p>

            </div>
        </div>
    </div>
</div>

<script>
    function copyQrString() {
        const qrString = document.getElementById('qrString');

        if (!qrString) {
            return;
        }

        navigator.clipboard.writeText(qrString.value)
            .then(() => {
                alert('QR String copied successfully.');
            })
            .catch(() => {
                qrString.select();
                document.execCommand('copy');
                alert('QR String copied.');
            });
    }
</script>

@endsection
