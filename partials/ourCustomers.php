<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = $_SESSION['lang'] ?? 'en';
$alt_col = $lang === 'id' ? 'alt_text_id' : 'alt_text_en';

// Ambil data pelanggan ltr dan rtl secara terpisah
$sql_ltr = "SELECT image_path, $alt_col AS alt_text FROM customers WHERE image_path LIKE '%cust-ltr%' ORDER BY id ASC";
$sql_rtl = "SELECT image_path, $alt_col AS alt_text FROM customers WHERE image_path LIKE '%cust-rtl%' ORDER BY id ASC";

$result_ltr = $conn->query($sql_ltr);
$customers_ltr = $result_ltr && $result_ltr->num_rows > 0 ? $result_ltr->fetch_all(MYSQLI_ASSOC) : [];

$result_rtl = $conn->query($sql_rtl);
$customers_rtl = $result_rtl && $result_rtl->num_rows > 0 ? $result_rtl->fetch_all(MYSQLI_ASSOC) : [];
?>


<section class="bg-white">
  <div data-aos="fade-up" class="container mx-auto px-6 py-12 md:py-24">
    <h1 class="font-bold text-black text-2xl md:text-4xl text-center">
      <?= $lang === 'id' ? 'Pelanggan Kami' : 'Our Customers' ?>
    </h1>

    <div id="customer-ltr" class="mt-15">
      <div class="swiper">
        <div class="swiper-wrapper">
          <?php foreach ($customers_ltr as $cust): ?>
            <div class="swiper-slide">
              <img src="<?= htmlspecialchars($base_url . $cust['image_path']) ?>" alt="<?= htmlspecialchars($cust['alt_text']) ?>" class="w-18 md:w-32 h-18 md:h-32 mx-auto object-cover" />
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div id="customer-rtl" class="mt-6">
      <div class="swiper">
        <div class="swiper-wrapper">
          <?php foreach ($customers_rtl as $cust): ?>
            <div class="swiper-slide">
              <img src="<?= htmlspecialchars($base_url . $cust['image_path']) ?>" alt="<?= htmlspecialchars($cust['alt_text']) ?>" class="w-18 md:w-32 h-18 md:h-32 mx-auto object-cover" />
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
