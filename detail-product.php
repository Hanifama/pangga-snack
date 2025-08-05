<?php
require_once 'connection.php';

// Ambil id produk dari url
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($product_id <= 0) {
    // Redirect ke halaman produk atau error jika id tidak valid
    header('Location: /products.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Produk Pangga Snack</title>

    <link rel="icon" type="image/png" href="assets/logo/logo.png" />

    <meta name="description" content="Pangga Snack - Premium Indonesian fruit chips made from real, quality fruit. Discover our healthy, natural, and certified snacks." />
    <meta name="keywords" content="Pangga Snack, fruit chips, healthy snacks, Indonesian snacks, natural snacks, vacuum fried, certified snacks" />
    <meta name="author" content="Pangga Snack" />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://panggasnack.com/" />
    <meta property="og:title" content="Panggasnack" />
    <meta property="og:description" content="Pangga Snack - Premium Indonesian fruit chips made from real, quality fruit. Discover our healthy, natural, and certified snacks." />
    <meta property="og:image" content="https://panggasnack.com/assets/logo/logo.png" />

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="https://panggasnack.com/" />
    <meta name="twitter:title" content="Panggasnack" />
    <meta name="twitter:description" content="Pangga Snack - Premium Indonesian fruit chips made from real, quality fruit. Discover our healthy, natural, and certified snacks." />
    <meta name="twitter:image" content="https://panggasnack.com/assets/logo/logo.png" />

    <!-- Google / Schema.org -->
    <meta itemprop="name" content="Panggasnack" />
    <meta itemprop="description" content="Pangga Snack - Premium Indonesian fruit chips made from real, quality fruit. Discover our healthy, natural, and certified snacks." />
    <meta itemprop="image" content="https://panggasnack.com/assets/logo/logo.png" />

    <link rel="stylesheet" href="style.css" />

    <!-- Tailwind CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- AOS CDN -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Swipper CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Font Awesome Icon CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-white text-gray-800">
    <!-- Navbar -->
    <?php include 'partials/navbar.php'; ?>

    <!-- Banner Contact-Us -->
    <?php include 'partials/bannersProduct.php'; ?>

    <!-- detail product section -->
    <?php include 'partials/detailProduct.php'; ?>

    <!-- Listing product section -->
    <?php include 'partials/listingProducts.php'; ?>

    <!-- Map Products Section -->
    <?php include 'partials/sectionMapProducts.php'; ?>

    <!-- Footer Section -->
    <?php include 'partials/footer.php'; ?>


    <!--  -->
    <!--  -->
    <!-- Sidebar Toggle Mobile Navigation -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sidebar = document.getElementById("sidebar");
            const openBtn = document.querySelector('button[data-target="sidebar"]');
            const closeBtn = document.getElementById("btn-close-sidebar");

            openBtn.addEventListener("click", function() {
                sidebar.style.right = "0";
            });

            closeBtn.addEventListener("click", function() {
                sidebar.style.right = "-100vw";
            });
        });
    </script>

    <!-- Initialize AOS -->
    <script>
        AOS.init({
            duration: 1200,
            once: true,
        });
    </script>

    <!-- IFram Map -->
    <script>
        const iframe = document.getElementById("iframe-map");
        const buttons = document.querySelectorAll("#locations .swiper-slide button");

        buttons.forEach((button) => {
            button.addEventListener("click", () => {
                const src = button.getAttribute("data-map-src");
                iframe.src = src;
            });
        });
    </script>

    <!-- Swiper Location Selection -->
    <script>
        const swiper = new Swiper("#locations .swiper", {
            // Optional parameters
            slidesPerView: 4,
            spaceBetween: 30,
            direction: "horizontal",
            loop: true,
            breakpoints: {
                320: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 4,
                    spaceBetween: 30,
                },
            },

            // If we need pagination
            pagination: {
                el: ".swiper-pagination",
            },

            // Navigation arrows
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    </script>
</body>

</html>