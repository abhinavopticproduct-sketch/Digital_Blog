<?php
header("Content-Type: application/xml; charset=utf-8");

require_once __DIR__ . "/config/db.php";

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    <!-- Homepage -->
    <url>
        <loc>https://digitalblog.xo.je/</loc>
        <priority>1.0</priority>
        <changefreq>daily</changefreq>
    </url>

<?php
$result = mysqli_query($conn, "SELECT slug, updated_at FROM posts WHERE slug IS NOT NULL");

while ($row = mysqli_fetch_assoc($result)) {
?>
    <url>
        <loc>https://digitalblog.xo.je/<?php echo htmlspecialchars($row['slug']); ?></loc>
        <lastmod><?php echo date('Y-m-d', strtotime($row['updated_at'] ?? date('Y-m-d'))); ?></lastmod>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
    </url>
<?php } ?>

</urlset>
