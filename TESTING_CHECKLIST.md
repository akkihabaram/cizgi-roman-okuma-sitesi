# Çeviri Manga - Tam Test Kontrol Listesi

## 📋 Ön Hazırlık

- [ ] Veritabanı tablolarını oluşturdunuz (`init-database.php` çalıştırıldı)
- [ ] Tüm PHP dosyaları proje klasörüne kopyalandı
- [ ] CSS dosyası güncellendi (`cssaan.css`)
- [ ] Header dosyası güncellendi (`headerforanasayfa-enhanced.php`)
- [ ] `index.php` ve manga sayfaları header'ı güncellediler

---

## 🧪 Veritabanı Testleri

### Tablo Oluşturma
```php
// init-database.php çalıştır
```

- [ ] `users` tablosu oluşturuldu
- [ ] `comments` tablosu oluşturuldu
- [ ] `badges` tablosu oluşturuldu
- [ ] `user_badges` tablosu oluşturuldu
- [ ] `xp_logs` tablosu oluşturuldu
- [ ] `reading_history` tablosu oluşturuldu
- [ ] 6 hazır rozet eklendi

### Veritabanı Bağlantısı
```php
// Herhangi bir sayfayı açın ve hata olup olmadığını kontrol edin
```

- [ ] Bağlantı hatası yok
- [ ] Character set UTF-8MB4 olarak ayarlandı
- [ ] Queries başarıyla çalışıyor

---

## 👤 Kullanıcı Sistemi Testleri

### Kayıt İşlemi

```
URL: register.php
```

**Test 1: Başarılı Kayıt**
- [ ] Form görünüyor
- [ ] Tüm alanları doldurun (Ad, Kullanıcı Adı, E-posta, Şifre)
- [ ] "Hesap Oluştur" butonunu tıklayın
- [ ] "Hesap başarıyla oluşturuldu" mesajı görünüyor
- [ ] Veritabanında kullanıcı oluşturuldu

**Test 2: Şifre Doğrulama**
- [ ] Şifreler eşleşmiyorsa hata mesajı gösterilir
- [ ] Şifre 6 karakterden azsa hata mesajı gösterilir

**Test 3: Benzersizlik Kontrolleri**
- [ ] Aynı kullanıcı adıyla kayıt yapamıyorsunuz
- [ ] Aynı e-postayla kayıt yapamıyorsunuz
- [ ] E-posta formatı kontrol edilir

### Giriş İşlemi

```
URL: login.php
```

**Test 1: Başarılı Giriş**
- [ ] Form görünüyor
- [ ] Kullanıcı adı/e-posta ve şifre girin
- [ ] "Giriş Yap" butonunu tıklayın
- [ ] `profil.php`'ye yönlendirildin
- [ ] Session değişkenleri ayarlandı

**Test 2: Hatalı Giriş**
- [ ] Yanlış şifre hatasını gösterir
- [ ] Bulunamayan kullanıcı hatasını gösterir

**Test 3: Zaten Oturum Açmış Durumu**
- [ ] Oturum açıkken `login.php`'ye giderseniz `profil.php`'ye yönlendirilir

### Çıkış İşlemi

```
URL: logout.php (veya profil.php'de "Çıkış Yap" butonu)
```

- [ ] Session temizlenir
- [ ] Ana sayfaya yönlendirilir
- [ ] Oturum kapalı duruma geri döner

---

## 💬 Yorum Sistemi Testleri

### Yorum Gösterimi

```
Herhangi bir manga sayfasında
```

- [ ] Yorum bölümü görünüyor
- [ ] "Okuyucu Yorumları" başlığı var
- [ ] Yorum sayısı gösteriliyor
- [ ] Hiç yorum yoksa "Henüz yorum yok" mesajı gösterilir

### Oturum Kapalı Durumda
- [ ] Yorum formu gizlidir
- [ ] "Giriş yapın" ve "Kayıt Ol" linkleri gösterilir

### Oturum Açık Durumda

**Test 1: Yorum Ekleme**
- [ ] Yorum formu görünüyor
- [ ] Puan seçebiliyorsunuz (1-10)
- [ ] Yorum metni yazabiliyorsunuz
- [ ] "Yorum Gönder" butonu çalışıyor
- [ ] Yorum hemen sayfada görünüyor
- [ ] Avatar ve ad gösteriliyor
- [ ] Tarih gösteriliyor
- [ ] Puan yıldızlar olarak gösteriliyor

**Test 2: Yorum Silme**
- [ ] Kendi yorumlarınızda "Sil" butonu görünüyor
- [ ] Başkasının yorumunda "Sil" butonu yoktur
- [ ] Silme onayı istenir
- [ ] Yorum silinirse sayfada kaybolur

**Test 3: Yorum Doğrulama**
- [ ] Boş yorum gönderilemez
- [ ] HTML encode edilir (XSS koruması)
- [ ] Yeni satırlar korunur

---

## ⭐ XP ve Seviye Testleri

### Okuma Takibi

```
Bir bölüm okuma sayfasında
```

- [ ] Oturum açmışken sayfa yüklenir
- [ ] Console'da hata yok
- [ ] "XP Kazandınız" bildirimi görünüyor
- [ ] Veritabanında `reading_history` kaydı oluştu
- [ ] Veritabanında `xp_logs` kaydı oluştu

**Test 1: İlk Okuma**
- [ ] 25 XP kazanıyorsunuz
- [ ] `xp_logs` tablosunda "Yeni manga okudu" kaydı var

**Test 2: Tekrar Okuma**
- [ ] 2. kez aynı mangayı okuduğunuzda XP kazanmıyorsunuz
- [ ] Bildirim gösterilmiyor

### Seviye Yükseltme

```
URL: profil.php
```

- [ ] Profil sayfasını açıyorsunuz
- [ ] Mevcut seviyeyi gösteriyor
- [ ] XP ilerleme çubuğu gösteriyor (x/500)
- [ ] Yeterli XP kazandıktan sonra seviye yükseliyor
- [ ] Seviye değiştiğinde rozetler kontrol edilir

---

## 🏆 Rozet Sistemi Testleri

### Rozetleri Görüntüleme

```
URL: profil.php
```

- [ ] "Rozetler" bölümü var
- [ ] Kazanılan rozetler gösterilir
- [ ] Rozet adı gösterilir
- [ ] Kazanım tarihi gösterilir
- [ ] Rozet rengi uygun

### Rozetleri Kazanma

**Test 1: İlk Rozet (Başlangıç)**
- [ ] Seviye 1'de otomatik "Başlangıç" rozeti kazanılır

**Test 2: XP Rozetleri**
- [ ] 100 XP'de "Kitap Kurtağası"
- [ ] 500 XP'de "Profesyonel Okuyucu"
- [ ] 1000 XP'de "Manga Uzmanı"

**Test 3: Seviye Rozetleri**
- [ ] Seviye 10'da "Lider"
- [ ] Seviye 20'de "Efsane"

---

## 📊 Sıralamalar (Leaderboard) Testleri

```
URL: siralamalar.php
```

**Layout Testleri**
- [ ] Başlık ve açıklama görünüyor
- [ ] Tablo doğru formatlanmış
- [ ] 1., 2., 3. sıradakiler madalya gösteriyor
- [ ] Sıra, ad, seviye ve XP gösteriliyor

**Veri Testleri**
- [ ] Kullanıcılar XP'ye göre sıralanmış
- [ ] En yüksek XP'ler en üstte
- [ ] Sayfalama çalışıyor
- [ ] Sayfa linkleri aktif

**Responsive Testleri**
- [ ] Masaüstüde tablo tam görünüyor
- [ ] Tablet'te uygun şekilde düzenleniyor
- [ ] Mobil'de okunabilir

---

## 👥 Profil Sayfası Testleri

```
URL: profil.php
```

**Üst Bölüm**
- [ ] Avatar (baş harfi) gösteriliyor
- [ ] Ad Soyad gösteriliyor
- [ ] Kullanıcı adı gösteriliyor
- [ ] Seviye gösteriliyor
- [ ] XP gösteriliyor
- [ ] "Çıkış Yap" butonu var

**Seviye İlerleme**
- [ ] İlerleme çubuğu % ile gösterilir
- [ ] Mevcut XP / 500 gösterilir
- [ ] Renk gradyası var

**Rozetler Bölümü**
- [ ] Tüm rozetler ızgarada gösterilir
- [ ] Rozet hovor efekti çalışıyor
- [ ] Kazanım tarihleri doğru

**XP Geçmişi**
- [ ] Son 5 XP kazanımı listelenmiş
- [ ] Tarih, miktar ve neden gösterilir
- [ ] XP miktarı yeşil renkle vurgulanmış

**Sıralamalar Bölümü**
- [ ] Top 10 kullanıcı listelenmiş
- [ ] Sıra numaraları doğru
- [ ] Madalyalar gösterilmiş
- [ ] XP sıralaması doğru

---

## 🔒 Admin Paneli Testleri

```
URL: admin-dashboard.php
Gerekli: Admin oturumuyla giriş
```

**Erişim Kontrolü**
- [ ] Admin değilseniz yönlendirilirsiniz
- [ ] Admin oturumu gereklidir

**İstatistikler Kartları**
- [ ] Toplam Kullanıcı sayısı doğru
- [ ] Toplam Manga sayısı doğru
- [ ] Toplam Bölüm sayısı doğru
- [ ] Onaylı Yorumlar sayısı doğru
- [ ] Bekleyen Yorumlar sayısı doğru

**Listeleme Bölümleri**
- [ ] Son Kaydolan Kullanıcılar gösterilir
- [ ] En Popüler Mangalar gösterilir
- [ ] Son Yorumlar gösterilir

---

## 📱 Responsive Design Testleri

### Masaüstü (1200px+)
- [ ] Full width layout
- [ ] Tüm elemanlar uygun şekilde gösteriliyor
- [ ] Hover efektleri çalışıyor

### Tablet (768px - 1199px)
- [ ] Header uygun şekilde düzenleniyor
- [ ] İçerik okunabilir
- [ ] 2 sütun layoutlar düzeltiliyor

### Mobil (480px - 767px)
- [ ] Single column layout
- [ ] Font boyutları uygun
- [ ] Butonlar tıklanabilir
- [ ] Resimler responsive

### Dar Mobil (<480px)
- [ ] Tüm elemanlar uygun şekilde gösteriliyor
- [ ] Menu daralan görünüyor
- [ ] Avatar 20px'den küçük değil

### Test Aletleri
- [ ] Firefox DevTools Responsive Mode
- [ ] Chrome DevTools Mobile Emulation
- [ ] Gerçek cihazlarda test edin

---

## 🎨 Tema Testleri

```
Header'da güneş/ay ikonu
```

- [ ] Koyu tema varsayılan
- [ ] Tema butonuna tıklanabilir
- [ ] Açık tema uygulanır
- [ ] CSS değişkenleri güncellenir
- [ ] İkon değişir (güneş ↔ ay)
- [ ] Seçim kaydedilir (refresh sonrası da kalır)

---

## 🔐 Güvenlik Testleri

### SQL Injection
- [ ] Yorum'a `'; DROP TABLE users;--` yazın
- [ ] Yorum gösterilir ama tablo silinmez

### XSS (Cross-Site Scripting)
- [ ] Yorum'a `<script>alert('XSS')</script>` yazın
- [ ] Script çalışmaz, metin gösterilir

### Oturum Güvenliği
- [ ] Session cookie ayarlandı
- [ ] Admin olmayan `admin-dashboard.php`'ye erişemez
- [ ] Logout session'ı temizler

---

## 🌐 Header Navigation Testleri

### Logo ve Ana Menü
- [ ] Logo tıklanabilir
- [ ] "Ana Sayfa" linki çalışıyor
- [ ] "Popüler Seriler" anchor'u çalışıyor
- [ ] "Yeni Bölümler" anchor'u çalışıyor
- [ ] "Kategoriler" anchor'u çalışıyor
- [ ] "Sıralamalar" linki çalışıyor

### Tema Butonu
- [ ] Tema değişme butonları var
- [ ] İkon ve etkiler doğru

### Kullanıcı Menüsü (Oturum Kapalı)
- [ ] "Giriş Yap" linki var
- [ ] "Kayıt Ol" linki var
- [ ] Butonlar şekillendirilmiş

### Kullanıcı Menüsü (Oturum Açık)
- [ ] Avatar gösterilir
- [ ] Kullanıcı adı gösterilir
- [ ] Dropdown menüsü açılır
- [ ] "Profilim" linki var
- [ ] "Sıralamalar" linki var
- [ ] Admin ise "Admin Paneli" linki var
- [ ] "Çıkış Yap" linki var

---

## 📃 Sayfa Yükleme Testleri

```
Her sayfayı açın
```

- [ ] `index.php` - Başarıyla yüklenir
- [ ] `register.php` - Başarıyla yüklenir
- [ ] `login.php` - Başarıyla yüklenir
- [ ] `profil.php` - Başarıyla yüklenir (oturum gerekli)
- [ ] `siralamalar.php` - Başarıyla yüklenir
- [ ] `admin-dashboard.php` - Admin oturumuyla yüklenir
- [ ] Herhangi bir manga sayfası - Başarıyla yüklenir
- [ ] Herhangi bir bölüm okuma sayfası - Başarıyla yüklenir

---

## 🎯 Entegrasyon Testleri

### Index.php Header Güncellemesi
- [ ] Header `headerforanasayfa-enhanced.php` kullanıyor
- [ ] User menu gösteriliyor
- [ ] Linkler çalışıyor

### Manga Sayfaları Güncellemesi
- [ ] Header güncellendi
- [ ] Yorum sistemi eklendi
- [ ] Disqus kodu kaldırıldı
- [ ] `$manga_id` tanımlandı
- [ ] Yorumlar görünüyor

### Okuma Sayfaları Güncellemesi
- [ ] XP takibi scripti eklendi
- [ ] Okuma başarıyla takip ediliyor
- [ ] XP bildirimi gösteriliyor

---

## 🐛 Hata Ayıklama Testleri

### Console Hataları
- [ ] Browser console'da hata yok
- [ ] JavaScript console'da uyarı yok

### Veritabanı Hataları
- [ ] Bağlantı hatası yok
- [ ] SQL hataları yok
- [ ] Karakterler doğru gösteriliyor

### Dosya Hataları
- [ ] Tüm dosyalar bulunuyor
- [ ] Include hataları yok
- [ ] Path hataları yok

---

## ✅ Final Checklist

- [ ] Tüm veritabanı testleri geçti
- [ ] Tüm kullanıcı sistemi testleri geçti
- [ ] Tüm yorum sistemi testleri geçti
- [ ] Tüm XP testleri geçti
- [ ] Tüm rozet testleri geçti
- [ ] Tüm sıralama testleri geçti
- [ ] Tüm profil testleri geçti
- [ ] Tüm admin paneli testleri geçti
- [ ] Tüm responsive testleri geçti
- [ ] Tüm tema testleri geçti
- [ ] Tüm güvenlik testleri geçti
- [ ] Tüm header testleri geçti
- [ ] Tüm sayfa yükleme testleri geçti
- [ ] Tüm entegrasyon testleri geçti
- [ ] Hata ayıklama testleri geçti

## 📝 Notlar

```
Burada bulduğunuz sorunları yazın:
_________________________________________________________________
_________________________________________________________________
_________________________________________________________________
```

---

## 🎉 Sonuç

Tüm testler geçtiyse, uygulamanız kullanıma hazırdır!

**Başarılı testler:** ___ / 100+

**İhtiyaç duyulan düzeltmeler:** ____________________________
