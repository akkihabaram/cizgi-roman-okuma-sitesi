<?php
include 'comments-system.php';

if (!isset($manga_id)) {
    exit('Manga ID not set');
}

$total_comments = get_total_comments($manga_id);
$comments = get_comments($manga_id);
?>

<style>
.comments-section {
    margin: 0 7%;
    margin-top: 2rem;
    color: var(--second-color);
}

.comments-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    border-bottom: 1px solid var(--second-color);
    padding-bottom: 1rem;
    margin-bottom: 2rem;
}

.comments-header h2 {
    margin: 0;
    font-weight: 300;
}

.comment-count {
    background-color: var(--third-color);
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 500;
}

.comment-form {
    background-color: rgba(255, 255, 255, 0.05);
    padding: 1.5rem;
    border-radius: 10px;
    margin-bottom: 2rem;
}

.comment-form-group {
    margin-bottom: 1rem;
}

.comment-form label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.comment-form textarea,
.comment-form input {
    width: 100%;
    padding: 0.7rem;
    border: 1px solid var(--second-color);
    border-radius: 5px;
    background-color: var(--primary-color);
    color: var(--second-color);
    font-family: inherit;
    resize: vertical;
}

.comment-form textarea:focus,
.comment-form input:focus {
    outline: none;
    box-shadow: 0 0 5px var(--second-color);
}

.comment-form-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.comment-form-btn {
    padding: 0.7rem 1.5rem;
    background-color: var(--primary-color);
    color: var(--second-color);
    border: 1px solid var(--second-color);
    border-radius: 5px;
    cursor: pointer;
    font-weight: 500;
    transition: 0.3s;
}

.comment-form-btn:hover {
    background-color: var(--second-color);
    color: var(--primary-color);
}

.comments-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.comment-item {
    background-color: rgba(255, 255, 255, 0.05);
    padding: 1.5rem;
    border-radius: 10px;
    border-left: 3px solid var(--third-color);
}

.comment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.comment-user-info {
    display: flex;
    align-items: center;
    gap: 0.8rem;
}

.comment-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background-color: var(--third-color);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    color: var(--primary-color);
}

.comment-username {
    font-weight: 600;
}

.comment-time {
    font-size: 0.85rem;
    color: rgba(255, 255, 255, 0.6);
}

.comment-content {
    margin: 1rem 0;
    line-height: 1.6;
}

.comment-rating {
    display: flex;
    gap: 0.3rem;
    margin: 0.5rem 0;
}

.star {
    color: #FFD700;
    font-size: 1rem;
}

.comment-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
    font-size: 0.85rem;
}

.comment-delete-btn {
    background: none;
    border: none;
    color: #ff6b6b;
    cursor: pointer;
    padding: 0;
    font-size: inherit;
}

.comment-delete-btn:hover {
    text-decoration: underline;
}

.no-comments {
    text-align: center;
    padding: 2rem;
    color: rgba(255, 255, 255, 0.6);
}

.login-required {
    background-color: rgba(255, 107, 107, 0.1);
    border: 1px solid #ff6b6b;
    padding: 1rem;
    border-radius: 5px;
    text-align: center;
    margin-bottom: 2rem;
}

.login-required a {
    color: #FFD700;
    text-decoration: none;
    font-weight: 500;
}

.login-required a:hover {
    text-decoration: underline;
}

@media (max-width: 768px) {
    .comments-section {
        margin: 0 1rem;
    }
    
    .comment-form {
        padding: 1rem;
    }
    
    .comment-item {
        padding: 1rem;
    }
}
</style>

<div class="comments-section">
    <div class="comments-header">
        <h2>Okuyucu Yorumları</h2>
        <span class="comment-count"><?php echo $total_comments; ?> Yorum</span>
    </div>

    <?php if (!isset($_SESSION["user_id"])): ?>
        <div class="login-required">
            Yorum yapmak için <a href="login.php">giriş yapın</a> veya <a href="register.php">hesap oluşturun</a>
        </div>
    <?php else: ?>
        <form method="POST" action="add-comment.php" class="comment-form">
            <input type="hidden" name="manga_id" value="<?php echo $manga_id; ?>">
            
            <div class="comment-form-group">
                <label for="rating">Puanı (1-10):</label>
                <input type="number" id="rating" name="rating" min="1" max="10">
            </div>
            
            <div class="comment-form-group">
                <label for="content">Yorum Yaz:</label>
                <textarea id="content" name="content" rows="4" placeholder="Düşüncelerinizi paylaşın..." required></textarea>
            </div>
            
            <div class="comment-form-actions">
                <button type="submit" class="comment-form-btn">Yorum Gönder</button>
                <button type="reset" class="comment-form-btn">Temizle</button>
            </div>
        </form>
    <?php endif; ?>

    <div class="comments-list">
        <?php
        if ($comments->num_rows > 0):
            while ($comment = $comments->fetch_assoc()):
                $avatar_text = substr($comment['full_name'], 0, 1);
                $formatted_time = date('d M Y H:i', strtotime($comment['created_at']));
        ?>
                <div class="comment-item">
                    <div class="comment-header">
                        <div class="comment-user-info">
                            <div class="comment-avatar"><?php echo $avatar_text; ?></div>
                            <div>
                                <div class="comment-username"><?php echo htmlspecialchars($comment['full_name']); ?></div>
                                <div class="comment-time"><?php echo $formatted_time; ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (!empty($comment['rating'])): ?>
                        <div class="comment-rating">
                            <?php
                            for ($i = 0; $i < $comment['rating']; $i++) {
                                echo '<span class="star">★</span>';
                            }
                            for ($i = $comment['rating']; $i < 10; $i++) {
                                echo '<span class="star" style="color: rgba(255, 215, 0, 0.3);">★</span>';
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="comment-content">
                        <?php echo nl2br(htmlspecialchars($comment['content'])); ?>
                    </div>
                    
                    <div class="comment-actions">
                        <?php if (isset($_SESSION["user_id"]) && $_SESSION["user_id"] == $comment['user_id']): ?>
                            <form method="POST" action="delete-comment.php" style="display: inline;">
                                <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                                <input type="hidden" name="manga_id" value="<?php echo $manga_id; ?>">
                                <button type="submit" class="comment-delete-btn" onclick="return confirm('Yorumu silmek istediğinizden emin misiniz?');">Sil</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
        <?php
            endwhile;
        else:
        ?>
            <div class="no-comments">
                <p>Henüz yorum yok. İlk yorumu siz yapın!</p>
            </div>
        <?php endif; ?>
    </div>
</div>
