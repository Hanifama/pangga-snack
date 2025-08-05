<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php'; 

$lang = $_SESSION['lang'] ?? 'en';

$texts = [
    'en' => [
        'title' => 'About Us',
        'desc' => 'Discover the story behind Pangga Snack – from our passion for real fruit to our commitment to healthy and delicious snacks.',
        'button' => "Learn more",
        'banner_heading' => 'About Us'
    ],
    'id' => [
        'title' => 'Tentang Kami',
        'desc' => 'Kenali lebih dekat cerita di balik Pangga Snack – dari semangat kami pada buah asli hingga komitmen kami untuk camilan sehat dan lezat.',
        'button' => 'Pelajari lebih lanjut',
        'banner_heading' => 'Tentang Kami'
    ]
];



$t = $texts[$lang];
?>

<section>
    <div class="relative">
        <div
            class="py-32 text-center"
            style="background-image: url('<?= $base_url ?>/assets/images/about-us-banner.png');">
            <span class="font-semibold text-4xl text-white"><?= htmlspecialchars($t['banner_heading']) ?></span>
        </div>
    </div>
</section>