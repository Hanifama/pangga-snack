<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php'; 

$lang = $_SESSION['lang'] ?? 'en';

$texts = [
    'en' => [
        'heading' => 'Our Story',
    ],
    'id' => [
        'heading' => 'Cerita Kami',
    ]
];

$t = $texts[$lang];
?>

<!-- Our Video Company Start -->
<section class="bg-[var(--skyblue-color)]">
  <div class="container mx-auto px-6 py-12 md:py-24">
    <h1 data-aos="fade-up" class="font-bold text-black text-2xl md:text-4xl text-center">
      <?= htmlspecialchars($t['heading']) ?>
    </h1>
    <div data-aos="fade-up" data-aos-delay="200" class="mt-15">
      <iframe class="w-full aspect-video rounded-xl"
        src="https://www.youtube.com/embed/mlbch74sfG4?si=Lt5GCR9j62y2Q1sA"
        title="YouTube video player"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        referrerpolicy="strict-origin-when-cross-origin"
        allowfullscreen>
      </iframe>
    </div>
  </div>
</section>
<!-- Our Video Company End -->
