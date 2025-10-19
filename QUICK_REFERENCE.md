# Çeviri Manga - Hızlı Referans Kılavuzu

## 🚀 Yeni Dosyalar

### Kullanıcı Sistemi
- `register.php` - Kayıt sayfası
- `login.php` - Giriş sayfası  
- `logout.php` - Çıkış işlemi
- `profil.php` - Kullanıcı profili

### Yorum Sistemi
- `comments-system.php` - Yorum fonksiyonları
- `comments-section.php` - Yorum gösterimi
- `add-comment.php` - Yorum ekleme
- `delete-comment.php` - Yorum silme

### XP ve Seviye
- `xp-system.php` - XP fonksiyonları
- `track-reading.php` - Okuma takibi

### Diğer
- `siralamalar.php` - Lider tablosu
- `admin-dashboard.php` - Admin paneli
- `headerforanasayfa-enhanced.php` - Güncellenmiş header
- `SETUP_GUIDE.md` - Kurulum rehberi

## 🔧 Sık Kullanılan Fonksiyonlar

### XP Sistemi

```php
include 'xp-system.php';

// XP ekle
add_xp($user_id, 25, "Okuma", $manga_id, $bolum_id);

// Kullanıcı istatistikleri al
$stats = get_user_stats($user_id);
echo $stats['level'];      // Seviye
echo $stats['total_xp'];   // Toplam XP

// Rozetleri al
$badges = get_user_badges($user_id);

// Sıralamayı al
$leaderboard = get_leaderboard(10);

// XP log
$logs = get_user_xp_log($user_id, 5);
```

### Yorum Sistemi

```php
include 'comments-system.php';

// Yorumları al
$comments = get_comments($manga_id);

// Yorum say
$count = get_total_comments($manga_id);

// Yorum ekle (doğrudan)
add_comment($user_id, $manga_id, "Harika!", 9);

// Yorum sil
delete_comment($comment_id, $user_id);
```

## 📝 HTML Entegrasyonu

### Manga Sayfasına Yorum Sistemi

```php
<?php
$manga_id = $id;  // Manga ID'sini ayarla
include('comments-section.php');
?>
```

### Okuma Sayfasında XP Takibi

```html
<script>
// Sayfa yüklendiğinde çalışır
fetch('track-reading.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'manga_id=' + <?php echo $manga_id; ?> + '&bolum_id=' + <?php echo $bolum_id; ?>
})
.then(r => r.json())
.then(data => console.log(data.message));
</script>
```

## 🎨 CSS Sınıfları

### Yorum Sistemi
- `.comments-section` - Ana kapsayıcı
- `.comment-form` - Yorum formu
- `.comment-item` - Yorum öğesi
- `.comment-avatar` - Avatar
- `.comment-rating` - Puan gösterimi

### Profil Sayfası
- `.profile-container` - Ana profil kapsayıcısı
- `.profile-header` - Profil başlığı
- `.level-progress` - Seviye ilerleme barı
- `.badges-grid` - Rozetler ızgarası

### Sıralamalar
- `.leaderboard-table` - Tablo
- `.medal` - Madalya
- `.pagination` - Sayfalama

## 🔑 Session Değişkenleri

Kullanıcı oturum açıldığında:
```php
$_SESSION["user_id"]      // Kullanıcı ID
$_SESSION["username"]     // Kullanıcı adı
$_SESSION["full_name"]    // Ad Soyad
$_SESSION["user_role"]    // Rol: reader, admin
```

Admin oturum açıldığında (eski sistem):
```php
$_SESSION["kullaniciAdiSoyadi"]  // Admin adı
$_SESSION["kullaniciSifre"]      // Admin şifresi
$_SESSION["kullaniciRol"]        // admin, editör, vb.
```

## 🔐 Yetkilendirme Kontrolleri

### Oturum Açmış Kullanıcı Kontrolü
```php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("location: login.php");
    exit;
}
```

### Admin Kontrolü (Yeni Sistem)
```php
if ($_SESSION["user_role"] !== "admin") {
    header("location: ./");
    exit;
}
```

### Admin Kontrolü (Eski Sistem)
```php
if ($_SESSION["kullaniciRol"] !== "admin") {
    header("location: admingirisi.php");
    exit;
}
```

## 📊 Veritabanı Tabloları

```sql
-- Ana tablo
users              -- Kullanıcılar
comments           -- Yorumlar
comment_replies    -- Yorum yanıtları
xp_logs           -- XP geçmişi
badges            -- Rozetler
user_badges       -- Kullanıcı rozetleri
reading_history   -- Okuma geçmişi
```

## 🎯 Yaygın Görevler

### Tüm Mangalar İçin XP Sistemi
1. Tüm manga sayfalarında yorum sistemini ekle
2. Okuma sayfalarında XP takibini etkinleştir
3. Profil sayfasını test et

### Özel Rozetler Oluştur
```php
INSERT INTO badges (name, description, icon_color, requirement_type, requirement_value) 
VALUES ('Özel Rozet', 'Açıklama', '#FFD700', 'xp', 100);
```

### Kullanıcıyı Manuel XP Ver
```php
include 'xp-system.php';
add_xp($user_id, 50, "Manuel ödül");
```

## 🐛 Hata Ayıklama

### Yorumları Kontrol Et
```php
echo get_total_comments($manga_id);  // Yorum sayısı
```

### Kullanıcı Seviyesini Kontrol Et
```php
$user = get_user_stats($user_id);
var_dump($user);  // Tüm bilgiler
```

### XP Logunu Kontrol Et
```php
$logs = get_user_xp_log($user_id, 20);
while ($log = $logs->fetch_assoc()) {
    echo $log['reason'] . ': ' . $log['xp_amount'] . 'XP' . "\n";
}
```

## 📱 Responsive Breakpoints

```css
1200px - Büyük masaüstü
1024px - Masaüstü
768px  - Tablet
680px  - Küçük tablet
640px  - Geniş mobil
570px  - Mobil
480px  - Dar mobil
```

## 🔄 Workflow Örnekleri

### Yeni Kullanıcı Akışı
1. register.php → Kayıt
2. login.php → Giriş
3. profil.php → Profil görüntüleme
4. manga okuma → XP kazanma
5. siralamalar.php → Diğer kullanıcıları görüntüleme

### Admin Akışı
1. admingirisi.php → Admin girişi
2. admin-dashboard.php → Dashboard
3. İstatistikleri görüntüleme
4. Yorum yönetimi

## 💾 Veri Yedekleme

```bash
# Veritabanını yedekle
mysqldump -u enes -p enes1453 cevirimanga > cevirimanga_backup.sql

# Yedekten geri yükle
mysql -u enes -p enes1453 cevirimanga < cevirimanga_backup.sql
```

## 📈 İzleme

Yeni özellikleri izlemek için:
- Admin dashboard'da istatistikleri kontrol edin
- Kullanıcı rozetlerini inceleyin
- Yorum aktivitesini izleyin
- XP dağılımını kontrol edin

## 🔗 Önemli Dosyalar

**Güncellenmiş:**
- `cssaan.css` - Responsive tasarım
- `headerforanasayfa-enhanced.php` - User menu
- `index.php` - Header'ı güncelle
- Tüm manga sayfaları - Yorum sistemini ekle

**Yeni:**
- Tüm `*.php` dosyaları (register.php, login.php, vb.)
- `database-migration.sql` - DB tabloları
- `SETUP_GUIDE.md` - Detaylı kurulum
- `QUICK_REFERENCE.md` - Bu dosya
