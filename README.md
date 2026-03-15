# 🚀 PayTR PHP iFrame Integration

[Turkish Below | Türkçe Aşağıda](#türkçe)

A simple, secure, and modern PHP integration for the **PayTR iFrame API**. This project allows you to quickly implement a payment gateway into your website with a sleek user interface.

![PayTR iFrame Ödeme Ekranı Örneği](screenshot/main.png "PayTR iFrame ödeme sayfası - Güvenli ödeme detayları ekranı")

## ✨ Features
- 🔒 **Secure:** Implements PayTR's token-based security.
- 📱 **Responsive:** Mobile-friendly checkout experience.
- ⚡ **Fast Setup:** Get up and running in minutes.
- 🛠️ **Customizable:** Easily adjust branding and payment details.

## 🛠️ Installation

### 1. Requirements
- PHP 7.0 or higher
- `curl` extension enabled
- PayTR API Credentials (Merchant ID, Key, Salt)

### 2. Setup
1. **Clone the repository:**
   ```bash
   git clone https://github.com/yourusername/paytr-php-integration.git
   ```
2. **Configure API Keys:**
   Open `config.php` and fill in your PayTR credentials:
   ```php
   const PAYTR_MERCHANT_ID = 'YOUR_ID';
   const PAYTR_MERCHANT_KEY = 'YOUR_KEY';
   const PAYTR_MERCHANT_SALT = 'YOUR_SALT';
   const SITE_URL = 'https://yourwebsite.com';
   ```
3. **Upload to Server:**
   Upload all files to your web server (e.g., via FTP or Git).
4. **Test it out:**
   Navigate to `index.php` in your browser.

## ⚠️ Important Notes
- Ensure `SITE_URL` in `config.php` matches your actual domain (without trailing slash).
- Keep `PAYTR_TEST_MODE` as `true` during development. Switch to `false` for live payments.
- Make sure SSL (HTTPS) is enabled on your production site for security.

---

<a name="türkçe"></a>
# 🚀 PayTR PHP iFrame Entegrasyonu

**PayTR iFrame API** için basit, güvenli ve modern bir PHP entegrasyonu. Bu proje, sitenize hızlı bir şekilde ödeme sistemi eklemenizi sağlar.

## ✨ Özellikler
- 🔒 **Güvenli:** PayTR'ın token tabanlı güvenlik sistemini kullanır.
- 📱 **Mobil Uyumlu:** Tüm cihazlarda sorunsuz çalışan ödeme deneyimi.
- ⚡ **Hızlı Kurulum:** Dakikalar içinde çalışır hale getirin.
- 🛠️ **Özelleştirilebilir:** Tasarımı ve ödeme detaylarını kolayca düzenleyin.

## 🛠️ Kurulum

### 1. Gereksinimler
- PHP 7.0 veya üzeri
- `curl` eklentisi aktif
- PayTR API Bilgileri (Mağaza No, Key, Salt)

### 2. Adımlar
1. **Dosyaları İndirin/Klonlayın:**
   ```bash
   git clone https://github.com/kullaniciadi/paytr-php-entegrasyonu.git
   ```
2. **Yapılandırma:**
   `config.php` dosyasını açın ve PayTR bilgilerinizi girin:
   ```php
   const PAYTR_MERCHANT_ID = 'MAGAZA_ID';
   const PAYTR_MERCHANT_KEY = 'MAGAZA_KEY';
   const PAYTR_MERCHANT_SALT = 'MAGAZA_SALT';
   const SITE_URL = 'https://siteniz.com';
   ```
3. **Sunucuya Yükleyin:**
   Tüm dosyaları sunucunuza (FTP veya Git ile) yükleyin.
4. **Test Edin:**
   Tarayıcınızdan `index.php` adresine gidin.

## ⚠️ Önemli Notlar
- `config.php` içindeki `SITE_URL` adresinin sitenizin adresiyle tam uyuştuğundan emin olun (sonda '/' olmadan).
- Geliştirme aşamasında `PAYTR_TEST_MODE` değerini `true` tutun. Canlı ödemeler için `false` yapın.
- Güvenlik için canlı sitede mutlaka SSL (HTTPS) kullanın.

---

## 📄 License | Lisans
This project is open-source and available under the MIT License.

## 🤝 Contributing | Katkıda Bulunma
Feel free to open issues or PRs! | Hata bildirimleri ve PR'lar için çekinmeyin!
