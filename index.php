<?php
require_once 'config.php';

$error = '';
$success = '';

if(isset($_SESSION['payment_error'])) {
    $error = $_SESSION['payment_error'];
    unset($_SESSION['payment_error']);
}

if(isset($_SESSION['payment_success'])) {
    $success = $_SESSION['payment_success'];
    unset($_SESSION['payment_success']);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayTR Ödeme Paneli | Güvenli Ödeme</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0f172a;
            --accent-color: #3b82f6;
            --accent-hover: #2563eb;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --error-color: #ef4444;
            --success-color: #10b981;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -1px rgb(0 0 0 / 0.06);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -2px rgb(0 0 0 / 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background-image: 
                radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(59, 130, 246, 0.1) 0px, transparent 50%);
        }

        .payment-card {
            background: var(--card-bg);
            border-radius: 24px;
            box-shadow: var(--shadow-lg);
            width: 100%;
            max-width: 480px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.5);
        }

        .card-header {
            padding: 32px 32px 24px;
            text-align: center;
            background: linear-gradient(to bottom, #ffffff, #f8fafc);
            border-bottom: 1px solid var(--border-color);
        }

        .logo-area {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            background: #eff6ff;
            border-radius: 16px;
            margin-bottom: 16px;
            color: var(--accent-color);
            font-size: 28px;
        }

        .card-header h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 8px;
            letter-spacing: -0.025em;
        }

        .card-header p {
            color: var(--text-secondary);
            font-size: 15px;
            line-height: 1.5;
        }

        .card-body {
            padding: 32px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-main);
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 15px;
            color: var(--text-main);
            transition: all 0.2s ease;
            background: #fff;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            pointer-events: none;
        }

        .has-icon {
            padding-left: 44px;
        }

        .input-suffix {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 14px;
            font-weight: 500;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--accent-color);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 24px;
            color: var(--text-secondary);
            font-size: 13px;
        }

        .secure-badge svg {
            width: 14px;
            height: 14px;
            color: var(--success-color);
        }

        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            line-height: 1.5;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fee2e2;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #d1fae5;
        }

        /* Spinner */
        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 0.8s linear infinite;
            display: none;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-loading .spinner {
            display: block;
        }
        
        .btn-loading .btn-text {
            display: none;
        }

        @media (max-width: 640px) {
            body { padding: 16px; }
            .card-header { padding: 24px 24px 16px; }
            .card-body { padding: 24px; }
        }
    </style>
</head>
<body>

    <div class="payment-card">
        <div class="card-header">
            <div class="logo-area">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" class="feather"><path d="M7 17a5 5 0 0 1-5-5V2h5a5 5 0 0 1 5 5v10z" fill="currentColor" fill-opacity="0.2"/><path d="M12 17a5 5 0 0 0 5-5V2h-5a5 5 0 0 0-5 5v10z" fill="currentColor"/><path d="M2 12a10 10 0 0 0 10 10h10V12h-10a10 10 0 0 0-10 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <h1>Ödeme Detayları</h1>
            <p>Güvenli ödeme altyapısı ile işleminizi tamamlayın</p>
        </div>

        <div class="card-body">
            <?php if($error): ?>
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                <div>
                    <strong>Hata:</strong> <?= htmlspecialchars($error) ?>
                </div>
            </div>
            <?php endif; ?>

            <form action="process-payment.php" method="POST" id="paymentForm">
                <div class="form-group">
                    <label class="form-label">Ürün / Hizmet</label>
                    <input type="text" name="product_name" class="form-input" required placeholder="Örn: Premium Paket" value="Hızlı Ödeme Servisi">
                </div>

                <div class="form-group">
                    <label class="form-label">Ödeme Tutarı</label>
                    <div class="input-wrapper">
                        <span class="input-icon">₺</span>
                        <input type="number" name="amount" class="form-input has-icon" required step="0.01" min="1" placeholder="0.00">
                        <span class="input-suffix">TRY</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Ad Soyad</label>
                    <input type="text" name="customer_name" class="form-input" required placeholder="Kart üzerindeki isim">
                </div>

                <div class="form-group">
                    <label class="form-label">E-posta Adresi</label>
                    <input type="email" name="customer_email" class="form-input" required placeholder="ornek@email.com">
                </div>

                <div class="form-group">
                    <label class="form-label">Telefon Numarası</label>
                    <input type="tel" name="customer_phone" class="form-input" required placeholder="5xxxxxxxxx" pattern="[0-9]{10,11}">
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <span class="spinner"></span>
                    <span class="btn-text">Güvenli Ödeme Yap</span>
                    <svg class="btn-text" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>

                <div class="secure-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    256-bit SSL ile korunmaktadır
                </div>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('paymentForm');
        const btn = document.getElementById('submitBtn');

        form.addEventListener('submit', function() {
            btn.classList.add('btn-loading');
            btn.disabled = true;
        });
    </script>
</body>
</html>