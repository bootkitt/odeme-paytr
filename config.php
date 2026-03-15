<?php
/**
 * PayTR Ödeme Paneli - Yapılandırma Dosyası
 * 
 * Bu dosyada PayTR API bilgilerinizi ve site ayarlarınızı yapılandırın.
 * PayTR hesabınızdan API bilgilerinizi alabilirsiniz:
 * https://www.paytr.com/magaza/api-bilgileri
 */

// Tekrar tanımlama kontrolü
if (class_exists('Config')) {
    return;
}

class Config {
    
    // ============================================
    // PayTR API BİLGİLERİ
    // ============================================
    // PayTR mağaza panelinizden alacağınız bilgiler
    
    const PAYTR_MERCHANT_ID = '193335';  // Merchant ID'nizi buraya yazın
    const PAYTR_MERCHANT_KEY = 'aaaa';  // Merchant Key'inizi buraya yazın
    const PAYTR_MERCHANT_SALT = 'bbb';  // Merchant Salt'ınızı buraya yazın
    
    // Test Modu (true = test, false = canlı)
    // Test modunda gerçek para çekilmez, sadece test yapılır
    const PAYTR_TEST_MODE = false;
    
    
    // ============================================
    // SİTE AYARLARI
    // ============================================
    
    // Sitenizin tam URL'i (sonunda / olmadan)
    // Örnek: 'https://siteniz.com' veya 'https://siteniz.com/odeme'
    const SITE_URL = 'http://localhost';
    
    // Admin e-posta adresi (bildirimler için)
    const ADMIN_EMAIL = 'admin@example.com';
    
    
    // ============================================
    // ÖDEME AYARLARI (İsteğe Bağlı)
    // ============================================
    
    // Varsayılan para birimi
    const CURRENCY = 'TL';
    
    // Varsayılan dil
    const LANGUAGE = 'tr';
    
    // Ödeme timeout süresi (dakika)
    const TIMEOUT_LIMIT = 30;
    
    // Taksit ayarları
    const NO_INSTALLMENT = 0;  // 1 yaparsanız taksit kapalı olur
    const MAX_INSTALLMENT = 0; // Maksimum taksit sayısı (0 = taksitsiz)
    
    
    // ============================================
    // GÜVENLİK AYARLARI
    // ============================================
    
    // Hata gösterimi (Canlıda false yapın!)
    const SHOW_ERRORS = true;
    
    // Session timeout (saniye)
    const SESSION_TIMEOUT = 3600;
    
    
    // ============================================
    // YARDIMCI FONKSİYONLAR
    // ============================================
    
    /**
     * Yapılandırmanın doğru olup olmadığını kontrol eder
     */
    public static function validate() {
        $errors = [];
        
        if(self::PAYTR_MERCHANT_ID === 'XXXXXX') {
            $errors[] = 'PAYTR_MERCHANT_ID ayarlanmamış!';
        }
        
        if(self::PAYTR_MERCHANT_KEY === 'XXXXXXXXXXXXXXXX') {
            $errors[] = 'PAYTR_MERCHANT_KEY ayarlanmamış!';
        }
        
        if(self::PAYTR_MERCHANT_SALT === 'XXXXXXXXXXXXXXXX') {
            $errors[] = 'PAYTR_MERCHANT_SALT ayarlanmamış!';
        }
        
        if(self::SITE_URL === 'http://localhost') {
            $errors[] = 'SITE_URL gerçek site adresinize göre ayarlanmalı!';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Test modu kontrolü
     */
    public static function isTestMode() {
        return self::PAYTR_TEST_MODE === true;
    }
    
    /**
     * Başarılı ödeme URL'i
     */
    public static function getSuccessUrl() {
        return self::SITE_URL . '/payment-success.php';
    }
    
    /**
     * Başarısız ödeme URL'i
     */
    public static function getFailUrl() {
        return self::SITE_URL . '/payment-failed.php';
    }
    
    /**
     * Callback URL'i
     */
    public static function getCallbackUrl() {
        return self::SITE_URL . '/payment-callback.php';
    }
}

// Hata gösterimi ayarı
if(Config::SHOW_ERRORS) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Session başlat
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.gc_maxlifetime', Config::SESSION_TIMEOUT);
    session_start();
}

// Zaman dilimi ayarı
date_default_timezone_set('Europe/Istanbul');
?>