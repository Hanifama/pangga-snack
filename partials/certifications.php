<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = $_SESSION['lang'] ?? 'en';
$column_name = $lang === 'id' ? 'name_id' : 'name_en';

$sql = "SELECT image_url, alt_text, $column_name AS name 
        FROM certifications 
        WHERE image_url LIKE '%certified-%'
        ORDER BY display_order ASC";

$result = $conn->query($sql);

$certifications = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $certifications[] = $row;
    }
}
?>

<section class="bg-[var(--skyblue-color)]">
  <div class="container mx-auto px-6 py-12 md:py-24">
    <h1 data-aos="fade-up" class="font-bold text-black text-2xl md:text-4xl text-center">
      <?= $lang === 'id' ? 'Sertifikasi yang Dimiliki' : 'Certification has earned' ?>
    </h1>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-15">
      <?php $delay = 0; ?>
      <?php foreach ($certifications as $cert): ?>
        <div data-aos="fade-up" data-aos-delay="<?= $delay ?>" class="group flex flex-col items-center justify-center gap-4">
          <img src="<?= $base_url . $cert['image_url'] ?>" alt="<?= htmlspecialchars($cert['alt_text']) ?>" class="w-28 h-28 object-contain group-hover:-translate-y-3" />
          <p class="font-semibold text lg text-black"><?= htmlspecialchars($cert['name']) ?></p>
        </div>
        <?php $delay += 200; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
