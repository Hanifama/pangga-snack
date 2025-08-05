<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = $_SESSION['lang'] ?? 'en';

$title_col = $lang === 'id' ? 'title_id' : 'title_en';
$desc_col = $lang === 'id' ? 'description_id' : 'description_en';

$sql = "SELECT $title_col AS title, $desc_col AS description, year FROM company_history ORDER BY year ASC";
$result = $conn->query($sql);

$histories = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $histories[] = $row;
    }
}
?>

<section class="bg-[url(assets/images/bg-history.png)] bg-cover bg-center">
  <div data-aos="fade-up" class="container mx-auto px-6 py-12 md:py-24">
    <h1 class="font-bold text-white text-2xl md:text-4xl text-center">
      <?= $lang === 'id' ? 'Sejarah Perusahaan' : 'Company History' ?>
    </h1>
    <p class="font-semibold text-white text-xl text-center mt-6">
      <?= $lang === 'id' ? 'Perjalanan perusahaan kami sejak 2018' : 'Our company since 2018' ?>
    </p>

    <div class="mt-15 text-white space-y-6">
      <?php foreach ($histories as $history): ?>
        <div>
          <?= $history['description'] // sudah mengandung <p> jadi jangan htmlspecialchars ?>
        </div>
      <?php endforeach; ?>
    </div>

    <a href="#" class="group border border-white rounded-full flex flex-row items-center justify-center w-fit px-6 py-1.5 mx-auto mt-15 gap-4 hover:bg-white hover:gap-8">
      <div class="font-semibold text-white text-base group-hover:text-black">
        <?= $lang === 'id' ? 'Baca Selengkapnya' : 'Read More' ?>
      </div>
      <i class="fa-solid fa-chevron-right text-white text-sm group-hover:text-black"></i>
    </a>
  </div>
</section>
