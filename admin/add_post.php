<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";

/* ===== HANDLE FORM SUBMIT ===== */
if (isset($_POST['submit'])) {

    $title    = trim($_POST['title']);
    $content  = trim($_POST['content']);
    $category = trim($_POST['category']);

    /* SEO SLUG */
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $title));
    $slug = trim($slug, '-');

    /* AUTO POSITION */
    $posResult = $conn->query("SELECT MAX(position) AS max_pos FROM posts");
    $posRow = $posResult->fetch_assoc();
    $position = ($posRow['max_pos'] ?? 0) + 1;

    /* IMAGE UPLOAD */
    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];

    $uploadDir = __DIR__ . "/../assets/images/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $imageFinal = time() . "_" . basename($image);

    if (!move_uploaded_file($tmp, $uploadDir . $imageFinal)) {
        die("❌ Image upload failed");
    }

    /* INSERT POST */
    $stmt = $conn->prepare(
        "INSERT INTO posts (title, slug, content, category, image, position)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "sssssi",
        $title,
        $slug,
        $content,
        $category,
        $imageFinal,
        $position
    );

    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Post</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">← Dashboard</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Add New Blog Post</h4>
                </div>

                <div class="card-body">
                    <form method="post" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea name="content" rows="6" class="form-control" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Featured Image</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="submit" class="btn btn-success">
                                Publish Post
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
