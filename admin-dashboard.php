<?php
session_start();

if (!isset($_SESSION["kullaniciRol"]) || $_SESSION["kullaniciRol"] !== "admin") {
    header("location: admingirisi.php");
    exit;
}

$baglanti = new mysqli("localhost", "enes", "enes1453", "cevirimanga");
$baglanti->set_charset("utf8mb4");

$total_users = $baglanti->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_manga = $baglanti->query("SELECT COUNT(*) as count FROM manga")->fetch_assoc()['count'];
$total_chapters = $baglanti->query("SELECT COUNT(*) as count FROM bolum")->fetch_assoc()['count'];
$total_comments = $baglanti->query("SELECT COUNT(*) as count FROM comments WHERE status = 'approved'")->fetch_assoc()['count'];
$pending_comments = $baglanti->query("SELECT COUNT(*) as count FROM comments WHERE status = 'pending'")->fetch_assoc()['count'];

$recent_users = $baglanti->query("SELECT id, username, full_name, level, created_at FROM users ORDER BY created_at DESC LIMIT 5");
$popular_manga = $baglanti->query("SELECT adi, puani, id FROM manga ORDER BY puani DESC LIMIT 5");
$recent_comments = $baglanti->query("SELECT c.id, c.content, u.full_name, m.adi as manga_name, c.created_at FROM comments c JOIN users u ON c.user_id = u.id JOIN manga m ON c.manga_id = m.id ORDER BY c.created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Paneli - Çeviri Manga</title>
    <link rel="stylesheet" href="<?php echo "cssaan.css"; ?>" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="icon" href="images/favicon.ico" type="image/x-icon" />
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1rem;
            color: var(--second-color);
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 2px solid var(--third-color);
            padding-bottom: 1rem;
        }

        .admin-header h1 {
            font-size: 2rem;
            margin: 0;
        }

        .admin-nav {
            display: flex;
            gap: 1rem;
        }

        .admin-nav a, .admin-nav button {
            padding: 0.7rem 1.5rem;
            background-color: var(--primary-color);
            color: var(--second-color);
            border: 1px solid var(--second-color);
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .admin-nav a:hover, .admin-nav button:hover {
            background-color: var(--second-color);
            color: var(--primary-color);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background-color: rgba(255, 255, 255, 0.05);
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid var(--third-color);
        }

        .stat-card:nth-child(2) {
            border-left-color: #667eea;
        }

        .stat-card:nth-child(3) {
            border-left-color: #764ba2;
        }

        .stat-card:nth-child(4) {
            border-left-color: #f093fb;
        }

        .stat-card:nth-child(5) {
            border-left-color: #4facfe;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            margin-top: 0.5rem;
        }

        .section-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .admin-section {
            background-color: rgba(255, 255, 255, 0.05);
            padding: 1.5rem;
            border-radius: 10px;
        }

        .admin-section h2 {
            margin-top: 0;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--third-color);
            padding-bottom: 0.5rem;
        }

        .list-item {
            padding: 0.8rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .list-item:last-child {
            border-bottom: none;
        }

        .list-item-title {
            font-weight: 600;
        }

        .list-item-subtitle {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .badge {
            background-color: var(--third-color);
            padding: 0.3rem 0.7rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .action-buttons a, .action-buttons button {
            flex: 1;
            padding: 0.5rem;
            border: 1px solid var(--second-color);
            background-color: transparent;
            color: var(--second-color);
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.85rem;
            text-decoration: none;
        }

        .action-buttons a:hover, .action-buttons button:hover {
            background-color: var(--second-color);
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .admin-nav {
                flex-wrap: wrap;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .section-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Admin Paneli</h1>
            <div class="admin-nav">
                <a href="./">Ana Sayfa</a>
                <a href="logout.php">Çıkış Yap</a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_users; ?></div>
                <div class="stat-label">Toplam Kullanıcı</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_manga; ?></div>
                <div class="stat-label">Toplam Manga</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_chapters; ?></div>
                <div class="stat-label">Toplam Bölüm</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_comments; ?></div>
                <div class="stat-label">Onaylı Yorumlar</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $pending_comments; ?></div>
                <div class="stat-label">Bekleyen Yorumlar</div>
            </div>
        </div>

        <div class="section-grid">
            <div class="admin-section">
                <h2>Son Kaydolan Kullanıcılar</h2>
                <?php while ($user = $recent_users->fetch_assoc()): ?>
                    <div class="list-item">
                        <div>
                            <div class="list-item-title"><?php echo htmlspecialchars($user['full_name']); ?></div>
                            <div class="list-item-subtitle">@<?php echo htmlspecialchars($user['username']); ?> • Seviye <?php echo $user['level']; ?></div>
                        </div>
                        <div class="badge"><?php echo date('d M Y', strtotime($user['created_at'])); ?></div>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="admin-section">
                <h2>En Popüler Mangalar</h2>
                <?php while ($manga = $popular_manga->fetch_assoc()): ?>
                    <div class="list-item">
                        <div class="list-item-title"><?php echo htmlspecialchars($manga['adi']); ?></div>
                        <div class="badge">⭐ <?php echo htmlspecialchars($manga['puani']); ?></div>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="admin-section">
                <h2>Son Yorumlar</h2>
                <?php while ($comment = $recent_comments->fetch_assoc()): ?>
                    <div class="list-item">
                        <div>
                            <div class="list-item-title"><?php echo htmlspecialchars($comment['full_name']); ?></div>
                            <div class="list-item-subtitle"><?php echo htmlspecialchars(substr($comment['content'], 0, 50)) . '...'; ?></div>
                            <div class="list-item-subtitle">Manga: <?php echo htmlspecialchars($comment['manga_name']); ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="admin-section">
            <h2>İdari İşlemler</h2>
            <div class="action-buttons">
                <a href="admingirisi2.php">Eski Panel (Manga/Bölüm Yönetimi)</a>
                <a href="kontrol.php" onclick="alert('Çıkış yapmak için logout.php kullanın'); return false;">Kullanıcı Yönetimi</a>
            </div>
        </div>
    </div>

    <?php $baglanti->close(); ?>
</body>
</html>
