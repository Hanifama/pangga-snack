<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connection.php';
require_once 'config.php';

$lang = $_SESSION['lang'] ?? 'en';

// Ambil id produk dari url
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($product_id <= 0) {
    // Redirect ke halaman produk atau error jika id tidak valid
    header('Location: /products.php');
    exit;
}

// Query produk berdasarkan id dulu
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: /products.php');
    exit;
}

$product = $result->fetch_assoc();

// Setelah dapat $product baru decode JSON-nya
$highlights = json_decode($product['highlights'], true);
$nutrition_facts = json_decode($product['nutrition_facts'], true);
$ingredients_list = json_decode($product['ingredients_list'], true);

// Tentukan nama kolom bahasa
$name_col = $lang === 'id' ? 'name_id' : 'name_en';
$other_name_col = ($name_col === 'name_en') ? 'name_id' : 'name_en';
$desc_col = $lang === 'id' ? 'description_id' : 'description_en';
$highlights_col = $lang === 'id' ? 'highlights_id' : 'highlights_en';
$nutrition_col = $lang === 'id' ? 'nutrition_facts_id' : 'nutrition_facts_en';
$ingredients_col = $lang === 'id' ? 'ingredients_id' : 'ingredients_en';
$ingredients_list_col = $lang === 'id' ? 'ingredients_list_id' : 'ingredients_list_en';
$availability_col = $lang === 'id' ? 'availability_id' : 'availability_en';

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
    <div data-aos="fade-up" class="container mx-auto px-6 py-12 md:py-24">
        <h1 class="font-bold text-black text-2xl md:text-4xl text-center">
            <?= htmlspecialchars($product[$name_col]) ?>
        </h1>
        <p class="font-semibold text-black text-base md:text-lg text-center mt-6">
            <?= $lang === 'id' ? 'Semua produk dibuat menggunakan teknik penggorengan vakum canggih.' : 'All products are crafted using state-of-the-art vacuum frying techniques.' ?>
        </p>

        <div class="flex flex-col md:flex-row items-start gap-6 mt-15">
            <div class="flex-1">
                <img src="<?= $base_url . htmlspecialchars($product['image_path']) ?>" class="w-full aspect-4/5 object-cover" alt="<?= htmlspecialchars($product[$name_col]) ?>" />
                <div class="flex flex-row items-center gap-1 mt-1">
                    <img src="<?= $base_url . htmlspecialchars($product['image_path']) ?>" class="w-[calc(33.3%-2px)] aspect-square object-cover" />
                    <img src="<?= $base_url . htmlspecialchars($product['image_path']) ?>" class="w-[calc(33.3%-2px)] aspect-square object-cover" />
                    <img src="<?= $base_url . htmlspecialchars($product['image_path']) ?>" class="w-[calc(33.3%-2px)] aspect-square object-cover" />
                </div>
            </div>

            <div class="flex-3">
                <h1 class="font-bold text-black text-2xl md:text-4xl text-start">
                    <?= htmlspecialchars($product[$name_col]) ?>
                </h1>
                <h3 class="mt-2 font-medium text-black text-lg md:text-2xl text-start">
                    <?= htmlspecialchars($product[$other_name_col]) ?>
                </h3>
                <div class="bg-[var(--red-color)]/20 rounded-md mt-2 px-2 w-fit">
                    <span class="text-xs text-[var(--red-color)]">
                        <?= $net_weight_label ?> <b><?= htmlspecialchars($product['net_weight']) ?></b>
                    </span>
                </div>
                <p class="mt-6"><?= nl2br(htmlspecialchars($product[$desc_col])) ?></p>

                <!-- Highlights -->
                <div class="mt-6">
                    <!-- <h5 class="font-semibold text-xl text-black mt-3"><?= $lang === 'id' ? 'Highlight' : 'Highlights' ?></h5> -->
                    <div class="grid grid-cols-4 items-start gap-6 mt-6">
                        <?php foreach ($highlights as $item): ?>
                            <div class="flex flex-col items-center justify-center gap-3 mt-6">
                                <img
                                    src="<?= htmlspecialchars($base_url . $item['icon']) ?>"
                                    alt="<?= htmlspecialchars($lang === 'id' ? $item['text_id'] : $item['text_en']) ?>"
                                    class="w-14 md:w-24 h-14 md:h-24" />
                                <p class="font-semibold text-xs md:text-base text-black text-center">
                                    <?= htmlspecialchars($lang === 'id' ? $item['text_id'] : $item['text_en']) ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>


                <hr class="mt-6" />

                <!-- Nutrition Facts -->
                <div class="mt-6">
                    <h5 class="font-semibold text-xl text-black mt-3">
                        <?= $lang === 'id' ? htmlspecialchars($nutrition_facts['serving_id']) : htmlspecialchars($nutrition_facts['serving_en']) ?>
                    </h5>
                    <div class="flex flex-row items-center gap-12 md:gap-32 mt-3">
                        <p><?= $lang === 'id' ? 'Total Energi :' : 'Total Energy :' ?></p>
                        <p class="font-semibold text-black">
                            <?= htmlspecialchars($lang === 'id' ? $nutrition_facts['energy_id'] : $nutrition_facts['energy_en']) ?>
                        </p>
                    </div>
                </div>

                <hr class="mt-6" />

                <!-- Ingredients List -->
                <div class="mt-6">
                    <!-- <h5 class="font-semibold text-xl text-black mt-3">
                        <?= $lang === 'id' ? 'Daftar Kandungan' : 'Ingredients List' ?>
                    </h5> -->
                    <div class="mt-3 overflow-x-auto">
                        <table class="w-full border-separate border-spacing-y-1 text-left">
                            <thead>
                                <tr>
                                    <th class="font-semibold text-base"><?= $lang === 'id' ? 'Nutrisi' : 'Nutrients' ?></th>
                                    <th class="font-semibold text-base">%AKG</th>
                                    <th class="font-semibold text-base">% <?= $lang === 'id' ? 'Harapan Konsumsi' : 'Daily Value' ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ingredients_list as $item): ?>
                                    <tr>
                                        <td class="text-sm"><?= htmlspecialchars($lang === 'id' ? $item['label_id'] : $item['label_en']) ?></td>
                                        <td class="text-sm"><?= htmlspecialchars($item['value']) ?></td>
                                        <td class="text-sm"><?= htmlspecialchars($lang === 'id' ? $item['percent_id'] : $item['percent_en']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>


                <hr class="mt-6" />

                <!-- Ingredients -->
                <div class="mt-6">
                    <h5 class="font-semibold text-xl text-black mt-3"><?= $lang === 'id' ? 'Bahan-bahan' : 'Ingredients' ?></h5>
                    <p><?= nl2br(htmlspecialchars($lang === 'id' ? $product['ingredients_id'] : $product['ingredients_en'])) ?></p>
                </div>

                <hr class="mt-6" />

                <!-- Availability -->
                <div class="mt-6">
                    <h5 class="font-semibold text-xl text-black mt-3"><?= $lang === 'id' ? 'Tersedia juga dalam' : 'The product also available in' ?></h5>
                    <div class="flex flex-row items-center gap-1 mt-2">
                        <img src="assets/logo/shopee.png" alt="Shopee" class="w-12 h-12" />
                        <img src="assets/logo/tokopedia.png" alt="Tokopedia" class="w-12 h-12" />
                    </div>
                    <p class="mt-2"><?= nl2br(htmlspecialchars($lang === 'id' ? $product['availability_id'] : $product['availability_en'])) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>