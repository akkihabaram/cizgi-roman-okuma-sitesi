<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("location: login.php");
    exit;
}

$baglanti = new mysqli("localhost", "enes", "enes1453", "cevirimanga");
$baglanti->set_charset("utf8mb4");

include 'xp-system.php';

$user_id = $_SESSION["user_id"];
$user = get_user_stats($user_id);
$badges = get_user_badges($user_id);
$xp_logs = get_user_xp_log($user_id, 5);
$leaderboard = get_leaderboard(10);

$xp_for_next_level = get_xp_for_next_level($user['level']);
$xp_progress_percent = ($user['xp'] / 500) * 100;
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($user['full_name']); ?> - Profil</title>
    <link rel="stylesheet" href="<?php echo "cssaan.css"; ?>" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="icon" href="images/favicon.ico" type="image/x-icon" />
    <style>
        .profile-container {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 1rem;
            color: var(--second-color);
        }

        .profile-header {
            display: flex;
            gap: 2rem;
            background-color: rgba(255, 255, 255, 0.05);
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 600;
            flex-shrink: 0;
        }

        .profile-info {
            flex: 1;
        }

        .profile-name {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .profile-username {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 1rem;
        }

        .profile-stats {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .stat {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .stat-label {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .logout-btn {
            background-color: #ff6b6b;
            color: white;
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
        }

        .logout-btn:hover {
            background-color: #ff5252;
        }

        .profile-section {
            background-color: rgba(255, 255, 255, 0.05);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--third-color);
            padding-bottom: 0.5rem;
        }

        .level-progress {
            margin-bottom: 1.5rem;
        }

        .level-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .progress-bar {
            width: 100%;
            height: 20px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transition: width 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badges-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 1rem;
        }

        .badge-item {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            border: 2px solid transparent;
            transition: 0.3s;
        }

        .badge-item:hover {
            border-color: var(--second-color);
            transform: scale(1.05);
        }

        .badge-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .badge-name {
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .badge-date {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .xp-log-table {
            width: 100%;
            border-collapse: collapse;
        }

        .xp-log-table th,
        .xp-log-table td {
            padding: 0.8rem;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .xp-log-table th {
            background-color: rgba(255, 255, 255, 0.05);
            font-weight: 600;
        }

        .xp-positive {
            color: #51cf66;
            font-weight: 600;
        }

        .leaderboard-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .leaderboard-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 5px;
        }

        .rank-badge {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: var(--third-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 1rem;
        }

        .rank-1 {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
        }

        .rank-2 {
            background: linear-gradient(135deg, #C0C0C0 0%, #808080 100%);
        }

        .rank-3 {
            background: linear-gradient(135deg, #CD7F32 0%, #8B4513 100%);
        }

        .two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .profile-stats {
                justify-content: center;
            }

            .two-column {
                grid-template-columns: 1fr;
            }

            .badges-grid {
                grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            }

            .xp-log-table {
                font-size: 0.85rem;
            }

            .xp-log-table th,
            .xp-log-table td {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo substr($user['full_name'], 0, 1); ?>
            </div>
            <div class="profile-info" style="flex: 1;">
                <div class="profile-name"><?php echo htmlspecialchars($user['full_name']); ?></div>
                <div class="profile-username">@<?php echo htmlspecialchars($user['username']); ?></div>
                <div class="profile-stats">
                    <div class="stat">
                        <div class="stat-value"><?php echo $user['level']; ?></div>
                        <div class="stat-label">Seviye</div>
                    </div>
                    <div class="stat">
                        <div class="stat-value"><?php echo number_format($user['total_xp']); ?></div>
                        <div class="stat-label">Toplam XP</div>
                    </div>
                </div>
            </div>
            <a href="logout.php" class="logout-btn"><i class="fa-solid fa-sign-out-alt"></i> Çıkış Yap</a>
        </div>

        <div class="profile-section">
            <div class="section-title">Seviye İlerleme</div>
            <div class="level-progress">
                <div class="level-info">
                    <span>Seviye <?php echo $user['level']; ?></span>
                    <span><?php echo $user['xp']; ?>/500 XP</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $xp_progress_percent; ?>%;">
                        <?php echo round($xp_progress_percent); ?>%
                    </div>
                </div>
            </div>
        </div>

        <div class="two-column">
            <div>
                <div class="profile-section">
                    <div class="section-title">Rozetler (<?php echo $badges->num_rows; ?>)</div>
                    <?php if ($badges->num_rows > 0): ?>
                        <div class="badges-grid">
                            <?php while ($badge = $badges->fetch_assoc()): ?>
                                <div class="badge-item" style="border-color: <?php echo $badge['icon_color']; ?>">
                                    <div class="badge-icon">🏆</div>
                                    <div class="badge-name"><?php echo htmlspecialchars($badge['name']); ?></div>
                                    <div class="badge-date"><?php echo date('d M Y', strtotime($badge['earned_at'])); ?></div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p>Henüz rozet kazanmadınız. Okumaya devam edin!</p>
                    <?php endif; ?>
                </div>

                <div class="profile-section">
                    <div class="section-title">Son XP Kazanımları</div>
                    <?php if ($xp_logs->num_rows > 0): ?>
                        <table class="xp-log-table">
                            <thead>
                                <tr>
                                    <th>Neden</th>
                                    <th>XP</th>
                                    <th>Tarih</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($log = $xp_logs->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($log['reason']); ?></td>
                                        <td class="xp-positive">+<?php echo $log['xp_amount']; ?></td>
                                        <td><?php echo date('d M Y', strtotime($log['created_at'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>Henüz XP kazanmadınız.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <div class="profile-section">
                    <div class="section-title">Sıralamalar</div>
                    <div class="leaderboard-list">
                        <?php $rank = 1; ?>
                        <?php while ($leader = $leaderboard->fetch_assoc()): ?>
                            <div class="leaderboard-item">
                                <div style="display: flex; align-items: center;">
                                    <div class="rank-badge rank-<?php echo min($rank, 3); ?>"><?php echo $rank; ?></div>
                                    <div>
                                        <div style="font-weight: 600;"><?php echo htmlspecialchars($leader['full_name']); ?></div>
                                        <div style="font-size: 0.85rem; color: rgba(255, 255, 255, 0.6);">Seviye <?php echo $leader['level']; ?></div>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-weight: 600;"><?php echo number_format($leader['total_xp']); ?> XP</div>
                                </div>
                            </div>
                            <?php $rank++; ?>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    $baglanti->close();
    ?>
</body>
</html>
