<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";

/* Role Check */
$isSuperAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'super_admin');

/* Stats - Posts */
$postRes = $conn->query("SELECT COUNT(*) total FROM posts");
$posts = $postRes ? $postRes->fetch_assoc()['total'] : 0;

/* Stats - Leads */
$leads = 0;
if ($isSuperAdmin) {
    $leadRes = $conn->query("SELECT COUNT(*) total FROM leads");
    $leads = $leadRes ? $leadRes->fetch_assoc()['total'] : 0;
}

/* CHART DATA: Posts by Category */
$catData = [];
$catRes = $conn->query("SELECT category, COUNT(*) as count FROM posts GROUP BY category");
if ($catRes) {
    while($row = $catRes->fetch_assoc()) {
        $catData[] = $row;
    }
}

/* CHART DATA: Leads Trend (Last 7 Days) - Super Admin Only */
$leadsTrend = [];
if ($isSuperAdmin) {
    // Note: Assuming leads has 'created_at' datetime column
    $trendSql = "
        SELECT DATE(created_at) as date, COUNT(*) as count 
        FROM leads 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
        GROUP BY DATE(created_at) 
        ORDER BY date ASC
    ";
    $trendRes = $conn->query($trendSql);
    if ($trendRes) {
        while($row = $trendRes->fetch_assoc()) {
            $leadsTrend[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Digital Growth</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
    z-index: 1000;
}

.sidebar h4 {
    color: #fff;
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    color: #cbd5e1;
    text-decoration: none;
    padding: 12px 15px;
    display: block;
    border-radius: 8px;
    margin-bottom: 8px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #2563eb;
    color: #fff;
}

/* ===== CONTENT ===== */
.content {
    margin-left: 260px;
    padding: 30px;
}

/* ===== STAT CARDS ===== */
.stat-card {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,.05);
    border: none;
    position: relative;
    overflow: hidden;
    height: 100%;
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-card.blue {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}

.stat-card.green {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.stat-card h6 {
    opacity: 0.9;
    font-size: 0.9rem;
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-card h2 {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
}

.stat-card i {
    position: absolute;
    right: 20px;
    bottom: 20px;
    font-size: 4rem;
    opacity: 0.2;
}

/* ===== CHARTS ===== */
.chart-container {
    background: white;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 5px 15px rgba(0,0,0,.05);
    height: 100%;
}

.footer {
    font-size: 0.85rem;
    color: #6b7280;
}

/* ===== DARK MODE ===== */
body.dark {
    background: #0f172a;
    color: #e5e7eb;
}

body.dark .content {
    background: #0f172a;
}

body.dark .stat-card {
    background: #1e293b;
    color: #e5e7eb;
}
/* Keep gradients in dark mode but maybe adjust borders/shadows if needed */
body.dark .stat-card.blue {
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
}
body.dark .stat-card.green {
    background: linear-gradient(135deg, #059669, #047857);
}

body.dark .chart-container {
    background: #1e293b;
    box-shadow: none;
}

body.dark .sidebar {
    background: linear-gradient(180deg,#020617,#020617);
}

body.dark .sidebar a {
    color: #94a3b8;
}

body.dark .sidebar a:hover,
body.dark .sidebar a.active {
    background: #334155;
    color: #fff;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>Digital Growth</h4>

    <a href="dashboard.php" class="active">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="add_post.php">
        <i class="bi bi-pencil-square"></i> Add Post
    </a>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'super_admin'): ?>
    <a href="posts.php">
        <i class="bi bi-folder2-open"></i> Manage Posts
    </a>

    <a href="leads.php">
        <i class="bi bi-envelope-paper"></i> Leads
    </a>

    <a href="manage_users.php">
        <i class="bi bi-people"></i> Manage Users
    </a>
    <?php endif; ?>

    <a href="../index.php" target="_blank">
        <i class="bi bi-globe"></i> View Website
    </a>

    <button id="darkToggle" class="btn btn-outline-light w-100 mt-3">
        🌙 Dark Mode
    </button>

    <hr style="border-color:#374151">

    <a href="logout.php" class="text-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>

<!-- CONTENT -->
<div class="content">

    <h2 class="fw-bold mb-4">Dashboard</h2>

    <div class="row g-4 mb-5">
        <!-- Posts Card -->
        <div class="col-md-6 col-lg-4">
            <div class="stat-card blue">
                <h6>Total Posts</h6>
                <h2><?= $posts ?></h2>
                <i class="bi bi-file-text"></i>
            </div>
        </div>

        <!-- Leads Card -->
        <?php if ($isSuperAdmin): ?>
        <div class="col-md-6 col-lg-4">
            <div class="stat-card green">
                <h6>Total Leads</h6>
                <h2><?= $leads ?></h2>
                <i class="bi bi-people"></i>
            </div>
        </div>
        <?php endif; ?>

        <!-- Welcome Card -->
        <div class="col-md-12 col-lg-4">
            <div class="stat-card">
                <h6 class="text-muted text-uppercase">Logged in as</h6>
                <h3 class="fw-bold text-dark mt-2"><?= htmlspecialchars($_SESSION['admin']) ?></h3>
                <span class="badge bg-secondary"><?= $isSuperAdmin ? 'Super Admin' : 'Admin' ?></span>
            </div>
        </div>
    </div>

    <!-- CHARTS ROW -->
    <div class="row g-4 mb-4">
        
        <!-- Chart: Posts by Category (Visible to All) -->
        <div class="col-md-6">
            <div class="chart-container">
                <h5 class="fw-bold mb-4">Content Distribution</h5>
                <canvas id="postsChart"></canvas>
            </div>
        </div>

        <!-- Chart: Leads Trend (Super Admin Only) -->
        <?php if ($isSuperAdmin): ?>
        <div class="col-md-6">
            <div class="chart-container">
                <h5 class="fw-bold mb-4">Leads Growth (Last 7 Days)</h5>
                <canvas id="leadsChart"></canvas>
            </div>
        </div>
        <?php else: ?>
        <div class="col-md-6">
            <div class="chart-container d-flex align-items-center justify-content-center text-center">
                <div>
                    <i class="bi bi-lock-fill text-muted" style="font-size:3rem"></i>
                    <h5 class="mt-3 text-muted">Leads Analytics Restricted</h5>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- RECENT ACTIVITY ROW -->
    <div class="row g-4 mb-4">
        
        <!-- Recent Posts (Visible to All) -->
        <div class="<?= $isSuperAdmin ? 'col-md-6' : 'col-12' ?>">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-file-text me-2"></i> Recent Posts</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recentPostsSql = "SELECT * FROM posts ORDER BY id DESC LIMIT 5";
                                $recentPosts = $conn->query($recentPostsSql);
                                if ($recentPosts && $recentPosts->num_rows > 0):
                                    while ($p = $recentPosts->fetch_assoc()):
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($p['image'])): ?>
                                                <img src="../assets/images/<?= htmlspecialchars($p['image']) ?>" 
                                                     class="rounded me-2" 
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="rounded me-2 bg-secondary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; color: white;">
                                                    <i class="bi bi-image"></i>
                                                </div>
                                            <?php endif; ?>
                                            <span class="text-truncate" style="max-width: 150px;"><?= htmlspecialchars($p['title']) ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($p['category']) ?></span></td>
                                    <td class="text-end">
                                        <a href="edit_post.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; 
                                else: ?>
                                <tr><td colspan="3" class="text-center text-muted py-3">No posts found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center">
                    <a href="<?= $isSuperAdmin ? 'posts.php' : 'add_post.php' ?>" class="text-decoration-none small">View All Posts &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Recent Leads (Super Admin Only) -->
        <?php if ($isSuperAdmin): ?>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-envelope-paper me-2"></i> Recent Leads</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Date</th>
                                    <th class="text-end">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recentLeadsSql = "SELECT * FROM leads ORDER BY created_at DESC LIMIT 5";
                                $recentLeads = $conn->query($recentLeadsSql);
                                if ($recentLeads && $recentLeads->num_rows > 0):
                                    while ($l = $recentLeads->fetch_assoc()):
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($l['name']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($l['email']) ?></small>
                                    </td>
                                    <td><small><?= date('M j, Y', strtotime($l['created_at'])) ?></small></td>
                                    <td class="text-end">
                                        <a href="leads.php" class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; 
                                else: ?>
                                <tr><td colspan="3" class="text-center text-muted py-3">No leads found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center">
                    <a href="leads.php" class="text-decoration-none small">View All Leads &rarr;</a>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <div class="text-center footer mt-5">
        © <?= date('Y') ?> Digital Growth Admin Panel
    </div>

</div>

<!-- DARK MODE & CHART SCRIPT -->
<script>
// --- Dark Mode ---
const toggleBtn = document.getElementById("darkToggle");
const body = document.body;

if (localStorage.getItem("adminDark") === "on") {
    body.classList.add("dark");
    toggleBtn.innerText = "☀️ Light Mode";
}

toggleBtn.addEventListener("click", () => {
    body.classList.toggle("dark");
    if (body.classList.contains("dark")) {
        localStorage.setItem("adminDark", "on");
        toggleBtn.innerText = "☀️ Light Mode";
    } else {
        localStorage.setItem("adminDark", "off");
        toggleBtn.innerText = "🌙 Dark Mode";
    }
    // Update charts if strictly necessary (usually Chart.js handles CSS colors well if configured, but keeping it simple)
});

// --- Data from PHP ---
const postsData = <?= json_encode($catData) ?>;
const leadsData = <?= json_encode($leadsTrend) ?>;

// --- Chart Defaults ---
Chart.defaults.font.family = "'Segoe UI', sans-serif";
Chart.defaults.color = '#64748b';

// --- Posts Chart (Doughnut) ---
new Chart(document.getElementById('postsChart'), {
    type: 'doughnut',
    data: {
        labels: postsData.map(d => d.category || 'Uncategorized'),
        datasets: [{
            data: postsData.map(d => d.count),
            backgroundColor: [
                '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        },
        cutout: '70%'
    }
});

// --- Leads Chart (Line) - Only init if data exists ---
if (leadsData.length > 0 && document.getElementById('leadsChart')) {
    new Chart(document.getElementById('leadsChart'), {
        type: 'line',
        data: {
            labels: leadsData.map(d => d.date),
            datasets: [{
                label: 'New Leads',
                data: leadsData.map(d => d.count),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [2, 4] } },
                x: { grid: { display: false } }
            }
        }
    });
}
</script>

</body>
</html>
