# Çeviri Manga - Yeni Özellikler Kurulum Rehberi

## 📋 Genel Özet

Bu rehber, yeni kullanıcı sistemi, yorum sistemi, XP sistemi ve diğer özelliklerin kurulumunu anlatır.

## 🗄️ Veritabanı Kurulumu

### 1. Yeni Tabloları Oluşturun

`cevirimanga.sql` dosyasındaki migration komutlarını SQL editöründe çalıştırın:

```sql
-- Tüm yeni tabloları oluşturmak için database-migration.sql'ı çalıştırın
```

### 2. Veritabanı Bağlantı Bilgileri

Dosyalarda kullanılan veritabanı bilgileri:
- Host: `localhost`
- Username: `enes`
- Password: `enes1453`
- Database: `cevirimanga`

Eğer farklıysa, aşağıdaki dosyalarda güncellemeniz gerekir:
- `config.php`
- `register.php`
- `login.php`
- `profil.php`
- `xp-system.php`
- `comments-system.php`
- `siralamalar.php`
- `admin-dashboard.php`
- `track-reading.php`
- `add-comment.php`
- `delete-comment.php`

## 📁 Dosya Yapısı

```
root/
├── register.php              # Kullanıcı kaydı
├── login.php                 # Kullanıcı girişi
├── logout.php                # Çıkış yapma
├── profil.php                # Kullanıcı profili
├── siralamalar.php           # Lider tablosu
├── admin-dashboard.php       # Admin paneli
├── xp-system.php             # XP ve seviye sistemi
├── comments-system.php       # Yorum sistemi fonksiyonları
├── comments-section.php      # Yorum bölümü HTML
├── add-comment.php           # Yorum ekleme handler
├── delete-comment.php        # Yorum silme handler
├── track-reading.php         # Okuma takibi
├── headerforanasayfa-enhanced.php  # Güncellenmiş header
├── cssaan.css                # Güncellenmiş CSS
├── database-migration.sql    # Veritabanı migrasyonu
└── SETUP_GUIDE.md           # Bu dosya
```

## 🔧 Entegrasyon Adımları

### 1. CSS Dosyasını Güncelle

Responsive tasarım için `cssaan.css`'i güncelleyin. Dosya zaten güncellenmiştir.

### 2. Header'ı Güncelle

Ana sayfadaki ve manga sayfalarındaki header'ı aşağıdakiyle değiştirin:

**Eski:**
```php
<?php include("headerforanasayfa.php"); ?>
```

**Yeni:**
```php
<?php include("headerforanasayfa-enhanced.php"); ?>
```

### 3. Manga Sayfalarına Yorum Sistemi Ekle

Her manga sayfasında (`mangalar/[manga-adi]/[manga-adi].php`) Disqus kodunun yerine yorum sistemini ekleyin:

**Eski kod (disqusyorum.php yerine):**
```php
<h2 class='mangah2' style='margin-top: 6rem;'><?php echo $adi; ?> Mangası Hakkında Düşünceleriniz Neler?</h2>
<div style='margin: 0 7%; margin-top: 2rem;'>
    <?php include('../../disqusyorum.php'); ?>
</div>
```

**Yeni kod:**
```php
<?php
$manga_id = $id;  // Manga ID'si manga sayfasından alınmalı
include('../../comments-section.php');
?>
```

**Not:** `$manga_id` ve `$id` değişkeninin manga sayfasında tanımlandığından emin olun.

### 4. Okuma Sayfalarına XP Takibi Ekle

Bölüm okuma sayfasında (`okuma.php` veya benzer dosyalarda), sayfa yüklendiğinde XP takibi başlatın:

```html
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (<?php echo isset($_SESSION["user_id"]) ? 'true' : 'false'; ?>) {
        const mangaId = <?php echo isset($manga_id) ? $manga_id : '0'; ?>;
        const bolumId = <?php echo isset($bolum_id) ? $bolum_id : '0'; ?>;
        
        if (mangaId > 0) {
            fetch('track-reading.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'manga_id=' + mangaId + '&bolum_id=' + bolumId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.xp_awarded > 0) {
                    console.log('XP Kazandınız: ' + data.message);
                }
            });
        }
    }
});
</script>
```

### 5. Ana Sayfa Navigationu Güncelle

`index.php`'de header'ı aşağıdakiyle değiştirin:

**Eski:**
```php
<?php include("headerforanasayfa.php"); ?>
```

**Yeni:**
```php
<?php include("headerforanasayfa-enhanced.php"); ?>
```

## 🔐 Güvenlik Notları

### Şifre Güvenliği
- Kullanıcı şifreleri `password_hash()` ve `password_verify()` ile korunmuştur
- Eski admin şifreleri hash'lenmiş değildir - bunları güncelleyin!

### SQL Injection Koruması
- Tüm veritabanı sorguları prepared statements kullanır
- Tüm girdi verileri `htmlspecialchars()` ile temizlenir

### Oturum Güvenliği
- Kullanıcı ID'leri session'da saklanır
- Admin rolleri kontrol edilir

## 📱 Responsive Tasarım

CSS dosyası şu breakpoint'ler için optimize edilmiştir:
- `1200px` - Büyük masaüstü
- `1024px` - Standart masaüstü
- `768px` - Tablet
- `680px` - Küçük tablet
- `640px` - Geniş mobil
- `570px` - Orta mobil
- `480px` - Dar mobil

## 🎯 Özellikleri Test Etme

### 1. Kullanıcı Kaydı
- `register.php` sayfasında yeni hesap oluşturun
- Email ve kullanıcı adı benzersiz olmalı
- Şifre en az 6 karakter olmalı

### 2. Kullanıcı Girişi
- `login.php` sayfasında giriş yapın
- Kullanıcı adı veya email ile giriş yapılabilir

### 3. Profil Sayfası
- `profil.php` sayfasına gidin
- Seviye, XP, rozetler ve sıralamalar gösterilir

### 4. Yorum Sistemi
- Manga sayfasında yorum yorum yapın
- Yorumlar hemen görünmelidir
- Sadece kendi yorumlarınızı silebilirsiniz

### 5. XP ve Seviye
- Yeni manga okuduğunuzda 25 XP kazanın
- Her 500 XP'de bir seviye artar
- Profilde ilerleme gösterilir

### 6. Rozetler
- XP kazandıkça rozetler otomatik kazanılır
- Profilde rozetler gösterilir

### 7. Sıralamalar
- `siralamalar.php` sayfasında tüm kullan��cıları görebilirsiniz
- En yüksek XP'ye sahip kullanıcılar en üstte

### 8. Admin Paneli
- `admin-dashboard.php` admin oturumuyla erişilebilir
- İstatistikler ve son aktiviteler gösterilir

## 🚀 Ek Özellikler

### Tema Değiştirme
Header'da güneş/ay ikonu tıklanarak koyu/açık tema değiştirilir.

### Okuma Geçmişi
Kullanıcılar okudukları mangaların geçmişini görebilir.

### Leaderboard
Kullanıcılar diğer okuyucularla karşılaştırabilir.

## 🐛 Sorun Giderme

### "404 Not Found" Hatası
- Tüm dosyaların doğru konumda olduğundan emin olun
- Dosya adlarını kontrol edin (PHP dosyaları küçük harfle yazılmıştır)

### Veritabanı Bağlantı Hatası
- `config.php` dosyasında bağlantı bilgilerini kontrol edin
- MySQL/MariaDB sunucusunun çalışıyor olduğundan emin olun

### Oturum Sorunları
- Tarayıcı çerezlerini temizleyin
- `session_start()` tüm sayfalarda en üstte olmalıdır

### CSS Yüklenmeme
- `cssadi.php` dosyasının `cssaan.css` döndürdüğünden emin olun
- Relative path'leri kontrol edin

## 📞 Destek

Sorun yaşarsanız:
1. Dosya izinlerini kontrol edin (644 for files, 755 for directories)
2. Sunucu hata loglarını kontrol edin
3. Browser developer tools'da hatalar olup olmadığını kontrol edin

## 📋 Kontrol Listesi

- [ ] Veritabanı tabloları oluşturuldu
- [ ] Tüm yeni PHP dosyaları projeye eklendi
- [ ] CSS dosyası güncellendi
- [ ] Header dosyası güncellendi
- [ ] Manga sayfalarında yorum sistemi entegre edildi
- [ ] Okuma sayfalarında XP takibi entegre edildi
- [ ] Kullanıcı kaydı test edildi
- [ ] Kullanıcı girişi test edildi
- [ ] Yorum sistemi test edildi
- [ ] XP sistemi test edildi
- [ ] Admin paneli test edildi
- [ ] Responsive tasarım kontrol edildi (mobil, tablet, masaüstü)
- [ ] Tüm linkler çalışıyor
- [ ] Tema değiştirme çalışıyor
