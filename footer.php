<footer class="bg-dark text-white mt-5">
    <div class="container py-3 text-center">
        <p class="mb-0">&copy; <?= date('Y') ?> <?php echo $SITE_NAME; ?>
</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
/* Post Image */
.post-image {
    height: 420px;
    object-fit: cover;
}

/* Post Content */
.post-content {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #333;
}

/* Button Hover Effects */
.btn {
    transition: all 0.3s ease-in-out;
}

.btn-read {
    font-weight: 600;
    letter-spacing: 0.5px;
}

.btn-read:hover {
    background-color: #000;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
}

/* Card Hover */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

/* Badge hover */
.badge {
    transition: 0.3s;
}

.badge:hover {
    transform: scale(1.08);
}
</style>
<!-- AOS Scroll Animation -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true
  });
</script>
<script>
const searchInput = document.getElementById("searchInput");
const searchResults = document.getElementById("searchResults");

searchInput.addEventListener("keyup", function () {
    const query = this.value.trim();

    if (query.length < 2) {
        searchResults.style.display = "none";
        searchResults.innerHTML = "";
        return;
    }

    fetch("search_suggestions.php?q=" + encodeURIComponent(query))
        .then(response => response.text())
        .then(data => {
            if (data.trim() !== "") {
                searchResults.innerHTML = data;
                searchResults.style.display = "block";
            } else {
                searchResults.style.display = "none";
            }
        });
});

// Hide dropdown when clicking outside
document.addEventListener("click", function (e) {
    if (!searchInput.contains(e.target)) {
        searchResults.style.display = "none";
    }
});
</script>
</body>
</html>
