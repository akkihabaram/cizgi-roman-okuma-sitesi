<?php
/**
 * Database Initialization and Testing Script
 * Bu script veritabanı tablolarını kontrol eder ve test verisi ekler
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$baglanti = new mysqli("localhost", "enes", "enes1453", "cevirimanga");
$baglanti->set_charset("utf8mb4");

if ($baglanti->connect_error) {
    die("Veritabanı bağlantı hatası: " . $baglanti->connect_error);
}

echo "<h1>Çeviri Manga - Veritabanı Başlatma</h1>";
echo "<pre>";

// Tabloları kontrol et ve oluştur
$tables = [
    'users' => "CREATE TABLE IF NOT EXISTS `users` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(50) NOT NULL UNIQUE,
        `email` varchar(100) NOT NULL UNIQUE,
        `password` varchar(255) NOT NULL,
        `full_name` varchar(100),
        `avatar_url` varchar(255),
        `bio` text,
        `level` int(11) DEFAULT 1,
        `xp` int(11) DEFAULT 0,
        `total_xp` int(11) DEFAULT 0,
        `role` varchar(20) DEFAULT 'reader',
        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
        `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        `is_active` boolean DEFAULT true,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",
    
    'comments' => "CREATE TABLE IF NOT EXISTS `comments` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `manga_id` int(11) NOT NULL,
        `content` text NOT NULL,
        `rating` int(11),
        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
        `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        `status` varchar(20) DEFAULT 'approved',
        PRIMARY KEY (`id`),
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`manga_id`) REFERENCES `manga`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",
    
    'badges' => "CREATE TABLE IF NOT EXISTS `badges` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(50) NOT NULL,
        `description` text,
        `icon_url` varchar(255),
        `icon_color` varchar(7),
        `requirement_type` varchar(50),
        `requirement_value` int(11),
        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",
    
    'user_badges' => "CREATE TABLE IF NOT EXISTS `user_badges` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `badge_id` int(11) NOT NULL,
        `earned_at` datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `user_badge_unique` (`user_id`, `badge_id`),
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`badge_id`) REFERENCES `badges`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",
    
    'xp_logs' => "CREATE TABLE IF NOT EXISTS `xp_logs` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `xp_amount` int(11) NOT NULL,
        `reason` varchar(100) NOT NULL,
        `manga_id` int(11),
        `bolum_id` int(11),
        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",
    
    'reading_history' => "CREATE TABLE IF NOT EXISTS `reading_history` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `manga_id` int(11) NOT NULL,
        `bolum_id` int(11),
        `last_read_at` datetime DEFAULT CURRENT_TIMESTAMP,
        `xp_earned` boolean DEFAULT false,
        PRIMARY KEY (`id`),
        UNIQUE KEY `user_manga_unique` (`user_id`, `manga_id`),
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`manga_id`) REFERENCES `manga`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;"
];

$created_tables = 0;
$failed_tables = 0;

foreach ($tables as $table_name => $sql) {
    if ($baglanti->query($sql) === TRUE) {
        echo "✓ Tablo oluşturuldu/kontrol edildi: $table_name\n";
        $created_tables++;
    } else {
        echo "✗ Hata ($table_name): " . $baglanti->error . "\n";
        $failed_tables++;
    }
}

// Rozetleri kontrol et ve ekle
$check_badges = $baglanti->query("SELECT COUNT(*) as count FROM badges");
$badge_count = $check_badges->fetch_assoc()['count'];

if ($badge_count == 0) {
    echo "\nRozetler ekleniyor...\n";
    $badges = [
        ['Başlangıç', 'İlk manga okuyicisinin rozeti', '#FFD700', 'level', 1],
        ['Kitap Kurtağası', '100 XP kazanın', '#FF6B6B', 'xp', 100],
        ['Profesyonel Okuyucu', '500 XP kazanın', '#4ECDC4', 'xp', 500],
        ['Manga Uzmanı', '1000 XP kazanın', '#95E1D3', 'xp', 1000],
        ['Lider', '10. seviyeye ulaşın', '#FF9FF3', 'level', 10],
        ['Efsane', '20. seviyeye ulaşın', '#FECA57', 'level', 20]
    ];
    
    foreach ($badges as $badge) {
        $stmt = $baglanti->prepare("INSERT INTO badges (name, description, icon_color, requirement_type, requirement_value) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $badge[0], $badge[1], $badge[2], $badge[3], $badge[4]);
        if ($stmt->execute()) {
            echo "✓ Rozet eklendi: {$badge[0]}\n";
        } else {
            echo "✗ Rozet eklenemedi: {$badge[0]} - " . $stmt->error . "\n";
        }
        $stmt->close();
    }
} else {
    echo "\n✓ Rozetler zaten var ($badge_count rozet)\n";
}

echo "\n=== ÖZET ===\n";
echo "Oluşturulan/Kontrol Edilen Tablolar: $created_tables\n";
echo "Hatalar: $failed_tables\n";
echo "\n";

// Tabloları listele
echo "=== TABLOLAR ===\n";
$result = $baglanti->query("SHOW TABLES");
$count = 0;
while ($row = $result->fetch_row()) {
    echo "✓ " . $row[0] . "\n";
    $count++;
}
echo "Toplam: $count tablo\n\n";

echo "✓ Veritabanı başlatma tamamlandı!\n";
echo "\nBu sayfayı silmeyi unutmayın! (Güvenlik nedeniyle)\n";

$baglanti->close();
?>
