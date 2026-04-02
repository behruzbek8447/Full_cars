<?php
session_start();
include 'config.php';

$xato = ''; 


if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (!empty($username) && !empty($password)) {
        $sql = "SELECT id, username, password FROM drivers WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

        
            if ($password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                header('Location: index.php'); 
                exit();
            } else {
                $xato = 'Parol noto\'g\'ri!';
            }
        } else {
            $xato = 'Foydalanuvchi topilmadi!';
        }

        $stmt->close();
    } else {
        $xato = "Ma'lumotlarni kirit!!";
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <div class="card-header">
                <div class="brand-icon">🚘</div>
                <h1>Haydovchilar Paneli</h1>
                <p>Username va parol bilan tizimga kirish</p>
            </div>

            <?php if (!empty($xato)) : ?>
                <div class="error-message"><?php echo htmlspecialchars($xato); ?></div>
            <?php endif; ?>

            <form class="login-form" action="login.php" method="post">
                <div class="form-group">
                    <label for="username">Foydalanuvchi nomi</label>
                    <input type="text" id="username" name="username" required autocomplete="username" />
                </div>
                <div class="form-group">
                    <label for="password">Parol</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" />
                </div>

                <button type="submit" class="btn btn-primary">Kirish</button>
            </form>

            <div class="login-links">
                <a href="register.php">Ro‘yxatdan o‘tish</a>
                <span> | </span>
                <a href="#">Parolni unutdingiz?</a>
            </div>
        </div>
    </div>
</body>
</html>