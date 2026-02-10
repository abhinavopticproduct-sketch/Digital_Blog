<?php
require_once __DIR__ . "/config/db.php";

if (!isset($_GET['q'])) {
    exit;
}

$q = trim($_GET['q']);

if (strlen($q) < 2) {
    exit;
}

$q = mysqli_real_escape_string($conn, $q);

$query = "
    SELECT title, slug 
    FROM posts 
    WHERE title LIKE '%$q%' 
    ORDER BY position ASC 
    LIMIT 5
";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<a href="post.php?slug=' . $row['slug'] . '" class="list-group-item list-group-item-action">'
            . htmlspecialchars($row['title']) .
        '</a>';
    }
}
