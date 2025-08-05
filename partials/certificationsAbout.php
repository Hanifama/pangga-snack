<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connection.php';
require_once 'config.php'; 

$lang = $_SESSION['lang'] ?? 'en';
$column_name = $lang === 'id' ? 'name_id' : 'name_en';

$sql = "SELECT image_url, alt_text, $column_name AS name 
        FROM certifications 
        WHERE image_url LIKE '%certificate-%'
        ORDER BY display_order ASC";

$result = $conn->query($sql);

$certifications = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $certifications[] = $row;
    }
}

$texts = [
    'en' => [
        'heading' => 'Our Certificate',
        'description' => 'As a leading vacuum-fried healthy snacks Pangga Snack have received various certifications from different organizations',
    ],
    'id' => [
        'heading' => 'Sertifikasi Kami',
        'description' => 'Sebagai camilan sehat dengan proses vacuum frying, Pangga Snack telah menerima berbagai sertifikasi dari berbagai organisasi',
    ],
];

$t = $texts[$lang];
?>

<!-- Our Certificate Start -->
<section class="bg-white">
  <div class="container mx-auto px-6 pt-12 pb-6 md:pt-24 md:pb-6">
    <h1 data-aos="fade-up" class="font-bold text-black text-2xl md:text-4xl text-center">
      <?= htmlspecialchars($t['heading']) ?>
    </h1>
    <p data-aos="fade-up" data-aos-delay="200" class="font-semibold text-black text-base md:text-lg text-center mt-6">
      <?= htmlspecialchars($t['description']) ?>
    </p>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-15">
      <?php $delay = 0; ?>
      <?php foreach ($certifications as $cert): ?>
        <img
          data-aos="fade-up"
          data-aos-delay="<?= $delay ?>"
          src="<?= $base_url . $cert['image_url'] ?>"
          alt="<?= htmlspecialchars($cert['alt_text']) ?>"
          class="w-full h-auto object-contain"
        />
        <?php $delay += 200; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<!-- Our Certificate End -->
