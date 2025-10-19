<?php
session_start();
?>

<style>
.user-menu {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.user-menu-logged-in {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.user-avatar-small {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.85rem;
    color: white;
}

.user-dropdown {
    position: relative;
    display: inline-block;
}

.user-dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    top: 45px;
    background-color: var(--third-color);
    min-width: 200px;
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
    z-index: 1;
    border-radius: 5px;
    border: 1px solid var(--second-color);
}

.user-dropdown:hover .user-dropdown-content {
    display: block;
}

.user-dropdown-content a, .user-dropdown-content button {
    color: var(--second-color);
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    width: 100%;
    text-align: left;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
    transition: 0.2s;
}

.user-dropdown-content a:hover, .user-dropdown-content button:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

.user-dropdown-content a:first-child {
    border-top-left-radius: 4px;
    border-top-right-radius: 4px;
}

.user-dropdown-content a:last-child {
    border-bottom-left-radius: 4px;
    border-bottom-right-radius: 4px;
}

.nav-icon {
    padding: 0.5rem;
    cursor: pointer;
    display: flex;
    align-items: center;
}

.nav-icon:hover {
    scale: 1.15;
}

@media (max-width: 768px) {
    .user-menu {
        gap: 0.5rem;
    }

    .user-dropdown-content {
        right: -10px;
    }
}
</style>

<div class="containerheader">
    <div class="nav1">
        <a href="../"><img src="images/logo.png" alt="logo" /></a>
    </div>
    <nav>
        <div class="navanasayfaanasayfa">
            <div class="navtext">
                <a href="../">
                    <i class="fa-solid fa-house" style="padding-right: 1rem;"></i>
                    <k>Ana Sayfa</k>
                </a>
            </div>
        </div>
        <div class="nav2">
            <div class="navtext">
                <a href="#populerseriler">Popüler Seriler</a>
            </div>
            <div class="navtext"><a href="#yenibolumler">Yeni Bölümler</a></div>
            <div class="navtext"><a href="#kategoriler">Kategoriler</a></div>
            <div class="navtext"><a href="../siralamalar.php">Sıralamalar</a></div>
        </div>
        <div class="navtema" style="display: flex; gap: 1rem; align-items: center;">
            <div class="navtext" id="themetext" style="cursor: pointer;">
                <k>Tema</k>
                <i class="fa-regular fa-sun" style="padding-left: 1rem;" id="theme"></i>
            </div>
            
            <div class="user-menu">
                <?php if (isset($_SESSION["user_id"])): ?>
                    <div class="user-dropdown">
                        <div class="user-menu-logged-in">
                            <div class="user-avatar-small"><?php echo substr($_SESSION["full_name"], 0, 1); ?></div>
                            <div style="display: flex; flex-direction: column; align-items: center;">
                                <span style="font-size: 0.8rem; color: var(--primary-color);"><?php echo htmlspecialchars($_SESSION["full_name"]); ?></span>
                                <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem; padding-top: 0.2rem;"></i>
                            </div>
                        </div>
                        <div class="user-dropdown-content">
                            <a href="../profil.php"><i class="fa-solid fa-user"></i> Profilim</a>
                            <a href="../siralamalar.php"><i class="fa-solid fa-trophy"></i> Sıralamalar</a>
                            <?php if (isset($_SESSION["kullaniciRol"]) && $_SESSION["kullaniciRol"] == "admin"): ?>
                                <a href="../admin-dashboard.php"><i class="fa-solid fa-cogs"></i> Admin Paneli</a>
                            <?php endif; ?>
                            <a href="../logout.php"><i class="fa-solid fa-sign-out-alt"></i> Çıkış Yap</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="../login.php" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Giriş Yap</a>
                    <a href="../register.php" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Kayıt Ol</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</div>
