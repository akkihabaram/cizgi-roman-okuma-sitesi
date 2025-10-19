<?php
session_start();

$baglanti = new mysqli("localhost", "enes", "enes1453", "cevirimanga");
$baglanti->set_charset("utf8mb4");

if (!isset($_SESSION["user_id"])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$user_id = $_SESSION["user_id"];
$manga_id = intval($_POST["manga_id"]);
$bolum_id = intval($_POST["bolum_id"] ?? 0);

if ($manga_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid manga ID']);
    exit;
}

include 'xp-system.php';

$check_query = "SELECT id, xp_earned FROM reading_history WHERE user_id = ? AND manga_id = ?";
$check_stmt = $baglanti->prepare($check_query);
$check_stmt->bind_param("ii", $user_id, $manga_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

$xp_awarded = 0;
$xp_message = '';

if ($check_result->num_rows == 0) {
    $insert_query = "INSERT INTO reading_history (user_id, manga_id, bolum_id, last_read_at, xp_earned) VALUES (?, ?, ?, NOW(), 1)";
    $insert_stmt = $baglanti->prepare($insert_query);
    $insert_stmt->bind_param("iii", $user_id, $manga_id, $bolum_id);
    $insert_stmt->execute();
    
    $manga_query = $baglanti->prepare("SELECT adi FROM manga WHERE id = ?");
    $manga_query->bind_param("i", $manga_id);
    $manga_query->execute();
    $manga_result = $manga_query->get_result();
    $manga = $manga_result->fetch_assoc();
    
    $xp_awarded = 25;
    add_xp($user_id, $xp_awarded, "Yeni manga okudu: " . $manga['adi'], $manga_id, $bolum_id);
    
    $xp_message = "Tebrikler! 25 XP kazandınız!";
    $insert_stmt->close();
    $manga_query->close();
} else {
    $reading = $check_result->fetch_assoc();
    
    $update_query = "UPDATE reading_history SET last_read_at = NOW(), bolum_id = ? WHERE id = ?";
    $update_stmt = $baglanti->prepare($update_query);
    $update_stmt->bind_param("ii", $bolum_id, $reading['id']);
    $update_stmt->execute();
    
    $xp_message = "Okumaya devam ettiniz!";
    $update_stmt->close();
}

$check_stmt->close();

echo json_encode([
    'success' => true,
    'xp_awarded' => $xp_awarded,
    'message' => $xp_message
]);

$baglanti->close();
?>
