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

$id = (int) $_GET['id'];

/* Fetch existing post */
$postQuery = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
$post = mysqli_fetch_assoc($postQuery);

if (isset($_POST['update'])) {

    $title    = trim($_POST['title']);
    $content  = trim($_POST['content']);
    $category = trim($_POST['category']);
    $position = (int) $_POST['position'];

    /* SLUG */
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $title));
    $slug = trim($slug, '-');

    /* IMAGE HANDLING */
    if (!empty($_FILES['image']['name'])) {

        $imageName = time() . "_" . $_FILES['image']['name'];
        $tmp       = $_FILES['image']['tmp_name'];
        $path      = __DIR__ . "/../assets/images/" . $imageName;

        move_uploaded_file($tmp, $path);

    } else {
        // keep old image
        $imageName = $post['image'];
    }

    /* UPDATE QUERY */
    $stmt = $conn->prepare(
        "UPDATE posts 
         SET title=?, slug=?, content=?, category=?, image=?, position=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "sssssii",
        $title,
        $slug,
        $content,
        $category,
        $imageName,
        $position,
        $id
    );

    $stmt->execute();
    $stmt->close();

    header("Location: posts.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Edit Post</h3>

    <form method="post" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="6"><?= htmlspecialchars($post['content']) ?></textarea>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <input type="text" name="category" value="<?= htmlspecialchars($post['category']) ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Post Order</label>
            <input type="number" name="position" value="<?= $post['position'] ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Current Image</label><br>
            <img src="../assets/images/<?= $post['image'] ?>" width="150" class="rounded shadow">
        </div>

        <div class="mb-3">
            <label>Change Image (optional)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button name="update" class="btn btn-success">
            Update Post
        </button>

        <a href="posts.php" class="btn btn-secondary">
            Cancel
        </a>

    </form>
</div>

</body>
</html>
