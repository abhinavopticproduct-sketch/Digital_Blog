<?php
session_start();

// BLOCK UNAUTHORIZED ACCESS
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['role'] !== 'super_admin') {
    header("Location: dashboard.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";
include "../header.php";

// FETCH LEADS
$result = mysqli_query($conn, "SELECT * FROM leads ORDER BY created_at DESC");
?>

<h2 class="mb-4">📩 Contact Leads</h2>

<?php if (mysqli_num_rows($result) === 0): ?>
    <div class="alert alert-info">No leads yet.</div>
<?php else: ?>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php endif; ?>

<a href="dashboard.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>

<?php include "../footer.php"; ?>
