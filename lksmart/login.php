<?php
session_start();
require_once 'config/database.php';

// Jika sudah login, redirect sesuai role
if (isset($_SESSION['user'])) {
    header("Location: /lksmart/index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Semua field wajib diisi!";
    } else {
        // Enkripsi password menggunakan MD5 sesuai standar lomba
        $hashed_password = md5($password);

        $stmt = $pdo->prepare("SELECT * FROM tbl_user WHERE username = ? AND password = ?");
        $stmt->execute([$username, $hashed_password]);
        $user = $stmt->fetch();

        if ($user) {
            // Simpan data user ke session
            $_SESSION['user'] = [
                'id_user'   => $user['id_user'],
                'tipe_user' => $user['tipe_user'],
                'nama'      => $user['nama']
            ];

            // Catat log login
            $log_stmt = $pdo->prepare("INSERT INTO tbl_log (aktivitas, id_user) VALUES ('Login', ?)");
            $log_stmt->execute([$user['id_user']]);

            // Redirect sesuai role
            header("Location: /lksmart/index.php");
            exit;
        } else {
            $error = "Username atau password yang anda masukkan tidak sesuai!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LKS Mart</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="login-container">
    <div class="login-left">
        <h1>LKS MART</h1>
        <div class="store-icon">🏪</div>
    </div>
    <div class="login-right">
        <h2>Sign In</h2>
        <p>Enter your username and password to sign in!</p>
        
        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username*</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label for="password">Password*</label>
                <input type="password" id="password" name="password" placeholder="Min. 8 characters" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Login</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
        <div class="footer-text">LKSMart@2026</div>
    </div>
</div>

</body>
</html>
