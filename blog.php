<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/config/db.php";

/* SEARCH LOGIC */
$search = "";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = mysqli_real_escape_string($conn, trim($_GET['search']));

    $query = "
        SELECT * FROM posts
        WHERE title LIKE '%$search%'
           OR content LIKE '%$search%'
           OR category LIKE '%$search%'
        ORDER BY position ASC
    ";
} else {
    $query = "SELECT * FROM posts ORDER BY position ASC";
}

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

include "header.php";
?>

<div class="container mt-5">

    <!-- PAGE HEADING -->
    <div class="text-center mb-5">
        <?php if (!empty($search)) { ?>
            <h1 class="fw-bold">Search Results for: "<?= htmlspecialchars($search) ?>"</h1>
            <p class="text-muted">Showing matching blog posts</p>
        <?php } else { ?>
            <h1 class="fw-bold">All Blog Posts</h1>
            <p class="text-muted">Explore our latest articles</p>
        <?php } ?>
    </div>

    <!-- BLOG POSTS -->
    <div class="row">
        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-4 mb-4" data-aos="fade-up">
                    <div class="card shadow-sm h-100">

                        <!-- CLICKABLE IMAGE -->
                        <a href="post.php?slug=<?= urlencode($row['slug']) ?>">
                            <img
                                src="assets/images/<?= htmlspecialchars($row['image']) ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($row['title']) ?>"
                                style="height: 200px; object-fit: cover;"
                            >
                        </a>

                        <div class="card-body d-flex flex-column">

                            <span class="badge bg-primary mb-2">
                                <?= htmlspecialchars($row['category']) ?>
                            </span>

                            <h5 class="card-title">
                                <?= htmlspecialchars($row['title']) ?>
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
                <p class="text-muted fs-5">
                    ❌ No posts found matching "<strong><?= htmlspecialchars($search) ?></strong>"
                </p>
            </div>
        <?php } ?>
    </div>

</div>

<?php include "footer.php"; ?>
