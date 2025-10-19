<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("location: ./");
    exit;
}

$baglanti = new mysqli("localhost", "enes", "enes1453", "cevirimanga");
$baglanti->set_charset("utf8mb4");

$comment_id = intval($_POST["comment_id"]);
$manga_id = intval($_POST["manga_id"]);
$user_id = $_SESSION["user_id"];

$query = "DELETE FROM comments WHERE id = ? AND user_id = ?";
$stmt = $baglanti->prepare($query);
$stmt->bind_param("ii", $comment_id, $user_id);

if ($stmt->execute()) {
    $manga_query = "SELECT adi FROM manga WHERE id = ?";
    $manga_stmt = $baglanti->prepare($manga_query);
    $manga_stmt->bind_param("i", $manga_id);
    $manga_stmt->execute();
    $manga_result = $manga_stmt->get_result();
    $manga = $manga_result->fetch_assoc();
    
    $manga_name = strtolower($manga['adi']);
    $manga_name = str_replace(" ", "-", $manga_name);
    
    header("location: mangalar/$manga_name/$manga_name.php?success=deleted");
} else {
    header("location: ./");
}

$stmt->close();
$baglanti->close();
?>
