<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connection.php';  
require_once 'config.php'; 

$lang = $_SESSION['lang'] ?? 'en';

// kolom judul dan subtitle sesuai bahasa
$title_col = $lang === 'id' ? 'title_id' : 'title_en';
$subtitle_col = $lang === 'id' ? 'subtitle_id' : 'subtitle_en';

// Query untuk ambil semua lokasi
$sql = "SELECT iframe_src, $title_col AS title, $subtitle_col AS subtitle FROM locations_products ORDER BY id ASC";
$result = $conn->query($sql);

$locations = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $locations[] = $row;
    }
} else {
    // fallback kalau tidak ada data, bisa tetap pakai array statis atau kosong
    $locations = [];
}

// Set iframe awal (default lokasi pertama jika ada)
$initial_iframe_src = !empty($locations) ? $locations[0]['iframe_src'] : '';

$title = $lang === 'en' ? 'Find Pangga Near You' : 'Temukan Pangga Terdekat';
$subtitle = $lang === 'en' ? 'Looking specific product location' : 'Cari lokasi produk tertentu';
$selectTitle = $lang === 'en' ? 'Select an available location' : 'Pilih lokasi yang tersedia';

?>

<section class="bg-white">
    <div class="container mx-auto px-6 pt-12 pb-6 md:pt-24 md:pb-6">
        <h1 data-aos="fade-up" class="font-bold text-black text-2xl md:text-4xl text-center"><?= htmlspecialchars($title) ?></h1>
        <p data-aos="fade-up" data-aos-delay="200" class="font-semibold text-black text-base md:text-lg text-center mt-6"><?= htmlspecialchars($subtitle) ?></p>
        <div data-aos="fade-up" data-aos-delay="400" class="mt-15 w-full bg-gray-200 h-[500px]">
            <iframe id="iframe-map" src="<?= htmlspecialchars($initial_iframe_src) ?>" class="w-full h-[500px] rounded-lg" style="border:0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>

    <div class="bg-[var(--red-color)]">
        <div class="container mx-auto px-6 py-12 md:py-24">
            <h1 data-aos="fade-up" class="font-bold text-white text-2xl md:text-4xl text-center"><?= htmlspecialchars($selectTitle) ?></h1>
            <div data-aos="fade-up" data-aos-delay="200" id="locations" class="mt-6">
                <div class="swiper h-32">
                    <div class="swiper-wrapper">
                        <?php foreach ($locations as $loc): ?>
                            <div class="swiper-slide">
                                <button type="button" data-map-src="<?= htmlspecialchars($loc['iframe_src']) ?>" class="w-full bg-white rounded-full px-6 py-2 flex flex-row items-center gap-3 active:bg-white/90 cursor-pointer">
                                    <i class="fa-regular fa-user text-[var(--red-color)]"></i>
                                    <div class="text-[var(--red-color)]">
                                        <div class="font-bold text-sm text-start"><?= htmlspecialchars($loc['title']) ?></div>
                                        <div class="text-xs"><?= htmlspecialchars($loc['subtitle']) ?></div>
                                    </div>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="relative">
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <img src="<?= $base_url ?>/assets/images/product-choose.png" class="w-full h-auto object-cover" />
</section>

<script>
    // Script untuk ganti iframe src saat klik tombol lokasi
    document.querySelectorAll('#locations button').forEach(button => {
        button.addEventListener('click', () => {
            const iframeSrc = button.getAttribute('data-map-src');
            document.getElementById('iframe-map').src = iframeSrc;
        });
    });
</script>