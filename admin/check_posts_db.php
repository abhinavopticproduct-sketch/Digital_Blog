<?php
require_once __DIR__ . '/../config/db.php';
$conn->query("DESCRIBE posts") ? print_r($conn->query("DESCRIBE posts")->fetch_all(MYSQLI_ASSOC)) : print("Error");
?>
