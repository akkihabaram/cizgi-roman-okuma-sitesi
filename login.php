<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header("location: profil.php");
    exit;
}

$baglanti = new mysqli("localhost", "enes", "enes1453", "cevirimanga");
$baglanti->set_charset("utf8mb4");

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (empty($username) || empty($password)) {
        $error_message = "Tüm alanları doldurunuz!";
    } else {
        $query = $baglanti->prepare("SELECT id, username, password, full_name, role FROM users WHERE (username = ? OR email = ?) AND is_active = 1");
        $query->bind_param("ss", $username, $username);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["user_role"] = $user["role"];

                header("location: profil.php");
                exit;
            } else {
                $error_message = "Şifre yanlış!";
            }
        } else {
            $error_message = "Kullanıcı bulunamadı!";
        }
        $query->close();
    }
}
$baglanti->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Giriş Yap - Çeviri Manga</title>
    <link rel="stylesheet" href="<?php echo "cssaan.css"; ?>" />
    <link rel="icon" href="images/favicon.ico" type="image/x-icon" />
    <style>
        .login-container {
            max-width: 400px;
            margin: 4rem auto;
            padding: 2rem;
            background-color: var(--third-color);
            border-radius: 10px;
            box-shadow: 0px 0px 10px 0px var(--primary-color);
            color: var(--second-color);
        }
        .login-container h1 {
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
        .login-btn {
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
        .login-btn:hover {
            scale: 1.02;
            box-shadow: 0px 0px 10px 0px var(--second-color);
        }
        .error {
            background-color: #ff6b6b;
            color: white;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .signup-link {
            text-align: center;
            margin-top: 1rem;
        }
        .signup-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <a href="./" style="color: var(--second-color); text-align: center; display: block; margin-bottom: 2rem;">← Ana Sayfa</a>
        
        <h1>Giriş Yap</h1>

        <?php if (!empty($error_message)): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Kullanıcı Adı / E-posta:</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Şifre:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="login-btn">Giriş Yap</button>
        </form>

        <div class="signup-link">
            Hesabınız yok mu? <a href="register.php">Kayıt Ol</a>
        </div>
    </div>
</body>
</html>
