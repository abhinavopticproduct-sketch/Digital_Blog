<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/config/db.php";

/* Fetch posts ordered by position */
$query = "SELECT * FROM posts ORDER BY position ASC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

include "header.php";
?>

<div class="container mt-5">

    <!-- HERO SECTION -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">Welcome to <?php echo $SITE_NAME; ?></h1>
        <p class="text-muted">
            Learn SEO, Content Marketing & Growth Strategies
        </p>
    </div>

    <!-- BLOG POSTS -->
    <div class="row">
        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-4 mb-4" data-aos="fade-up">

                    <div class="card shadow-sm h-100 blog-card">

                        <!-- ✅ CLICKABLE IMAGE -->
                        <a href="post.php?slug=<?= urlencode($row['slug']) ?>">
                            <img
                                src="assets/images/<?= htmlspecialchars($row['image']) ?>"
                                class="card-img-top blog-img"
                                alt="<?= htmlspecialchars($row['title']) ?>"
                            >
                        </a>

                        <div class="card-body d-flex flex-column">

                            <span class="badge bg-primary mb-2">
                                <?= htmlspecialchars($row['category']) ?>
                            </span>

                            <!-- OPTIONAL: clickable title -->
                            <h5 class="card-title">
                                <a
                                    href="post.php?slug=<?= urlencode($row['slug']) ?>"
                                    class="text-decoration-none"
                                >
                                    <?= htmlspecialchars($row['title']) ?>
                                </a>
                            </h5>

                            <p class="card-text">
                                <?= substr(strip_tags($row['content']), 0, 120) ?>...
                            </p>

                        </div>

                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12 text-center">
                <p class="text-muted">No posts available.</p>
            </div>
        <?php } ?>
    </div>

</div>

<?php include "footer.php"; ?>
