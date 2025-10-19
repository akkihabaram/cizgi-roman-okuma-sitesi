<?php
session_start();

$baglanti = new mysqli("localhost", "enes", "enes1453", "cevirimanga");
$baglanti->set_charset("utf8mb4");

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

$total_query = $baglanti->query("SELECT COUNT(*) as count FROM users WHERE is_active = 1");
$total_users = $total_query->fetch_assoc()['count'];
$total_pages = ceil($total_users / $per_page);

$leaderboard = $baglanti->query("
    SELECT id, username, full_name, avatar_url, level, total_xp, created_at
    FROM users 
    WHERE is_active = 1
    ORDER BY total_xp DESC 
    LIMIT $offset, $per_page
");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sıralamalar - Çeviri Manga</title>
    <link rel="stylesheet" href="<?php echo "cssaan.css"; ?>" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="icon" href="images/favicon.ico" type="image/x-icon" />
    <style>
        .leaderboard-container {
            max-width: 900px;
            margin: 3rem auto;
            padding: 0 1rem;
            color: var(--second-color);
        }

        .leaderboard-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .leaderboard-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .leaderboard-header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
        }

        .leaderboard-table {
            width: 100%;
            border-collapse: collapse;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        .leaderboard-table thead {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .leaderboard-table th,
        .leaderboard-table td {
            padding: 1.2rem;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .leaderboard-table th {
            font-weight: 600;
            color: var(--primary-color);
        }

        .leaderboard-table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.08);
        }

        .rank-column {
            width: 60px;
            font-weight: 700;
            font-size: 1.3rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
        }

        .user-username {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .xp-column {
            text-align: right;
            font-weight: 600;
        }

        .level-column {
            text-align: center;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 5px;
            padding: 0.5rem 1rem;
            font-weight: 600;
        }

        .medal {
            display: inline-block;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            margin-right: 0.5rem;
        }

        .medal-gold {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
        }

        .medal-silver {
            background: linear-gradient(135deg, #C0C0C0 0%, #808080 100%);
        }

        .medal-bronze {
            background: linear-gradient(135deg, #CD7F32 0%, #8B4513 100%);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .pagination a, .pagination span {
            padding: 0.7rem 1rem;
            border: 1px solid var(--second-color);
            border-radius: 5px;
            text-decoration: none;
            color: var(--second-color);
            transition: 0.3s;
        }

        .pagination a:hover {
            background-color: var(--second-color);
            color: var(--primary-color);
        }

        .pagination .active {
            background-color: var(--second-color);
            color: var(--primary-color);
            border-color: var(--second-color);
        }

        .back-button {
            display: inline-block;
            margin-bottom: 1.5rem;
            padding: 0.7rem 1.5rem;
            background-color: var(--third-color);
            color: var(--second-color);
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-button:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        @media (max-width: 768px) {
            .leaderboard-table th,
            .leaderboard-table td {
                padding: 0.8rem;
                font-size: 0.9rem;
            }

            .rank-column {
                width: 50px;
            }

            .user-avatar {
                width: 35px;
                height: 35px;
                font-size: 0.8rem;
            }

            .user-name {
                font-size: 0.9rem;
            }

            .user-username {
                font-size: 0.75rem;
            }

            .xp-column {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <a href="./" class="back-button">← Ana Sayfa</a>

    <div class="leaderboard-container">
        <div class="leaderboard-header">
            <h1>🏆 Sıralamalar</h1>
            <p>En aktif okuyucular burada!</p>
        </div>

        <table class="leaderboard-table">
            <thead>
                <tr>
                    <th class="rank-column">Sıra</th>
                    <th>Kullanıcı</th>
                    <th class="level-column">Seviye</th>
                    <th class="xp-column">XP</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rank = $offset + 1;
                while ($user = $leaderboard->fetch_assoc()):
                    $medal_class = '';
                    $medal = '';
                    
                    if ($rank == 1) {
                        $medal = '<span class="medal medal-gold">1</span>';
                    } elseif ($rank == 2) {
                        $medal = '<span class="medal medal-silver">2</span>';
                    } elseif ($rank == 3) {
                        $medal = '<span class="medal medal-bronze">3</span>';
                    }
                    
                    $avatar_text = substr($user['full_name'], 0, 1);
                ?>
                    <tr>
                        <td class="rank-column"><?php echo $medal . $rank; ?></td>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar"><?php echo $avatar_text; ?></div>
                                <div class="user-details">
                                    <a href="profil.php?user=<?php echo $user['id']; ?>" style="text-decoration: none; color: inherit;">
                                        <div class="user-name"><?php echo htmlspecialchars($user['full_name']); ?></div>
                                        <div class="user-username">@<?php echo htmlspecialchars($user['username']); ?></div>
                                    </a>
                                </div>
                            </div>
                        </td>
                        <td class="level-column">
                            <span style="font-size: 1.2rem;">⭐</span> <?php echo $user['level']; ?>
                        </td>
                        <td class="xp-column"><?php echo number_format($user['total_xp']); ?></td>
                    </tr>
                <?php
                    $rank++;
                endwhile;
                ?>
            </tbody>
        </table>

        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=1">« İlk</a>
                    <a href="?page=<?php echo $page - 1; ?>">‹ Önceki</a>
                <?php endif; ?>

                <?php
                $start = max(1, $page - 2);
                $end = min($total_pages, $page + 2);

                if ($start > 1) {
                    echo '<span>...</span>';
                }

                for ($i = $start; $i <= $end; $i++):
                ?>
                    <?php if ($i == $page): ?>
                        <span class="active"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($end < $total_pages) {
                    echo '<span>...</span>';
                } ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?>">Sonraki ›</a>
                    <a href="?page=<?php echo $total_pages; ?>">Son »</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php $baglanti->close(); ?>
</body>
</html>
