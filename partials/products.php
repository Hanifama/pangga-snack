<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connection.php';

require_once 'config.php'; 

$lang = $_SESSION['lang'] ?? 'en';

// kolom nama berdasarkan bahasa
$name_col = $lang === 'id' ? 'name_id' : 'name_en';

// Query produk, ambil hanya beberapa field dasar (id, nama, gambar)
$sql = "SELECT id, name_id, name_en, image_path FROM products ORDER BY id ASC";

$result = $conn->query($sql);

$products = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

?>

<section class="bg-white">
    <div class="container mx-auto px-6 py-12 md:py-24">
        <h1 data-aos="fade-up" class="font-bold text-black text-2xl md:text-4xl text-center">
            <?= $lang === 'id' ? 'Produk Kami' : 'Our Product' ?>
        </h1>
        <p data-aos="fade-up" data-aos-delay="200" class="font-semibold text-black text-base md:text-lg text-center mt-6">
            <?= $lang === 'id' ? 'Semua produk dibuat menggunakan teknik penggorengan vakum canggih.' : 'All products are crafted using state-of-the-art vacuum frying techniques.' ?>
        </p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-15">
            <?php foreach ($products as $index => $product): ?>
                <?php
                $h3Text = $lang === 'id' ? $product['name_id'] : $product['name_en'];
                $pText = $lang === 'id' ? $product['name_en'] : $product['name_id'];
                ?>
                <a href="<?= $base_url ?>/detail-product.php?id=<?= $product['id'] ?>">
                    <div data-aos="fade-up" data-aos-delay="<?= $index * 200 ?>" class="group">
                        <img src="<?= htmlspecialchars($base_url . $product['image_path']) ?>" alt="<?= htmlspecialchars($product['name_id'] ?? '') ?>" class="w-full aspect-[5/6] object-cover rounded-lg group-hover:scale-105" />
                        <h3 class="font-semibold text-lg text-black group-hover:text-[var(--red-color)] mt-4"><?= htmlspecialchars($h3Text) ?></h3>
                        <p class="text-xs text-black"><?= htmlspecialchars($pText) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>

        </div>
        <a href="/products.php" class="group border border-[var(--red-color)] rounded-full flex flex-row items-center justify-center w-fit px-6 py-1.5 mx-auto mt-15 gap-4 hover:bg-[var(--red-color)] hover:gap-8">
            <div class="font-semibold text-[var(--red-color)] text-base group-hover:text-white">
                <?= $lang === 'id' ? 'Lihat Produk Lainnya' : 'More Product' ?>
            </div>
            <i class="fa-solid fa-chevron-right text-[var(--red-color)] text-sm group-hover:text-white"></i>
        </a>
    </div>
</section>