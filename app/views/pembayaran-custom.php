<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journey Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f4f7f6;
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .checkout-container {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .checkout-header {
            background: #1a1a1a;
            color: #ffc107;
            padding: 25px 20px;
            text-align: center;
        }

        .amount-box {
            padding: 20px;
            text-align: center;
            background: #fafafa;
            border-bottom: 1px solid #eaeaea;
        }

        /* Modifikasi Accordion ala Xendit */
        .accordion-button:not(.collapsed) {
            background-color: #f8f9fa;
            color: #000;
            box-shadow: none;
            font-weight: bold;
        }

        .accordion-button:focus {
            box-shadow: none;
        }

        .list-group-item {
            cursor: pointer;
            transition: all 0.2s;
        }

        .list-group-item:hover {
            background-color: #f8f9fa;
        }

        .va-box {
            background-color: #eef2f5;
            border: 1px solid #ced4da;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="checkout-container">

            <div class="checkout-header">
                <h4 class="mb-0 fw-bold"><i class="bi bi-lightning-charge-fill me-2"></i>Journey Checkout</h4>
            </div>

            <div class="amount-box">
                <p class="text-muted mb-1 fs-6">Total Pembayaran</p>
                <h1 class="fw-bold text-dark mb-0">Rp <?php echo number_format($amount, 0, ',', '.'); ?></h1>
                
                <p>Order ID: <?php echo htmlspecialchars($ext_id_bri); ?></p>

            <div class="accordion accordion-flush" id="paymentMethods">

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#bankTransfer">
                            <i class="bi bi-bank me-2 text-primary"></i> Transfer Bank (Virtual Account)
                        </button>
                    </h2>
                    <div id="bankTransfer" class="accordion-collapse collapse show" data-bs-parent="#paymentMethods">
                        <div class="accordion-body p-0">
                            <div class="list-group list-group-flush">

                                <label
                                    class="list-group-item d-flex gap-3 align-items-center p-3 border-0 border-bottom">
                                    <input class="form-check-input flex-shrink-0 fs-5" type="radio" name="bankSelect"
                                        checked>
                                    <span class="pt-1 form-checked-content">
                                        <strong class="d-block text-dark">Bank BRI</strong>
                                        <span class="d-block text-muted small">Bayar dari aplikasi BRImo atau ATM
                                            BRI</span>
                                    </span>
                                </label>

                                <div class="p-3">
                                    <div class="va-box shadow-sm">
                                        <p class="mb-1 text-muted small">Nomor Virtual Account BRI Anda</p>

                                        <h3 class="fw-bold text-primary tracking-wide mb-3">
                                            <?php echo $va_bri_number; ?></h3>
                                            
                                        <button class="btn btn-sm btn-outline-dark rounded-pill fw-bold"
                                            onclick="navigator.clipboard.writeText('<?php echo $va_bri_number; ?>'); alert('Nomor VA BRI disalin!');">
                                            <i class="bi bi-clipboard me-1"></i> Salin Nomor VA
                                        </button>

                                        <div class="alert alert-warning border-0 text-start small mb-3">
                                            <i class="bi bi-info-circle-fill me-1"></i> <strong>Mode Pengujian:</strong>
                                            Klik tombol hijau di bawah ini untuk mensimulasikan transfer VA BRI
                                            berhasil.
                                        </div>

                                        <div class="d-grid">
                                            <a href="/umkm/task/simulate?ext_id=<?php echo urlencode($ext_id_bri); ?>&amount=<?php echo $amount; ?>"
                                                class="btn btn-success fw-bold py-2">
                                                <i class="bi bi-check-circle-fill me-2"></i>Simulasikan Bayar BRI
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <label
                                    class="list-group-item d-flex gap-3 align-items-center p-3 border-0 border-bottom opacity-50">
                                    <input class="form-check-input flex-shrink-0 fs-5" type="radio" name="bankSelect"
                                        disabled>
                                    <span class="pt-1 form-checked-content">
                                        <strong class="d-block text-dark">Bank Mandiri</strong>
                                        <span class="d-block text-muted small">Sedang dalam perbaikan</span>
                                    </span>
                                </label>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#eWallet">
                            <i class="bi bi-wallet2 me-2 text-info"></i> E-Wallet
                        </button>
                    </h2>
                    <div id="eWallet" class="accordion-collapse collapse" data-bs-parent="#paymentMethods">
                        <div class="accordion-body p-4 text-muted text-center small">
                            Metode OVO, DANA, dan GoPay akan tersedia segera.
                        </div>
                    </div>
                </div>

            </div>

            <div class="p-3 bg-light text-center border-top">
                <a href="/umkm/task/validasi" class="text-decoration-none text-danger small fw-bold">
                    <i class="bi bi-x-circle me-1"></i> Batalkan Pembayaran
                </a>
            </div>
        </div>
    </div>

</body>

</html>