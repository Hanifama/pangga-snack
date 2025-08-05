<?php
session_start();

require_once 'config.php'; 

// Handle bahasa dari dropdown
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lang'])) {
  $lang = $_POST['lang'];
  if (in_array($lang, ['en', 'id'])) {
    $_SESSION['lang'] = $lang;
  }
  // Redirect supaya form POST tidak di-resubmit saat refresh
  header("Location: " . ($_SERVER['HTTP_REFERER'] ?? $base_url . "/index.php"));
  exit;
}

// bahasa dari session
$lang = $_SESSION['lang'] ?? 'en';

// Teks bahasa
$text = [
  'en' => [
    'home' => 'Home',
    'products' => 'Products',
    'blog' => 'News & Blog',
    'about' => 'About us',
    'contact' => 'Contact us',
    'search' => 'Search',
  ],
  'id' => [
    'home' => 'Beranda',
    'products' => 'Produk',
    'blog' => 'Berita & Blog',
    'about' => 'Tentang Kami',
    'contact' => 'Kontak',
    'search' => 'Cari',
  ],
];
?>

<nav class="sticky top-0 w-full bg-white/70 z-10 backdrop-blur-md">
  <div class="container mx-auto">
    <div class="flex flex-row items-center justify-between px-3 md:px-6 py-1 md:py-3">
      <a href="<?= $base_url ?>/index.php">
        <img src="<?= $base_url ?>/assets/logo/logo.png" alt="logo" class="h-16 object-contain" />
      </a>
      <!-- Desktop Version Navigation Start -->
      <div class="hidden md:flex flex-row items-center gap-8">
        <a href="<?= $base_url ?>/" class="text-gray-700 hover:text-gray-900"><?= $text[$lang]['home'] ?></a>
        <a href="<?= $base_url ?>/products" class="text-gray-700 hover:text-gray-900"><?= $text[$lang]['products'] ?></a>
        <a href="<?= $base_url ?>/blog" class="text-gray-700 hover:text-gray-900"><?= $text[$lang]['blog'] ?></a>
        <a href="<?= $base_url ?>/about-us" class="text-gray-700 hover:text-gray-900"><?= $text[$lang]['about'] ?></a>
        <a href="<?= $base_url ?>/contact-us" class="text-gray-700 hover:text-gray-900"><?= $text[$lang]['contact'] ?></a>
      </div>
      <div class="hidden md:flex flex-row items-center gap-4">
        <button class="border border-[var(--red-color)] rounded-lg p-2 flex flex-row items-center justify-between gap-14 cursor-pointer">
          <div class="text-[var(--red-color)]/40 text-sm"><?= $text[$lang]['search'] ?></div>
          <i class="fa-solid fa-magnifying-glass text-[var(--red-color)]"></i>
        </button>
        <form method="post" id="language-form" class="bg-[var(--red-color)] pr-3 rounded-lg">
          <select name="lang" onchange="document.getElementById('language-form').submit()" class="bg-[var(--red-color)] text-white outline-none text-sm p-2.5 rounded-lg cursor-pointer">
            <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>EN</option>
            <option value="id" <?= $lang === 'id' ? 'selected' : '' ?>>ID</option>
          </select>
        </form>
      </div>
      <!-- Desktop Version Navigation End -->

      <!-- Mobile Version Navigation Start -->
      <button data-target="sidebar" class="md:hidden flex flex-row items-center justify-center gap-2 bg-[var(--red-color)] text-white rounded-md w-12 h-12 active:bg-[var(--red-color)]/80 cursor-pointer">
        <i class="fa-solid fa-bars text-xl"></i>
        <span class="sr-only">Menu</span>
      </button>
      <!-- Sidebar -->
      <div id="sidebar" class="md:hidden fixed top-0 -right-100 w-3/4 h-400 bg-[var(--red-color)] shadow shadow-lg z-20">
        <div id="btn-close-sidebar" class="mt-4 mx-auto flex flex-row items-center justify-end p-4">
          <i class="fa-solid fa-xmark text-white text-2xl"></i>
        </div>
        <div class="flex flex-col gap-4 pl-6">
          <a href="<?= $base_url ?>/" class="text-white px-6 py-3 bg-white/30 rounded-l-md"><?= $text[$lang]['home'] ?></a>
          <a href="<?= $base_url ?>/products" class="text-white"><?= $text[$lang]['products'] ?></a>
          <a href="<?= $base_url ?>/blog" class="text-white"><?= $text[$lang]['blog'] ?></a>
          <a href="<?= $base_url ?>/about-us" class="text-white"><?= $text[$lang]['about'] ?></a>
          <a href="<?= $base_url ?>/contact-us" class="text-white"><?= $text[$lang]['contact'] ?></a>
        </div>
      </div>
      <!-- Mobile Version Navigation End -->
    </div>
  </div>
</nav>
