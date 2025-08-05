<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connection.php';
require_once 'config.php';

$lang = $_SESSION['lang'] ?? 'en';

$name_col = $lang === 'id' ? 'name_id' : 'name_en';
$desc_col = $lang === 'id' ? 'ingredients_id' : 'ingredients_en';

$sql = "SELECT id, name_id, name_en, net_weight, ingredients_id, ingredients_en, image_path FROM products ORDER BY id ASC";
$result = $conn->query($sql);

$products = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

$labels = [
    'en' => [
        'ingredients' => 'Ingredients:',
        'net_weight' => 'Net Weight:',
    ],
    'id' => [
        'ingredients' => 'Bahan:',
        'net_weight' => 'Netto:',
    ],
];

$ingredients_label = $labels[$lang]['ingredients'] ?? $labels['en']['ingredients'];
$net_weight_label = $labels[$lang]['net_weight'] ?? $labels['en']['net_weight'];
?>

<section id="our-product" class="bg-white">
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
                $h3Text = htmlspecialchars($product[$name_col]);
                $pText = htmlspecialchars($lang === 'id' ? $product['name_en'] : $product['name_id']);
                $netWeight = htmlspecialchars($product['net_weight']);
                $ingredients = htmlspecialchars($product[$desc_col]);
                $imgSrc = $base_url . $product['image_path'];
                ?>
                <a href="<?= $base_url ?>/detail-product.php?id=<?= $product['id'] ?>">
                    <div data-aos="fade-up" data-aos-delay="<?= $index * 200 ?>" class="group">
                        <img src="<?= $imgSrc ?>" alt="<?= $h3Text ?>" class="w-full aspect-[5/6] object-cover rounded-lg group-hover:scale-105" />
                        <h3 class="font-semibold text-lg text-black group-hover:text-[var(--red-color)] mt-4"><?= $h3Text ?></h3>
                        <p class="text-xs text-black"><?= $pText ?></p>
                        <?php if (!empty($netWeight)): ?>
                            <div class="bg-[var(--red-color)]/20 rounded-md mt-1 px-2 w-fit">
                                <span class="text-xs text-[var(--red-color)]"><?= $net_weight_label ?> <b><?= htmlspecialchars($product['net_weight']) ?></b></span>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($ingredients)): ?>
                            <div class="bg-[var(--red-color)]/20 rounded-md mt-1 px-2 w-fit">
                                <span class="text-xs text-[var(--red-color)]"><?= $ingredients_label ?> <b><?= htmlspecialchars($product[$desc_col]) ?></b></span>
                            </div>
                        <?php endif; ?>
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