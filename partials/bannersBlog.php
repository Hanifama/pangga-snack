<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

$lang = $_SESSION['lang'] ?? 'en';

$texts = [
    'en' => [
        'title' => 'News & Blog',
        'desc' => 'Stay updated with the latest news, tips, and interesting stories from Pangga Snack!',
        'button' => "Let's read",
        'banner_heading' => 'News & Blog'
    ],
    'id' => [
        'title' => 'Berita & Blog',
        'desc' => 'Dapatkan informasi terkini, tips menarik, dan cerita seru dari Pangga Snack!',
        'button' => 'Baca sekarang',
        'banner_heading' => 'Berita & Blog'
    ]
];


$t = $texts[$lang];
?>

<section>
    <div class="relative">
        <div
            class="py-32 text-center"
            style="background-image: url('<?= $base_url ?>/assets/images/blog-banner.png'); background-size: cover; background-position: center;">
            <span class="font-semibold text-4xl text-white"><?= htmlspecialchars($t['banner_heading']) ?></span>
        </div>
    </div>
</section>