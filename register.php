<?php
session_start();

$baglanti = new mysqli("localhost", "enes", "enes1453", "cevirimanga");
$baglanti->set_charset("utf8mb4");

$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $full_name = trim($_POST["full_name"]);

    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error_message = "Tüm alanları doldurunuz!";
    } elseif (strlen($password) < 6) {
        $error_message = "Şifre en az 6 karakter olmalıdır!";
    } elseif ($password !== $confirm_password) {
        $error_message = "Şifreler eşleşmiyor!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Geçersiz e-posta adresi!";
    } else {
        $check_username = $baglanti->prepare("SELECT id FROM users WHERE username = ?");
        $check_username->bind_param("s", $username);
        $check_username->execute();
        $check_username->store_result();

        if ($check_username->num_rows > 0) {
            $error_message = "Bu kullanıcı adı zaten alınmış!";
        } else {
            $check_email = $baglanti->prepare("SELECT id FROM users WHERE email = ?");
            $check_email->bind_param("s", $email);
            $check_email->execute();
            $check_email->store_result();

            if ($check_email->num_rows > 0) {
                $error_message = "Bu e-posta adresi zaten kayıtlı!";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $insert = $baglanti->prepare("INSERT INTO users (username, email, password, full_name, level, xp, total_xp, role) VALUES (?, ?, ?, ?, 1, 0, 0, 'reader')");
                $insert->bind_param("ssss", $username, $email, $hashed_password, $full_name);

                if ($insert->execute()) {
                    $success_message = "Hesap başarıyla oluşturuldu! Giriş yapabilirsiniz.";
                    $_POST = array();
                } else {
                    $error_message = "Bir hata oluştu. Lütfen tekrar deneyin!";
                }
                $insert->close();
            }
            $check_email->close();
        }
        $check_username->close();
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kayıt Ol - Çeviri Manga</title>
    <link rel="stylesheet" href="<?php echo "cssaan.css"; ?>" />
    <link rel="icon" href="images/favicon.ico" type="image/x-icon" />
    <style>
        .register-container {
            max-width: 400px;
            margin: 4rem auto;
            padding: 2rem;
            background-color: var(--third-color);
            border-radius: 10px;
            box-shadow: 0px 0px 10px 0px var(--primary-color);
            color: var(--second-color);
        }
        .register-container h1 {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--second-color);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 0.7rem;
            border: 1px solid var(--second-color);
            border-radius: 5px;
            background-color: var(--primary-color);
            color: var(--second-color);
            font-size: 1rem;
        }
        .form-group input:focus {
            outline: none;
            box-shadow: 0 0 5px var(--second-color);
        }
        .register-btn {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--primary-color);
            color: var(--second-color);
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
        }
        .register-btn:hover {
            scale: 1.02;
            box-shadow: 0px 0px 10px 0px var(--second-color);
        }
        .message {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .error {
            background-color: #ff6b6b;
            color: white;
        }
        .success {
            background-color: #51cf66;
            color: white;
        }
        .login-link {
            text-align: center;
            margin-top: 1rem;
        }
        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <a href="./" style="color: var(--second-color); text-align: center; display: block; margin-bottom: 2rem;">← Ana Sayfa</a>
        
        <h1>Hesap Oluştur</h1>

        <?php if (!empty($error_message)): ?>
            <div class="message error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="message success"><?php echo $success_message; ?></div>
            <div style="text-align: center;">
                <a href="login.php" class="btn" style="display: inline-block; margin-top: 1rem;">Giriş Yap</a>
            </div>
        <?php else: ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="full_name">Ad Soyad:</label>
                    <input type="text" id="full_name" name="full_name" required value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="username">Kullanıcı Adı:</label>
                    <input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="email">E-posta:</label>
                    <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="password">Şifre:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Şifre Doğrula:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>

                <button type="submit" class="register-btn">Hesap Oluştur</button>
            </form>

            <div class="login-link">
                Zaten bir hesabınız var mı? <a href="login.php">Giriş Yap</a>
            </div>
        <?php endif; ?>
    </div>

    <?php $baglanti->close(); ?>
</body>
</html>
