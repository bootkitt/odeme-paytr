<?php
require_once 'config.php';

/**
 * PayTR Iframe Hazırlık Sayfası
 */

// 1. IP Adresini En Güvenli Şekilde Tespit Et
function get_real_client_ip() {
    $ip = $_SERVER['REMOTE_ADDR'];
    if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
        $ip = $_SERVER["HTTP_CF_CONNECTING_IP"];
    } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    } elseif (isset($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    
    // IPv6 mapped IPv4 düzeltmesi (::ffff:1.2.3.4 -> 1.2.3.4)
    if (strpos($ip, '::ffff:') === 0) {
        $ip = substr($ip, 7);
    }
    
    // IPv6 Localhost düzeltmesi
    if ($ip === '::1') {
        $ip = '127.0.0.1';
    }
    
    return trim($ip);
}

// 2. Form Verilerini Al
$name = trim($_POST['customer_name'] ?? '');
$email = trim($_POST['customer_email'] ?? '');
$phone = trim($_POST['customer_phone'] ?? '');
$amount = floatval($_POST['amount'] ?? 0);
$product = trim($_POST['product_name'] ?? 'Urun');

if(empty($name) || empty($email) || $amount <= 0) {
    die("Eksik veri gönderildi.");
}

// 3. Değişkenleri Hazırla
$user_ip = get_real_client_ip();
$merchant_oid = 'ORD' . time() . 'R' . rand(100, 999);
$payment_amount = intval($amount * 100); // Kuruş cinsinden

// Sepet Hazırlama
$user_basket = base64_encode(json_encode([
    [$product, number_format($amount, 2, '.', ''), 1]
]));

// 4. Token Oluşturma (PayTR Iframe API Standartlarına Göre)
// ÖNEMLİ: Hash sırası PayTR dökümanına göre birebir eşleşmelidir.
$hash_str = Config::PAYTR_MERCHANT_ID . $user_ip . $merchant_oid . $email . $payment_amount . 
            $user_basket . Config::NO_INSTALLMENT . Config::MAX_INSTALLMENT . 
            Config::CURRENCY . (Config::PAYTR_TEST_MODE ? 1 : 0) . Config::PAYTR_MERCHANT_SALT;

$token = base64_encode(hash_hmac('sha256', $hash_str, Config::PAYTR_MERCHANT_KEY, true));

// 5. API İsteği Gönder
$post_vals = [
    'merchant_id'    => Config::PAYTR_MERCHANT_ID,
    'user_ip'        => $user_ip,
    'merchant_oid'   => $merchant_oid,
    'email'          => $email,
    'payment_amount' => $payment_amount,
    'paytr_token'    => $token,
    'user_basket'    => $user_basket,
    'debug_on'       => 1,
    'no_installment' => Config::NO_INSTALLMENT,
    'max_installment' => Config::MAX_INSTALLMENT,
    'user_name'      => $name,
    'user_address'   => 'Turkiye',
    'user_phone'     => $phone,
    'merchant_ok_url'=> Config::getSuccessUrl(),
    'merchant_fail_url'=> Config::getFailUrl(),
    'timeout_limit'  => Config::TIMEOUT_LIMIT,
    'currency'       => Config::CURRENCY,
    'test_mode'      => (Config::PAYTR_TEST_MODE ? 1 : 0)
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://www.paytr.com/odeme/api/get-token");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_vals)); // http_build_query kullanımı daha sağlıklıdır
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);
$result = curl_exec($ch);
curl_close($ch);

$res = json_decode($result, true);

// 6. Sonuç ve Görüntüleme
if(isset($res['status']) && $res['status'] == 'success') {
    $iframe_token = $res['token'];
    ?>
    <!DOCTYPE html>
    <html lang="tr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>PayTR Güvenli Ödeme</title>
        <style>
            body, html { 
                margin: 0; 
                padding: 0; 
                height: 100vh; 
                width: 100%;
                overflow: hidden; 
                background: #fff; 
            }
            #paytriframe { 
                width: 100%; 
                height: 100vh; 
                border: none;
            }
        </style>
    </head>
    <body>
        <iframe src="https://www.paytr.com/odeme/guvenli/<?= $iframe_token ?>" id="paytriframe" frameborder="0" scrolling="yes"></iframe>
    </body>
    </html>
    <?php
} else {
    echo "<h3>Ödeme Hazırlama Hatası</h3>";
    echo "Neden: " . ($res['reason'] ?? 'Bilinmeyen API Hatası');
    if(Config::PAYTR_TEST_MODE) {
        echo "<h4>Hata Ayıklama Bilgisi:</h4>";
        echo "Algılanan IP: " . $user_ip;
    }
}