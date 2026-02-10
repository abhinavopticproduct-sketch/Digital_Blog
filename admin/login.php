<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . "/../config/db.php";

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = md5($_POST['password']); // keep MD5 as your DB uses it

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username=? AND password=? LIMIT 1"
    );
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $_SESSION['admin'] = $username;
        $_SESSION['role']  = $row['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | Digital Growth</title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root {
    --primary-color: #4f46e5;
    --primary-hover: #4338ca;
    --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    --card-bg: rgba(255, 255, 255, 0.05);
    --card-border: rgba(255, 255, 255, 0.1);
    --input-bg: rgba(255, 255, 255, 0.05);
    --input-border: rgba(255, 255, 255, 0.1);
    --text-main: #ffffff;
    --text-muted: #94a3b8;
}

body {
    min-height: 100vh;
    background: var(--bg-gradient);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Outfit', sans-serif;
    color: var(--text-main);
    overflow: hidden;
    position: relative;
}

/* Background Accents */
body::before, body::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    filter: blur(80px);
    z-index: -1;
    opacity: 0.4;
}
body::before {
    background: #4f46e5;
    top: -50px;
    left: -50px;
}
body::after {
    background: #ec4899;
    bottom: -50px;
    right: -50px;
}

.login-card {
    width: 100%;
    max-width: 400px;
    padding: 3rem 2.5rem;
    background: var(--card-bg);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid var(--card-border);
    border-radius: 24px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    animation: fadeInUp 0.6s ease-out forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.brand-icon {
    font-size: 2.5rem;
    background: linear-gradient(135deg, #4f46e5, #ec4899);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 0.5rem;
    display: inline-block;
}

.login-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    letter-spacing: -0.025em;
}

.login-subtitle {
    color: var(--text-muted);
    font-size: 0.95rem;
    margin-bottom: 2rem;
}

.form-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-muted);
    margin-bottom: 0.5rem;
}

.form-control {
    background: var(--input-bg);
    border: 1px solid var(--input-border);
    color: #fff;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    font-size: 0.95rem;
    transition: all 0.2s;
}

.form-control:focus {
    background: rgba(255, 255, 255, 0.1);
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    color: #fff;
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.3);
}

.input-group-text {
    background: var(--input-bg);
    border: 1px solid var(--input-border);
    border-right: none;
    color: var(--text-muted);
    border-radius: 12px 0 0 12px;
}
.input-group .form-control {
    border-left: none;
}

.btn-login {
    background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
    color: white;
    font-weight: 600;
    padding: 0.875rem;
    border-radius: 12px;
    border: none;
    width: 100%;
    margin-top: 1rem;
    transition: transform 0.2s, box-shadow 0.2s;
    letter-spacing: 0.025em;
}

.btn-login:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 20px -10px rgba(79, 70, 229, 0.5);
    background: linear-gradient(135deg, #4338ca 0%, #3730a3 100%);
}

.btn-login:active {
    transform: translateY(0);
}

.alert {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    border-radius: 12px;
    font-size: 0.9rem;
    backdrop-filter: blur(10px);
}

.footer-text {
    text-align: center;
    margin-top: 2rem;
    color: rgba(255, 255, 255, 0.3);
    font-size: 0.8rem;
}
</style>
</head>

<body>

<div class="login-card text-center">

    <div class="mb-2">
        <i class="bi bi-shield-check brand-icon"></i>
    </div>
    <h1 class="login-title">Welcome Back</h1>
    <p class="login-subtitle">Enter your credentials to access the admin panel</p>

    <?php if ($error): ?>
        <div class="alert mb-4">
            <i class="bi bi-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="text-start">

        <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-group">
                <input type="text" name="username" class="form-control" placeholder="Enter your username" required autofocus>
                <span class="input-group-text bg-transparent border-start-0 text-white-50" style="border-radius: 0 12px 12px 0; border-left: none;">
                    <i class="bi bi-person"></i>
                </span>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <div class="input-group">
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                <span class="input-group-text bg-transparent border-start-0 text-white-50" style="border-radius: 0 12px 12px 0; border-left: none;">
                    <i class="bi bi-lock"></i>
                </span>
            </div>
        </div>

        <button type="submit" name="login" class="btn btn-login">
            Sign In
        </button>

    </form>

    <div class="footer-text">
        &copy; <?= date('Y') ?> Digital Growth. All rights reserved.
    </div>

</div>

</body>
</html>
