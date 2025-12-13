<?php
session_start();

// Jika sudah login, redirect ke index
if (isset($_SESSION['user_name'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // HARDCODED CREDENTIALS
    // Username: admin
    // Password: 123
    if ($username === 'admin' && $password === '123') {
        $_SESSION['user_name'] = "Administrator"; // Bisa diganti nama lain jika mau
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header h3 {
            font-weight: 700;
            color: #333;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #764ba2;
        }
        .btn-login {
            background: #764ba2;
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: #5b3a7d;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <h3>📚 Pustaka Login</h3>
            <p class="text-muted small">Silakan masuk untuk mengelola perpustakaan</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center p-2 mb-3 small">
                <?= $error ?>
            </div>
        <?php endif; ?>
        

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-uppercase text-muted">Username</label>
                <input type="text" name="username" class="form-control bg-light" placeholder="Masukan username" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-uppercase text-muted">Password</label>
                <input type="password" name="password" class="form-control bg-light" placeholder="Masukan password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-login rounded-3">MASUK SEKARANG</button>
        </form>
        
        <div class="text-center mt-4">
            <small class="text-muted">Gunakan <b>admin</b> / <b>123</b></small>
        </div>
    </div>

</body>
</html>
