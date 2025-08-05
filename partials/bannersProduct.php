<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php'; 
$lang = $_SESSION['lang'] ?? 'en';

$texts = [
    'en' => [
        'title' => 'natural<br />fruit snack',
        'desc' => 'Enjoy the sensation of healthy snacks of fruit chips with 7 flavors, once tried, you will be addicted!',
        'button' => "Let's go"
    ],
    'id' => [
        'title' => 'cemilan<br />buah alami',
        'desc' => 'Nikmati sensasi sehatnya cemilan keripik buah dengan 7 varian rasa, sekali coba pasti ketagihan!',
        'button' => 'Ayo coba'
    ]
];
$t = $texts[$lang];
?>

<section>
  <div class="relative">
    <img src="<?= $base_url ?>/assets/images/product-banner.png" class="w-full h-screen md:h-auto object-cover md:object-contain object-[80%] md:object-center" />
    <div class="absolute inset-0">
      <div class="container mx-auto px-6 flex items-start md:items-center h-full mt-12 md:mt-0">
        <div data-aos="fade-up" class="md:max-w-[60%]">
          <h1 class="font-bold text-[var(--red-color)] text-5xl md:text-8xl text-center md:text-left">
            <?= $t['title'] ?>
          </h1>
          <p class="text-[var(--red-color)] text-sm md:text-2xl text-center md:text-left mt-4 md:mt-0"><?= $t['desc'] ?></p>
          <a href="#our-product" class="w-fit mx-auto md:mx-0 mt-6 bg-[var(--red-color)] rounded-full px-6 py-2 flex flex-row items-center gap-4 hover:bg-[var(--red-color)]/80 cursor-pointer hover:gap-6">
            <div class="font-semibold text-base text-white"><?= $t['button'] ?></div>
            <i class="fa-solid fa-arrow-down text-white text-sm"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
