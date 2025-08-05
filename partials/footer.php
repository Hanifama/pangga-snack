<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php'; 

$lang = $_SESSION['lang'] ?? 'en';

$texts = [
    'en' => [
        'product' => 'PRODUCT',
        'locator' => 'PRODUCT LOCATOR',
        'about' => 'ABOUT US',
        'privacy' => 'PRIVACY POLICY',
        'terms' => 'TERMS OF USE',
        'contact' => 'CONTACT US',
        'careers' => 'CAREERS',
        'faq' => 'FAQ',
        'get_in_touch' => 'Get in touch with',
        'signup_news' => 'Sign up for news on all things Panggasnack.',
        'placeholder_email' => 'Enter your email',
        'signup' => 'Sign Up',
    ],
    'id' => [
        'product' => 'PRODUK',
        'locator' => 'LOKASI PRODUK',
        'about' => 'TENTANG KAMI',
        'privacy' => 'KEBIJAKAN PRIVASI',
        'terms' => 'SYARAT & KETENTUAN',
        'contact' => 'HUBUNGI KAMI',
        'careers' => 'KARIR',
        'faq' => 'FAQ',
        'get_in_touch' => 'Hubungi',
        'signup_news' => 'Daftar untuk mendapatkan informasi terbaru seputar Panggasnack.',
        'placeholder_email' => 'Masukkan email Anda',
        'signup' => 'Daftar',
    ]
];
$t = $texts[$lang];
?>

<footer class="bg-white">
  <div class="max-w-5xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 md:grid-cols-6 gap-8 md:gap-4">
      <div>
        <img src="<?= $base_url ?>/assets/logo/logo.png" alt="..." class="w-1/3 md:w-full h-auto object-contain" />
      </div>
      <div>
        <ul class="font-semibold text-sm text-[var(--red-color)]">
          <li><a href="#" class="hover:underline"><?= $t['product'] ?></a></li>
          <li><a href="#" class="hover:underline"><?= $t['locator'] ?></a></li>
          <li><a href="#" class="hover:underline"><?= $t['about'] ?></a></li>
        </ul>
      </div>
      <div class="md:col-span-2">
        <ul class="font-semibold text-sm text-[var(--red-color)]">
          <li><a href="#" class="hover:underline"><?= $t['privacy'] ?></a></li>
          <li><a href="#" class="hover:underline"><?= $t['terms'] ?></a></li>
          <li><a href="#" class="hover:underline"><?= $t['contact'] ?></a></li>
          <li><a href="#" class="hover:underline"><?= $t['careers'] ?></a></li>
          <li><a href="#" class="hover:underline"><?= $t['faq'] ?></a></li>
        </ul>
      </div>
      <div class="md:col-span-2 text-center md:text-start">
        <p class="font-medium text-[var(--red-color)]"><?= $t['get_in_touch'] ?> <b>Panggasnack</b>?</p>
        <small class="text-[var(--red-color)]"><?= $t['signup_news'] ?></small>
        <div class="flex flex-row items-center justify-center md:justify-start mt-2">
          <input type="email" name="email" placeholder="<?= $t['placeholder_email'] ?>" class="w-full rounded-l-full bg-white h-10 pl-6 border border-[var(--red-color)]" />
          <button type="submit" class="bg-[var(--red-color)] text-white font-semibold text-base h-10 pl-4 pr-6 hover:bg-[var(--red-color)]/80 cursor-pointer rounded-r-full"><?= $t['signup'] ?></button>
        </div>
        <div class="flex flex-row itemsc-center justify-center md:justify-start gap-8 mt-8 text-[var(--red-color)] text-3xl">
          <a href="#"><i class="fa-brands fa-instagram"></i></a>
          <a href="#"><i class="fa-brands fa-tiktok"></i></a>
          <a href="#"><i class="fa-brands fa-youtube"></i></a>
          <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>
    </div>
  </div>
</footer>
