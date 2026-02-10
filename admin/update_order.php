<?php
require_once "../config/db.php";

$id = (int)$_POST['id'];
$position = (int)$_POST['position'];

$conn->query("UPDATE posts SET position=$position WHERE id=$id");

header("Location: posts.php");
exit;
