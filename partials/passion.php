<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = $_SESSION['lang'] ?? 'en';

$title_col = $lang === 'id' ? 'title_id' : 'title_en';
$desc_col = $lang === 'id' ? 'description_id' : 'description_en';

$sql = "SELECT image_url, $title_col AS title, $desc_col AS description FROM passions ORDER BY display_order ASC";
$result = $conn->query($sql);

$passions = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $passions[] = $row;
    }
}
?>

<section class="bg-[var(--lime-color)]">
  <div class="container mx-auto px-6 py-12 md:py-24">
    <h1 data-aos="fade-up" class="font-bold text-black text-2xl md:text-4xl text-center">
      <?= $lang === 'id' 
          ? 'Setiap produk mencerminkan semangat kami untuk keunggulan' 
          : 'Every product reflects our passion for excellence' ?>
    </h1>
    <p data-aos="fade-up" data-aos-delay="200" class="font-semibold text-black text-sm md:text-xl text-center mt-6">
      <?= $lang === 'id' 
          ? 'Setiap gigitan adalah bukti dedikasi kami pada kualitas dan keaslian' 
          : 'Every bite is a testament to our dedication to quality and authenticity' ?>
    </p>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-12 mt-15">
      <?php $delay = 0; ?>
      <?php foreach ($passions as $passion): ?>
        <div data-aos="fade-right" data-aos-delay="<?= $delay ?>" class="flex flex-row items-start gap-6">
          <img src="<?= htmlspecialchars($base_url . $passion['image_url']) ?>" alt="<?= htmlspecialchars($passion['title']) ?>" class="w-24 h-24 object-contain" />
          <div>
            <h3 class="font-bold text-xl text-black"><?= htmlspecialchars($passion['title']) ?></h3>
            <p class="mt-2 text-sm text-black"><?= htmlspecialchars($passion['description']) ?></p>
          </div>
        </div>
        <?php $delay += 200; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
