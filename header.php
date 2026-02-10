<?php
$SITE_NAME = "Digital Growth";
$SITE_TAGLINE = "SEO & Digital Marketing Insights";

/* Detect current page */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $SITE_NAME; ?></title>

    <!-- Theme Script (Avoid FOUC) -->
    <script>
        (() => {
            const getStoredTheme = () => localStorage.getItem('theme')
            const getPreferredTheme = () => {
                const storedTheme = getStoredTheme()
                if (storedTheme) {
                    return storedTheme
                }
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
            }

            const setTheme = theme => {
                if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.setAttribute('data-bs-theme', 'dark')
                } else {
                    document.documentElement.setAttribute('data-bs-theme', theme)
                }
            }

            setTheme(getPreferredTheme())
        })()
    </script>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- AOS Scroll Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        .navbar-brand {
            font-weight: bold;
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            width: 0;
            height: 2px;
            background: currentColor;
            left: 0;
            bottom: -4px;
            transition: width .3s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .search-input {
            border-radius: 20px;
            padding-left: 15px;
        }

        .search-btn {
            border-radius: 20px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg border-bottom sticky-top" style="background-color: var(--bs-body-bg);">
    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="/digital_blog/index.php">
            <i class="bi bi-rocket-takeoff-fill text-primary"></i>
            <?php echo $SITE_NAME; ?>
        </a>

        <!-- MOBILE TOGGLE -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="navMenu">

            <!-- LEFT MENU -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage == 'index.php') ? 'active' : '' ?>"
                       href="/digital_blog/index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage == 'blog.php' || $currentPage == 'post.php') ? 'active' : '' ?>"
                       href="/digital_blog/blog.php">
                        Blogs
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage == 'contact.php') ? 'active' : '' ?>"
                       href="/digital_blog/contact.php">
                        Contact
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                
                <!-- THEME TOGGLE -->
                <button class="btn btn-link nav-link px-2 text-decoration-none" id="bd-theme" type="button">
                    <i class="bi bi-moon-stars-fill" id="theme-icon"></i>
                </button>

                <div class="vr mx-2 opacity-50"></div>

                <!-- SEARCH -->
                <form class="d-flex" action="/digital_blog/blog.php" method="get">
                    <input class="form-control form-control-sm me-2 search-input"
                           type="search"
                           name="search"
                           placeholder="Search...">
                </form>

                <!-- ADMIN LOGIN BUTTON -->
                <a href="/digital_blog/admin/login.php"
                   class="btn btn-primary btn-sm rounded-pill px-3">
                    Admin
                </a>
            </div>

        </div>
    </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Theme Toggle Logic -->
<script>
    (() => {
        const getStoredTheme = () => localStorage.getItem('theme')
        const setStoredTheme = theme => localStorage.setItem('theme', theme)
        const getPreferredTheme = () => {
            const storedTheme = getStoredTheme()
            if (storedTheme) {
                return storedTheme
            }
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
        }

        const setTheme = theme => {
            if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-bs-theme', 'dark')
            } else {
                document.documentElement.setAttribute('data-bs-theme', theme)
            }
        }

        const showActiveTheme = (theme) => {
            const icon = document.querySelector('#theme-icon')
            if (!icon) return;
            
            if (theme === 'dark') {
                icon.classList.remove('bi-sun-fill')
                icon.classList.add('bi-moon-stars-fill')
            } else {
                icon.classList.remove('bi-moon-stars-fill')
                icon.classList.add('bi-sun-fill')
            }
        }

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
            const storedTheme = getStoredTheme()
            if (storedTheme !== 'light' && storedTheme !== 'dark') {
                setTheme(getPreferredTheme())
            }
        })

        window.addEventListener('DOMContentLoaded', () => {
            const themeToggle = document.querySelector('#bd-theme')
            if(!themeToggle) return;

            // Initial set
            const currentTheme = getPreferredTheme();
            showActiveTheme(currentTheme);

            themeToggle.addEventListener('click', () => {
                const activeTheme = document.documentElement.getAttribute('data-bs-theme')
                const newTheme = activeTheme === 'dark' ? 'light' : 'dark'
                
                setStoredTheme(newTheme)
                setTheme(newTheme)
                showActiveTheme(newTheme)
            })
        })
    })()
</script>

</body>
</html>
