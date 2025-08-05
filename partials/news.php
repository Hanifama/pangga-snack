<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connection.php';
require_once 'config.php'; 

$lang = $_SESSION['lang'] ?? 'en';

// kolom yang digunakan berdasarkan bahasa
$title_col = $lang === 'id' ? 'title_id' : 'title_en';
$summary_col = $lang === 'id' ? 'summary_id' : 'summary_en';

$sql = "SELECT thumbnail_path, $title_col AS title, $summary_col AS summary, publish_date FROM news_blog ORDER BY publish_date ASC";
$result = $conn->query($sql);

$news_blog = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $news_blog[] = $row;
    }
}
?>

<section class="bg-white">
  <div class="container mx-auto px-6 py-12 md:py-24">
    <h1 data-aos="fade-up" class="font-bold text-black text-2xl md:text-4xl text-center">
      <?= $lang === 'id' ? 'Berita' : 'News' ?>
    </h1>
    <p data-aos="fade-up" data-aos-delay="200" class="font-semibold text-black text-sm md:text-xl text-center mt-6">
      <?= $lang === 'id' ? 'Berita dan blog terbaru tentang Pangga Snack' : 'The latest news and blog about Pangga Snack' ?>
    </p>

    <?php if (!empty($news_blog)): ?>
      <?php $first = array_shift($news_blog); ?>
      <div data-aos="fade-up" data-aos-delay="400" class="group flex flex-col md:flex-row items-start mt-15 cursor-pointer">
        <div class="flex-1 rounded-lg overflow-hidden">
          <img src="<?= $base_url . '/' . $first['thumbnail_path'] ?>" alt="Thumbnail" class="w-full h-full object-cover rounded-lg group-hover:scale-110" />
        </div>
        <div class="flex-1 p-6">
          <h3 class="font-semibold text-2xl text-black"><?= htmlspecialchars($first['title']) ?></h3>
          <small class="text-gray-400"><?= date("d F Y", strtotime($first['publish_date'])) ?></small>
          <p class="text-base text-gray-600 line-clamp-3"><?= htmlspecialchars($first['summary']) ?></p>
          <div class="flex flex-row items-center gap-4 mt-4">
            <a href="#" class="text-[var(--red-color)] text-sm font-semibold"><?= $lang === 'id' ? 'Baca Selengkapnya' : 'Read More' ?></a>
            <i class="fa-solid fa-chevron-right text-[var(--red-color)] text-sm"></i>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-12 mt-6">
        <?php
        $delay = 0;
        foreach ($news_blog as $item):
        ?>
          <div data-aos="fade-down" data-aos-delay="<?= $delay ?>" class="group hover:scale-102 cursor-pointer">
            <a href="#">
              <div class="w-full h-48 rounded-lg overflow-hidden">
                <img src="<?= $base_url . '/' . $item['thumbnail_path'] ?>" alt="Thumbnail" class="w-full h-full object-cover rounded-lg group-hover:scale-110" />
              </div>
              <h3 class="font-semibold text-lg text-black mt-4"><?= htmlspecialchars($item['title']) ?></h3>
              <small class="text-gray-400"><?= date("d F Y", strtotime($item['publish_date'])) ?></small>
              <p class="text-sm text-gray-600 line-clamp-3"><?= htmlspecialchars($item['summary']) ?></p>
              <div class="flex flex-row items-center gap-4 mt-4">
                <a href="#" class="text-[var(--red-color)] text-sm font-semibold"><?= $lang === 'id' ? 'Baca Selengkapnya' : 'Read More' ?></a>
                <i class="fa-solid fa-chevron-right text-[var(--red-color)] text-sm"></i>
              </div>
            </a>
          </div>
        <?php
          $delay += 200;
        endforeach;
        ?>
      </div>
    <?php else: ?>
      <p class="text-center mt-10 text-gray-600"><?= $lang === 'id' ? 'Belum ada berita.' : 'No news available yet.' ?></p>
    <?php endif; ?>
  </div>
</section>
