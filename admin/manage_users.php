<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['admin']) || $_SESSION['role'] !== 'super_admin') {
    header("Location: dashboard.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    // Prevent deleting self
    $currentUser = $_SESSION['admin'];
    
    // Check if the user to delete is the current user
    $check = $conn->query("SELECT username FROM users WHERE id=$id");
    $userToDelete = $check->fetch_assoc();

    if ($userToDelete && $userToDelete['username'] !== $currentUser) {
        $conn->query("DELETE FROM users WHERE id=$id");
        header("Location: manage_users.php");
        exit;
    } else {
        $error = "You cannot delete yourself!";
    }
}

// Fetch Users
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users | Digital Growth</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
/* ===== BASE ===== */
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
    transition: background .3s, color .3s;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 260px;
    height: 100vh;
    background: linear-gradient(180deg,#111827,#1f2937);
    position: fixed;
    top: 0;
    left: 0;
    padding: 20px;
}
.sidebar h4 { color: #fff; text-align: center; margin-bottom: 30px; }
.sidebar a {
    color: #cbd5e1;
    text-decoration: none;
    padding: 12px 15px;
    display: block;
    border-radius: 8px;
    margin-bottom: 8px;
}
.sidebar a:hover, .sidebar a.active {
    background: #2563eb;
    color: #fff;
}

/* ===== CONTENT ===== */
.content {
    margin-left: 260px;
    padding: 30px;
}

/* ===== CARDS & TABLE ===== */
.card-table {
    background: white;
    border-radius: 14px;
    padding: 0;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
    overflow: hidden;
    border: none;
}

.table thead th {
    background: #f8fafc;
    border-bottom: 2px solid #e2e8f0;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.8rem;
    padding: 15px 20px;
}

.table tbody td {
    padding: 15px 20px;
    vertical-align: middle;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
}

.user-icon {
    width: 40px;
    height: 40px;
    background: #eff6ff;
    color: #2563eb;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    font-size: 1.1rem;
}

/* ===== DARK MODE ===== */
body.dark { background: #0f172a; color: #e5e7eb; }
body.dark .content { background: #0f172a; }
body.dark .card-table { background: #1e293b; color: #e5e7eb; }
body.dark .table { color: #e5e7eb; }
body.dark .table thead th { background: #0f172a; border-color: #334155; color: #94a3b8; }
body.dark .table tbody td { border-color: #334155; color: #e5e7eb; }
body.dark .user-icon { background: #334155; color: #60a5fa; }
body.dark .sidebar { background: linear-gradient(180deg,#020617,#020617); }
</style>
</head>
<body>

<div class="sidebar">
    <h4>Digital Growth</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="add_post.php"><i class="bi bi-pencil-square"></i> Add Post</a>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'super_admin'): ?>
    <a href="posts.php"><i class="bi bi-folder2-open"></i> Manage Posts</a>
    <a href="leads.php"><i class="bi bi-envelope-paper"></i> Leads</a>
    <a href="manage_users.php" class="active"><i class="bi bi-people"></i> Manage Users</a>
    <?php endif; ?>
    <a href="../index.php" target="_blank"><i class="bi bi-globe"></i> View Website</a>
    <!-- Quick return or toggle if needed, using dashboard for toggle -->
    <a href="logout.php" class="text-danger mt-4"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manage Users</h2>
            <p class="text-muted mb-0">Overview of all system administrators</p>
        </div>
        <a href="add_user.php" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Add User
        </a>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger shadow-sm border-0"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card card-table">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="100">ID</th>
                        <th>User</th>
                        <th>Role</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><span class="text-muted">#<?= $row['id'] ?></span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="user-icon">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-bold"><?= htmlspecialchars($row['username']) ?></div>
                                    <?php if ($row['username'] === $_SESSION['admin']): ?>
                                        <div style="font-size:0.75rem" class="text-success">Current Session</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if ($row['role'] === 'super_admin'): ?>
                                <span class="badge rounded-pill bg-purple text-white px-3 py-2" style="background:#8b5cf6">
                                    <i class="bi bi-shield-fill-check me-1"></i> Super Admin
                                </span>
                            <?php else: ?>
                                <span class="badge rounded-pill bg-secondary px-3 py-2">
                                    <i class="bi bi-shield me-1"></i> Admin
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($row['username'] !== $_SESSION['admin']): ?>
                                <a href="manage_users.php?delete=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-outline-danger border-0 rounded-circle p-2" 
                                   title="Delete User"
                                   onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-muted small fst-italic me-2">Owner</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Apply Dark Mode if set
if (localStorage.getItem("adminDark") === "on") {
    document.body.classList.add("dark");
}
</script>

</body>
</html>
