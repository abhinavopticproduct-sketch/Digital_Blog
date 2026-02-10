<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['admin']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$success = "";

if (isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    // Check if user exists
    $check = $conn->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $error = "Username already exists.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $password, $role);
        if ($stmt->execute()) {
            $success = "User created successfully!";
        } else {
            $error = "Database error.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add User | Digital Growth</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
/* ===== BASE ===== */
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .3s, color .3s;
}

.add-user-card {
    width: 100%;
    max-width: 500px;
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 20px 40px rgba(0,0,0,.1);
    border: none;
}

.form-control, .form-select {
    padding: 0.75rem 1rem;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

.form-control:focus, .form-select:focus {
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    border-color: #2563eb;
}

.btn-primary {
    padding: 0.75rem;
    border-radius: 8px;
    font-weight: 600;
}

.header-icon {
    width: 60px;
    height: 60px;
    background: #eff6ff;
    color: #2563eb;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    margin: 0 auto 1.5rem;
}

/* ===== DARK MODE ===== */
body.dark { background: #0f172a; }
body.dark .add-user-card { background: #1e293b; color: #fff; }
body.dark .form-control, body.dark .form-select { 
    background: #0f172a; 
    border-color: #334155; 
    color: #e5e7eb; 
}
body.dark .header-icon { background: #334155; color: #60a5fa; }
</style>
</head>
<body>

<div class="add-user-card">
    
    <div class="text-center mb-4">
        <div class="header-icon">
            <i class="bi bi-person-plus-fill"></i>
        </div>
        <h3 class="fw-bold">Create New User</h3>
        <p class="text-muted">Fill in the details to add a new administrator</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger border-0 shadow-sm text-center">
            <i class="bi bi-exclamation-circle-fill me-2"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success border-0 shadow-sm text-center">
            <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($success) ?>
        </div>
        <div class="text-center mb-4">
            <a href="manage_users.php" class="btn btn-outline-success">Return to User List</a>
        </div>
    <?php else: ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label fw-semibold text-muted small text-uppercase">Username</label>
            <input type="text" name="username" class="form-control" placeholder="e.g. johndoe" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold text-muted small text-uppercase">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold text-muted small text-uppercase">Role Assignment</label>
            <select name="role" class="form-select">
                <option value="admin">Admin (Restricted)</option>
                <option value="super_admin">Super Admin (Full Access)</option>
            </select>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" name="add_user" class="btn btn-primary">
                Create User Account
            </button>
            <a href="manage_users.php" class="btn btn-link text-decoration-none text-muted">
                Cancel
            </a>
        </div>
    </form>

    <?php endif; ?>

</div>

<script>
if (localStorage.getItem("adminDark") === "on") {
    document.body.classList.add("dark");
}
</script>

</body>
</html>
