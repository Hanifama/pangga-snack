<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

$lang = $_SESSION['lang'] ?? 'en';

$texts = [
    'en' => [
        'title' => 'Contact Us',
        'desc' => 'Have questions or feedback? Feel free to reach out — we’d love to hear from you!',
        'button' => 'Send Message',
        'banner_heading' => 'Contact Us'
    ],
    'id' => [
        'title' => 'Kontak Kami',
        'desc' => 'Punya pertanyaan atau masukan? Jangan ragu untuk menghubungi kami — kami siap membantu Anda!',
        'button' => 'Kirim Pesan',
        'banner_heading' => 'Kontak Kami'
    ]
];


$t = $texts[$lang];
?>

<section>
    <div class="relative">
        <div
            class="py-32 text-center bg-bottom"
            style="background-image: url('<?= $base_url ?>/assets/images/contact-us-banner.png'); background-size: cover; background-position: bottom;">
            <span class="font-semibold text-4xl text-white"><?= htmlspecialchars($t['banner_heading']) ?></span>
        </div>
    </div>
</section>