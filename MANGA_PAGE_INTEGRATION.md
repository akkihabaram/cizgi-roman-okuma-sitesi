# Manga Sayfalarına Entegrasyon - Adım Adım Rehberi

## 📝 Manga Sayfasında Yorum Sistemi

Örnek: `mangalar/chainsaw-man/chainsaw-man.php`

### Mevcut Durumu (Disqus ile)

```php
<!-- h2 section start -->
<h2 class='mangah2' style='margin-top: 6rem;'><?php echo $adi; ?> Mangası Hakkında Düşünceleriniz Neler?</h2>
<!-- h2 section end -->

<!--disqus section start-->
<div style='margin: 0 7%; margin-top: 2rem;'>
    <?php include('../../disqusyorum.php'); ?>
</div>
<!--disqus section end-->
```

### Yeni Durumu (Özel Yorum Sistemi ile)

```php
<!-- comments section start -->
<?php
$manga_id = $id;  // Bu değişken zaten manga sayfasında tanımlı
include('../../comments-section.php');
?>
<!-- comments section end -->
```

**İmportant:** `$id` değişkeni manga sayfasında önceden tanımlanmış olmalıdır.

---

## 📖 Bölüm Okuma Sayfasında XP Takibi

Örnek: `mangalar/chainsaw-man/bolumler/1/chainsaw-man-bolum-1.php`

### XP Takibini Ekle

HTML'nin kapanmasından önce şunu ekleyin:

```php
<!-- XP tracking start -->
<?php
if (isset($_SESSION["user_id"])) {
    $manga_id = $id ?? null;  // Manga ID'sini ayarla
    $bolum_id = $bolumSayisi ?? null;  // Bölüm numarasını ayarla
    
    if (!is_null($manga_id)) {
        echo "
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const xpData = new FormData();
            xpData.append('manga_id', " . intval($manga_id) . ");
            xpData.append('bolum_id', " . intval($bolum_id) . ");
            
            fetch('../../track-reading.php', {
                method: 'POST',
                body: xpData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.xp_awarded > 0) {
                    const notification = document.createElement('div');
                    notification.style.cssText = 'position:fixed;top:20px;right:20px;background:#51cf66;color:white;padding:1rem;border-radius:5px;z-index:9999;font-weight:bold;';
                    notification.textContent = data.message;
                    document.body.appendChild(notification);
                    setTimeout(() => notification.remove(), 3000);
                }
            });
        });
        </script>
        ";
    }
}
?>
<!-- XP tracking end -->
```

---

## 🎯 Tamamı Yapılan Entegrasyon Örneği

### chainsaw-man.php (Manga Sayfası)

```php
<?php
    include('../../mangasorgu.php');
?>

<!DOCTYPE html>
<html lang='tr'>
<head>
    <meta charset='UTF-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1.0' />
    <?php include('../../mangameta.php') ?>
    <link rel="canonical" href="https://www.cevirimanga.com/mangalar/<?php echo $adiREPLACE; ?>/<?php echo $adiREPLACE; ?>.php" />
    <link rel='stylesheet' href='../../<?php include("cssadi.php"); ?>' />
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css' />
    <link rel="icon" href="../../images/favicon.ico" type="image/x-icon" />
</head>

<body>
    <!--header section start-->
    <?php include('../../headerforanasayfa-enhanced.php'); ?>
    <!--header section end-->

    <!--info section start-->
    <section class='info'>
        <div class='containermanga'>
            <!-- Manga içeriği -->
        </div>
    </section>
    <!--info section end-->

    <!-- YORUM SİSTEMİ BAŞLANGICI -->
    <h2 class='mangah2' style='margin-top: 6rem;'><?php echo $adi; ?> Mangası Hakkında Düşünceleriniz Neler?</h2>
    
    <?php
    $manga_id = $id;  // Manga ID'sini ayarla
    include('../../comments-section.php');
    ?>
    <!-- YORUM SİSTEMİ SONU -->

    <!--footer section start-->
    <?php include("../../footer.php"); ?>
    <!--footer section end-->

    <!--cookies section start-->
    <?php include("../../cookies.php"); ?>
    <!--cookies section end-->

    <script src="../../script.js" type="module"></script>
</body>

</html>
```

---

## 🎬 Bölüm Okuma Sayfasında Tam Entegrasyon

### chainsaw-man-bolum-1.php

```php
<?php
    include("../../../mangasorgu.php");
?>

<!DOCTYPE html>
<html lang='tr'>
<head>
    <meta charset='UTF-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1.0' />
    <!-- Meta tags -->
</head>

<body>
    <!--header section start-->
    <?php include('../../../headerforanasayfa-enhanced.php'); ?>
    <!--header section end-->

    <!--chapter info start-->
    <div class="bolumadi">
        <h1><?php echo $bolumAdi; ?></h1>
        <h2>Çevirmen: <?php echo $cevirmen; ?> | Editör: <?php echo $editor; ?></h2>
    </div>
    <!--chapter info end-->

    <!--chapter images start-->
    <div class="okuma">
        <?php include("../../okuma.php"); ?>
    </div>
    <!--chapter images end-->

    <!--footer section start-->
    <?php include("../../../footer.php"); ?>
    <!--footer section end-->

    <!-- XP TAKIBI BAŞLANGICI -->
    <?php
    if (isset($_SESSION["user_id"])) {
        // Manga ID ve bölüm ID'sini ayarla
        $manga_id = $id ?? null;
        $bolum_id = $bolumSayisi ?? null;
        
        if (!is_null($manga_id)) {
    ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const xpData = new FormData();
            xpData.append('manga_id', <?php echo intval($manga_id); ?>);
            xpData.append('bolum_id', <?php echo intval($bolum_id); ?>);
            
            fetch('../../../track-reading.php', {
                method: 'POST',
                body: xpData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.xp_awarded > 0) {
                    const notification = document.createElement('div');
                    notification.style.cssText = 'position:fixed;top:20px;right:20px;background:#51cf66;color:white;padding:1rem;border-radius:5px;z-index:9999;font-weight:bold;';
                    notification.textContent = data.message;
                    document.body.appendChild(notification);
                    setTimeout(() => notification.remove(), 3000);
                }
            });
        });
        </script>
    <?php
        }
    }
    ?>
    <!-- XP TAKIBI SONU -->

    <script src="../../../script.js" type="module"></script>
</body>

</html>
```

---

## ✅ Kontrol Listesi

Her manga sayfası için:

- [ ] Header'ı `headerforanasayfa-enhanced.php` ile değiştir
- [ ] Disqus yorum bölümünü kaldır
- [ ] Özel yorum sistemini ekle (`comments-section.php`)
- [ ] `$manga_id` değişkenini ayarla
- [ ] Okuma sayfalarında XP takibini ekle
- [ ] Tüm relative path'leri kontrol et
- [ ] Tarayıcıda test et (oturum açmalı ve kapalı durumda)

---

## 🔍 Kontrol Etme

### Yorum Sistemi Çalışıyor mu?
1. Manga sayfasına gidin
2. Oturum açın
3. Yorum yazmaya çalışın
4. Yorum görünmeli ve silebilmeli

### XP Takibi Çalışıyor mu?
1. Bölüm okuma sayfasına gidin
2. Konsolu açın (F12)
3. Sayfayı yenileyin
4. "XP Kazandınız: ..." mesajı görünmeli
5. Profil sayfasında XP arttığını kontrol edin

### Responsive Tasarım Çalışıyor mu?
1. Tarayıcıyı küçültün/büyütün
2. Mobil görünümü kontrol edin (F12 → Responsive Mode)
3. Tüm elemanlar uygun şekilde düzenlenmelidir

---

## 🐛 Sık Sorunlar

### "Manga ID bulunamadı" Hatası
```
Çözüm: $id değişkeninin manga sayfasında tanımlandığından emin olun
```

### Yorumlar görünmüyor
```
Çözüm: Database'de comments tablosunun oluşturulduğundan emin olun
```

### XP kazanılmıyor
```
Çözüm: 
1. Oturum açmış mı kontrol edin
2. Console'da hata var mı kontrol edin
3. track-reading.php'ye istek gidiyor mu kontrol edin
```

### CSS yüklenmemiş görünüyor
```
Çözüm: cssadi.php dosyasının cssaan.css döndürdüğünü kontrol edin
```

---

## 📋 Sonraki Adımlar

1. Tüm manga sayfalarında yorum sistemini ekle
2. Tüm bölüm okuma sayfalarında XP takibini ekle
3. `index.php`'de header'ı güncelle
4. Tüm özellikleri test et
5. Kullanıcılarıyla paylaş!

---

## 💡 İpuçları

- Cookie'ler etkinleştir (tema tercihi için)
- Cache'i temizle (CSS değişiklikleri görülmesi için)
- JavaScript console'unu aç (hata ayıklama için)
- Network tab'ında istekleri izle (XP takibi için)
