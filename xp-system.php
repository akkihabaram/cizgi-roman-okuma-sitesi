<?php
$baglanti = new mysqli("localhost", "enes", "enes1453", "cevirimanga");
$baglanti->set_charset("utf8mb4");

function add_xp($user_id, $xp_amount, $reason, $manga_id = null, $bolum_id = null) {
    global $baglanti;
    
    $user_query = "SELECT xp, total_xp, level FROM users WHERE id = ?";
    $user_stmt = $baglanti->prepare($user_query);
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user = $user_result->fetch_assoc();
    
    $new_xp = $user['xp'] + $xp_amount;
    $new_total_xp = $user['total_xp'] + $xp_amount;
    
    $xp_for_level = 500;
    $current_level = floor($new_total_xp / $xp_for_level) + 1;
    $current_xp = $new_total_xp % $xp_for_level;
    
    $update_query = "UPDATE users SET xp = ?, total_xp = ?, level = ? WHERE id = ?";
    $update_stmt = $baglanti->prepare($update_query);
    $update_stmt->bind_param("iiii", $current_xp, $new_total_xp, $current_level, $user_id);
    $update_stmt->execute();
    
    $log_query = "INSERT INTO xp_logs (user_id, xp_amount, reason, manga_id, bolum_id) VALUES (?, ?, ?, ?, ?)";
    $log_stmt = $baglanti->prepare($log_query);
    $log_stmt->bind_param("iisii", $user_id, $xp_amount, $reason, $manga_id, $bolum_id);
    $log_stmt->execute();
    
    check_and_award_badges($user_id, $current_level, $new_total_xp);
    
    $update_stmt->close();
    $log_stmt->close();
    $user_stmt->close();
}

function get_user_stats($user_id) {
    global $baglanti;
    
    $query = "SELECT id, username, full_name, level, xp, total_xp, created_at FROM users WHERE id = ?";
    $stmt = $baglanti->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $stmt->close();
    return $result->fetch_assoc();
}

function get_user_xp_log($user_id, $limit = 10) {
    global $baglanti;
    
    $query = "SELECT xp_amount, reason, created_at FROM xp_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
    $stmt = $baglanti->prepare($query);
    $stmt->bind_param("ii", $user_id, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $stmt->close();
    return $result;
}

function check_and_award_badges($user_id, $level, $total_xp) {
    global $baglanti;
    
    $badge_conditions = [
        ['requirement_type' => 'level', 'requirement_value' => 1],
        ['requirement_type' => 'xp', 'requirement_value' => 100],
        ['requirement_type' => 'xp', 'requirement_value' => 500],
        ['requirement_type' => 'xp', 'requirement_value' => 1000],
        ['requirement_type' => 'level', 'requirement_value' => 10],
        ['requirement_type' => 'level', 'requirement_value' => 20]
    ];
    
    $badges_query = "SELECT id, requirement_type, requirement_value FROM badges";
    $badges_result = $baglanti->query($badges_query);
    
    while ($badge = $badges_result->fetch_assoc()) {
        $should_award = false;
        
        if ($badge['requirement_type'] == 'level' && $level >= $badge['requirement_value']) {
            $should_award = true;
        } elseif ($badge['requirement_type'] == 'xp' && $total_xp >= $badge['requirement_value']) {
            $should_award = true;
        }
        
        if ($should_award) {
            $check_query = "SELECT id FROM user_badges WHERE user_id = ? AND badge_id = ?";
            $check_stmt = $baglanti->prepare($check_query);
            $check_stmt->bind_param("ii", $user_id, $badge['id']);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            
            if ($check_result->num_rows == 0) {
                $award_query = "INSERT INTO user_badges (user_id, badge_id) VALUES (?, ?)";
                $award_stmt = $baglanti->prepare($award_query);
                $award_stmt->bind_param("ii", $user_id, $badge['id']);
                $award_stmt->execute();
                $award_stmt->close();
            }
            
            $check_stmt->close();
        }
    }
}

function get_user_badges($user_id) {
    global $baglanti;
    
    $query = "SELECT b.id, b.name, b.description, b.icon_color, ub.earned_at 
              FROM user_badges ub 
              JOIN badges b ON ub.badge_id = b.id 
              WHERE ub.user_id = ? 
              ORDER BY ub.earned_at DESC";
    
    $stmt = $baglanti->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $stmt->close();
    return $result;
}

function get_xp_for_next_level($current_level) {
    return ($current_level * 500);
}

function get_leaderboard($limit = 10) {
    global $baglanti;
    
    $query = "SELECT id, username, full_name, level, total_xp FROM users ORDER BY total_xp DESC LIMIT ?";
    $stmt = $baglanti->prepare($query);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $stmt->close();
    return $result;
}
?>
