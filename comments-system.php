<?php
$baglanti = new mysqli("localhost", "enes", "enes1453", "cevirimanga");
$baglanti->set_charset("utf8mb4");

function get_comments($manga_id) {
    global $baglanti;
    
    $query = "SELECT c.id, c.content, c.rating, c.created_at, u.username, u.full_name, u.avatar_url, u.id as user_id
              FROM comments c 
              JOIN users u ON c.user_id = u.id 
              WHERE c.manga_id = ? AND c.status = 'approved'
              ORDER BY c.created_at DESC";
    
    $stmt = $baglanti->prepare($query);
    $stmt->bind_param("i", $manga_id);
    $stmt->execute();
    return $stmt->get_result();
}

function add_comment($user_id, $manga_id, $content, $rating = null) {
    global $baglanti;
    
    if (empty(trim($content))) {
        return false;
    }
    
    $content = htmlspecialchars($content);
    $query = "INSERT INTO comments (user_id, manga_id, content, rating, status) VALUES (?, ?, ?, ?, 'approved')";
    
    $stmt = $baglanti->prepare($query);
    $stmt->bind_param("iisi", $user_id, $manga_id, $content, $rating);
    
    return $stmt->execute();
}

function delete_comment($comment_id, $user_id) {
    global $baglanti;
    
    $query = "DELETE FROM comments WHERE id = ? AND user_id = ?";
    $stmt = $baglanti->prepare($query);
    $stmt->bind_param("ii", $comment_id, $user_id);
    
    return $stmt->execute();
}

function get_total_comments($manga_id) {
    global $baglanti;
    
    $query = "SELECT COUNT(*) as count FROM comments WHERE manga_id = ? AND status = 'approved'";
    $stmt = $baglanti->prepare($query);
    $stmt->bind_param("i", $manga_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    return $row['count'];
}
?>
