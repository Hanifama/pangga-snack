<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connection.php';

require_once 'config.php'; 

// Ambil bahasa dari session 
$lang = $_SESSION['lang'] ?? 'en';

// Query data dari DB
$sql = "SELECT * FROM brand_profile WHERE id = 1 LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $brand = $result->fetch_assoc();
}

// Pilih field sesuai bahasa
$main_title = $brand['main_title_' . $lang];
$sub_title = $brand['sub_title_' . $lang];
$description = $brand['description_' . $lang];
?>

<section class="bg-white">
    <div class="container mx-auto px-6 py-12 md:py-24">
        <h1 data-aos="fade-up" class="font-bold text-[var(--red-color)] text-2xl md:text-4xl text-center">
            <?= $main_title ?>
        </h1>

        <img data-aos="fade-up" data-aos-delay="300" src="<?= htmlspecialchars($base_url . '/' . $brand['profile_image_url']) ?>" alt="profile panggasnack" class="w-full md:w-3/4 aspect-video object-cover mx-auto mt-12" />
        <div class="grid grid-cols-1 md:grid-cols-2 mt-8 md:mt-15 gap-9">
            <h3 data-aos="fade-right" class="font-bold text-xl md:text-3xl text-black"><?= htmlspecialchars($sub_title) ?></h3>
            <div data-aos="fade-left">
                <?= $description ?>
            </div>
        </div>
    </div>
</section>