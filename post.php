<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/config/db.php";

if (!isset($_GET['slug']) || empty($_GET['slug'])) {
    die("Post not found.");
}

$slug = mysqli_real_escape_string($conn, $_GET['slug']);

$query = "SELECT * FROM posts WHERE slug='$slug' LIMIT 1";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Post not found.");
}

$post = mysqli_fetch_assoc($result);

include "header.php";
?>

<div class="container mt-5">

    <!-- POST HERO -->
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow-lg border-0">

                <!-- FEATURED IMAGE -->
                <img
                    src="assets/images/<?= htmlspecialchars($post['image']) ?>"
                    class="card-img-top post-image"
                    alt="<?= htmlspecialchars($post['title']) ?>"
                    data-aos="zoom-in"   <!-- ✅ ADDED -->
                >

                <div class="card-body p-5">

                    <!-- CATEGORY -->
                    <span class="badge bg-primary mb-3" data-aos="fade-down">
                        <?= htmlspecialchars($post['category']) ?>
                    </span>

                    <!-- TITLE -->
                    <h1 class="fw-bold mb-3" data-aos="fade-right">
                        <?= htmlspecialchars($post['title']) ?>
                    </h1>

                    <!-- META -->
                    <p class="text-muted mb-4" data-aos="fade-left">
                        Published on <?= date("F d, Y") ?>
                    </p>

                    <!-- CONTENT -->
                    <div class="post-content" data-aos="fade-up">
                        <?= nl2br($post['content']) ?>
                    </div>

                    <!-- BACK BUTTON -->
                    <div class="mt-5" data-aos="fade-up">
                        <a href="index.php" class="btn btn-dark btn-read">
                            ← Back to Blog
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<?php include "footer.php"; ?>
