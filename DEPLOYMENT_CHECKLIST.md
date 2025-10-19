# 🚀 Sunucuya Dağıtım Kontrol Listesi

## ⚠️ Dağıtım Öncesi (Pre-Deployment)

### Güvenlik Kontrolleri

- [ ] `config.php` dosyasında şifreler güvenli mi?
  ```php
  // Veritabanı şifresi güvenli lokasyonda mı?
  // Production şifresi dev şifresiyle aynı değil mi?
  ```

- [ ] `init-database.php` silinmiş mi?
  - ⚠️ **ÖNEMLİ:** Bu dosya sunucudan kaldırılmalı

- [ ] Error reporting kapalı mı?
  ```php
  // php.ini veya .htaccess
  display_errors = Off
  ```

- [ ] Debug modları kapalı mı?
  ```php
  // Tüm PHP dosyalarında
  error_reporting(0);  // Production'da
  ```

- [ ] Session yolu güvenli mi?
  ```php
  session_save_path("/var/lib/php/sessions");
  ```

### Dosya İzinleri

- [ ] PHP dosyaları: 644 permission
  ```bash
  chmod 644 *.php
  ```

- [ ] Klasörler: 755 permission
  ```bash
  chmod 755 ./*
  ```

- [ ] Upload klasörü: 755 permission (varsa)
  ```bash
  chmod 755 uploads/
  ```

- [ ] Config dosyası: 600 permission (opsiyonel, daha güvenli)
  ```bash
  chmod 600 config.php
  ```

### Veritabanı Güvenliği

- [ ] Veritabanı kullanıcısı limited permission'a sahip mi?
  ```sql
  GRANT SELECT, INSERT, UPDATE, DELETE ON cevirimanga.* TO 'enes'@'localhost';
  ```

- [ ] Root kullanıcı ile erişim yapılmıyor mu?

- [ ] Veritabanı passwordu strong password mi?
  - Minimum 12 karakter
  - Rakam, harf, özel karakter içeriyor mu?

- [ ] Test kullanıcılarının silindiğini kontrol edin
  ```sql
  DELETE FROM users WHERE username = 'test' OR username = 'admin_test';
  ```

### HTTPS ve SSL

- [ ] HTTPS aktif mi?
  - [ ] SSL sertifikası yüklü mü?
  - [ ] Header'da HTTP'den HTTPS'ye yönlendirme var mı?

- [ ] Secure cookie ayarları
  ```php
  session_set_cookie_params([
      'secure' => true,    // HTTPS only
      'httponly' => true,  // JavaScript erişim yok
      'samesite' => 'Strict'
  ]);
  ```

### Dosya Yedekleme

- [ ] Veritabanı yedeklemesi yapıldı mı?
  ```bash
  mysqldump -u enes -p enes1453 cevirimanga > backup_before_deploy.sql
  ```

- [ ] Eski dosyalar yedeklemesi var mı?
  ```bash
  tar czf backup_old_files.tar.gz old_files/
  ```

---

## 📦 Dağıtım Süreci (Deployment)

### Adım 1: Dosya Transferi

- [ ] FTP/SFTP üzerinden dosyaları yükle
  - Tüm `.php` dosyaları
  - `cssaan.css` (güncellenmiş)
  - **init-database.php'yi YÜKLEME (çalıştırdıktan sonra sil!)**

- [ ] Dosya izinlerini kontrol et
  ```bash
  ls -la *.php
  # Çıktı: -rw-r--r-- (644)
  ```

### Adım 2: Veritabanı Hazırlığı

- [ ] Backup al
  ```bash
  mysqldump -u enes -p enes1453 cevirimanga > production_backup.sql
  ```

- [ ] Yeni tabloları oluştur
  - **Yöntem 1:** init-database.php'yi çalıştır
    ```
    Browser: yoursite.com/init-database.php
    ```
  - **Yöntem 2:** SQL dosyasını PhpMyAdmin'de çalıştır
    ```
    database-migration.sql dosyasını aç ve çalıştır
    ```

- [ ] Tabloların oluşturulduğunu kontrol et
  ```sql
  SHOW TABLES LIKE 'users';  -- Görünmeli
  SHOW TABLES LIKE 'comments';  -- Görünmeli
  SHOW TABLES LIKE 'badges';  -- Görünmeli
  ```

- [ ] Rozetlerin eklendiğini kontrol et
  ```sql
  SELECT COUNT(*) FROM badges;  -- 6 sonuç
  ```

### Adım 3: Yapılandırma

- [ ] `config.php` kontrol et
  ```php
  // Production veritabanı bilgilerini düzenle
  $dbConfig = array(
      'host' => 'localhost',
      'username' => 'production_user',
      'password' => 'production_password',
      'database' => 'cevirimanga'
  );
  ```

- [ ] Tüm `.php` dosyalarında veritabanı bilgilerini kontrol et
  - `register.php`
  - `login.php`
  - `profil.php`
  - `xp-system.php`
  - `comments-system.php`
  - `admin-dashboard.php`
  - vb.

### Adım 4: Header Güncellemesi

- [ ] `index.php`'de header'ı g��ncelle
  ```php
  // Eski:
  <?php include("headerforanasayfa.php"); ?>
  
  // Yeni:
  <?php include("headerforanasayfa-enhanced.php"); ?>
  ```

### Adım 5: Manga Sayfaları Güncellemesi

- [ ] Tüm manga sayfalarında yorum sistemini ekle
  ```php
  <?php
  $manga_id = $id;
  include('../../comments-section.php');
  ?>
  ```

- [ ] Okuma sayfalarında XP takibini ekle
  (MANGA_PAGE_INTEGRATION.md'deki örneği kullan)

### Adım 6: Veritabanı Temizleme

- [ ] init-database.php'yi SİL
  ```bash
  rm init-database.php
  ```

- [ ] Test verilerini sil (varsa)
  ```sql
  DELETE FROM users WHERE username LIKE '%test%';
  DELETE FROM comments WHERE id = 0;  -- Opsiyonel
  ```

---

## ✅ Dağıtım Sonrası (Post-Deployment)

### Fonksiyonalite Testleri

- [ ] Ana sayfayı aç
  - [ ] Header doğru gösteriliyor mu?
  - [ ] Tema butonu çalışıyor mu?
  - [ ] Tüm linkler çalışıyor mu?

- [ ] Kullanıcı sistemi
  - [ ] `register.php` açılıyor mu?
  - [ ] Kayıt işlemi çalışıyor mu?
  - [ ] `login.php` açılıyor mu?
  - [ ] Giriş işlemi çalışıyor mu?
  - [ ] `profil.php` açılıyor mu?
  - [ ] Çıkış işlemi çalışıyor mu?

- [ ] Yorum sistemi
  - [ ] Manga sayfasında yorum bölümü görünüyor mu?
  - [ ] Yorum eklenebiliyor mu?
  - [ ] Yorum silinebiliyor mu?

- [ ] XP sistemi
  - [ ] Bölüm okuma sayfasında XP notification'ı görünüyor mu?
  - [ ] Profilde XP artıyor mu?
  - [ ] Seviye yüksekliyor mu?

- [ ] Leaderboard
  - [ ] `siralamalar.php` açılıyor mu?
  - [ ] Kullanıcılar gösteriliyor mu?
  - [ ] Sıralama doğru mu?

- [ ] Admin paneli
  - [ ] `admin-dashboard.php` açılıyor mu?
  - [ ] İstatistikler gösteriliyor mu?
  - [ ] Admin yetkisi çalışıyor mu?

### Responsive Tasarım Testleri

- [ ] Masaüstü (1200px+)
  - [ ] Tüm elemanlar uygun yerinde
  - [ ] Font boyutları uygun
  - [ ] İmajlar responsive

- [ ] Tablet (768px-1199px)
  - [ ] Layout düzgün
  - [ ] Tüm butonlar tıklanabilir
  - [ ] İçerik okunabilir

- [ ] Mobil (480px-767px)
  - [ ] Single column layout
  - [ ] Font boyutları uygun
  - [ ] Menu responsive

- [ ] Dar mobil (<480px)
  - [ ] Tüm elemanlar sığıyor
  - [ ] Overflow yok

### Tarayıcı Uyumluluğu

- [ ] Chrome/Chromium - ✅ Aktif Test Et
- [ ] Firefox - Kontrol et
- [ ] Safari - Kontrol et
- [ ] Edge - Kontrol et
- [ ] Mobile Chrome - Kontrol et
- [ ] Mobile Safari - Kontrol et

### Performans Testleri

- [ ] Sayfa yükleme süresi
  - İlk yük: < 3 saniye
  - Sonraki: < 1 saniye

- [ ] Database sorgularının hızı
  - Yorum yükleme: < 500ms
  - Leaderboard: < 1s

- [ ] CSS/JS yükleme
  - Minified mi (opsiyonel)?
  - Cache activated mi?

### Güvenlik Testleri (Production)

- [ ] SQL Injection testi
  - Yorum'a `'; DROP TABLE comments;--` yazın
  - Tablo silinmemeli

- [ ] XSS testi
  - Yorum'a `<script>alert('XSS')</script>` yazın
  - Script çalışmamalı

- [ ] Authentication
  - Oturum kapalı kullanıcı profil sayfasına gidemez
  - Admin olmayan admin paneline gidemez

- [ ] HTTPS
  - HTTP istekleri HTTPS'ye yönlendirilir
  - Secure cookies aktif

### Analytics ve Monitoring

- [ ] Google Analytics bağlandı mı?
- [ ] Error tracking (Sentry, vb.) bağlandı mı?
- [ ] Server logs izleniyor mu?

---

## 🔍 Hata Kontrolü

### Yaygın Sorunlar

#### Veritabanı Bağlantı Hatası
```
Çözüm:
1. config.php'deki kimlik bilgileri doğru mu?
2. Veritabanı sunucusu çalışıyor mu?
3. Veritabanı adı doğru mu?
4. Kullanıcı izinleri var mı?
```

#### 404 Dosya Bulunamadı
```
Çözüm:
1. Dosya isimlerinin yazımı doğru mu?
2. Dosya proje root'unda mı?
3. Relative path'ler doğru mu?
4. Dosya izinleri 644 mü?
```

#### CSS Yüklenmemiş
```
Çözüm:
1. cssadi.php doğru path'i döndürüyor mu?
2. cssaan.css var mı?
3. File izinleri 644 mü?
4. Browser cache'i temizleyin (Ctrl+Shift+Del)
```

#### Oturum Sorunu
```
Çözüm:
1. session_start() her dosyanın başında mı?
2. Cookies enabled mi?
3. Session path doğru mu?
4. Session timeout değeri uygun mu?
```

#### XP Kazanılmıyor
```
Çözüm:
1. JavaScript console'da hata var mı? (F12)
2. track-reading.php'ye istek gidiyor mu? (Network tab)
3. reading_history tablosu oluşturuldu mu?
4. xp_logs tablosu oluşturuldu mu?
```

---

## 📊 Monitoring Checklist (Süregelen)

### Günlük Kontroller
- [ ] Server status normal mi?
- [ ] Database bağlantısı çalışıyor mu?
- [ ] Error log'da hata var mı?
- [ ] Kullanıcılar giriş yapabiliyor mu?

### Haftalık Kontroller
- [ ] Yeni kullanıcılar kayıt oluyor mu?
- [ ] Yorumlar ekleniyor mu?
- [ ] XP kazanımları normal mi?
- [ ] Admin paneli erişilebiliyor mu?

### Aylık Kontroller
- [ ] Veritabanı yedeklemesi aldınız mı?
- [ ] Dosyaları yedeklediniz mi?
- [ ] Logs analiz ettiniz mi?
- [ ] Kullanıcı feedback topladınız mı?

---

## 🚨 Acil Durum Protokolü

### Veritabanı Çöktüyse
```sql
1. Yedekten restore et:
   mysql -u enes -p enes1453 cevirimanga < backup.sql

2. Tabloları kontrol et:
   SHOW TABLES;

3. Veri bütünlüğünü kontrol et:
   SELECT COUNT(*) FROM users;
```

### Sunucu ��öktüyse
```bash
1. Hoster ile iletişim kur
2. Yedek sunucuya yönlendir (varsa)
3. DNS kayıtlarını kontrol et
4. Restore zamanını tahmin et
```

### Hacklendiyse
```
1. Tüm passwordları değiştir
2. Yedeklerden restore et
3. Logs kontrol et
4. Security audit yap
5. Kullanıcıları bilgilendir
```

---

## 📝 Dağıtım Notları

Dağıtım tarihini ve önemli notları buraya yazın:

```
Dağıtım Tarihi: _______________
Dağıtım Saati: _______________

Önemli Notlar:
________________________________________________________________
________________________________________________________________
________________________________________________________________

Sorunlar ve Çözümleri:
________________________________________________________________
________________________________________________________________
________________________________________________________________

Kullanıcı Feedback:
________________________________________________________________
________________________________________________________________
________________________________________________________________
```

---

## ✨ Final Checklist

- [ ] Tüm dosyalar yüklendi
- [ ] Tüm dosya izinleri doğru
- [ ] Veritabanı tabloları oluşturuldu
- [ ] Veritabanı rozetleri eklendi
- [ ] Header güncellendi
- [ ] Manga sayfaları güncellendi
- [ ] Okuma sayfaları güncellendi
- [ ] init-database.php silindi
- [ ] HTTPS aktif
- [ ] Güvenlik kontrolleri yapıldı
- [ ] Tüm özellikler test edildi
- [ ] Responsive tasarım kontrol edildi
- [ ] Yedeklemeler alındı
- [ ] Monitoring kuruldu

---

**Dağıtım Başarıyla Tamamlandı! 🎉**

Uygulamanız artık production'da ve kullanıcılarınız için hazır!

---

**Sorunlar mı var?**
- SETUP_GUIDE.md → Kurulum sorunları
- TESTING_CHECKLIST.md → Test sorunları
- SERVER ADMIN → Server sorunları
