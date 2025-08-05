<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connection.php';
require_once 'config.php'; 

$lang = $_SESSION['lang'] ?? 'en';

// penyesuaian bahasa
$type_col = $lang === 'id' ? 'contact_type_id' : 'contact_type_en';

$sql = "SELECT $type_col AS type, contact_detail, icon_svg FROM company_contact";
$result = $conn->query($sql);

$contact_options = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $contact_options[] = $row;
    }
}
?>

<!-- Contact Options Start -->
<section class="bg-white">
  <div class="container mx-auto px-6 py-12 md:py-24">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
      <?php
      $delay = 0;
      foreach ($contact_options as $contact): ?>
        <div data-aos="fade-right" data-aos-delay="<?= $delay ?>" class="bg-gray-100 rounded-xl text-center w-full px-6 py-12">
          <div class="flex items-center justify-center mb-4">
            <?= $contact['icon_svg'] ?>
          </div>
          <h3 class="font-bold text-lg text-black"><?= htmlspecialchars($contact['type']) ?></h3>
          <p class="text-gray-600 mt-2"><?= htmlspecialchars($contact['contact_detail']) ?></p>
        </div>
      <?php
        $delay += 200;
      endforeach; ?>
    </div>
  </div>
</section>
