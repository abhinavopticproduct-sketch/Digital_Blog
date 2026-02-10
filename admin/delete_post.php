<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['role'] !== 'super_admin') {
    header("Location: dashboard.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";

if (!isset($_GET['id'])) {
    header("Location: posts.php");
    exit;
}

$id = (int) $_GET['id'];

/* Delete image first */
$stmt = $conn->prepare("SELECT image FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();

if ($row && file_exists("../assets/images/" . $row['image'])) {
    unlink("../assets/images/" . $row['image']);
}

/* Delete post */
$stmt = $conn->prepare("DELETE FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: posts.php");
exit;
