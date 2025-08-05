<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php'; 

$lang = $_SESSION['lang'] ?? 'en';

$texts = [
    'en' => [
        'heading' => 'Pangga Snack Profile',
        'p1' => 'By fostering nine micro-businesses, Pangga helped elevate these ventures to new heights, successfully penetrating the modern market in West Java. Encouraged by the positive response from our initial customers, we embarked on a mission to expand beyond regional boundaries. Today, we are proud to announce that Pangga Fruit Chips and Snacks are available nationwide— from Sumatra, Java, Bali, Lombok, Sulawesi, and Kalimantan to West and East Nusa Tenggara.',
        'p2' => 'Pangga\'s journey began humbly in 2018, driven by a vision to support local entrepreneurs within communities in Karawang, West Java. Collaborating with passionate individuals, we provided them with the tools and resources needed to thrive in their micro-business ventures.',
        'p3' => 'Our journey is a testament to the power of community, innovation, and a relentless pursuit of excellence. As demand for our products has grown, so too has our aspiration to bring the authentic taste of tropical fruits to the world. With an unwavering commitment to delivering exceptional products, we are excited to continue this journey and share our traditional flavors with every corner of the globe.'
    ],
    'id' => [
        'heading' => 'Profil Pangga Snack',
        'p1' => 'Dengan membina sembilan usaha mikro, Pangga membantu mengangkat bisnis-bisnis ini ke tingkat yang lebih tinggi dan berhasil menembus pasar modern di Jawa Barat. Didorong oleh respon positif dari pelanggan awal kami, kami memulai misi untuk berekspansi ke luar batas daerah. Kini, kami bangga mengumumkan bahwa Keripik dan Camilan Buah Pangga tersedia secara nasional — dari Sumatra, Jawa, Bali, Lombok, Sulawesi, dan Kalimantan hingga Nusa Tenggara Barat dan Timur.',
        'p2' => 'Perjalanan Pangga dimulai secara sederhana pada tahun 2018, didorong oleh visi untuk mendukung pengusaha lokal dalam komunitas di Karawang, Jawa Barat. Bekerja sama dengan individu-individu penuh semangat, kami menyediakan alat dan sumber daya yang mereka butuhkan untuk berkembang dalam usaha mikro mereka.',
        'p3' => 'Perjalanan kami adalah bukti kekuatan komunitas, inovasi, dan tekad untuk selalu memberikan yang terbaik. Seiring meningkatnya permintaan akan produk kami, begitu pula aspirasi kami untuk menghadirkan cita rasa buah tropis yang autentik ke seluruh dunia. Dengan komitmen untuk terus memberikan produk yang luar biasa, kami siap melanjutkan perjalanan ini dan membagikan rasa tradisional kami ke seluruh penjuru dunia.'
    ]
];

$t = $texts[$lang];
?>

<!-- Profile Information Start -->
<section class="bg-white">
    <div class="container mx-auto px-6 py-12 md:py-24">
        <div class="grid grid-cols-3 gap-8">
            <img data-aos="fade-right" src="<?= $base_url ?>/assets/images/about-profile.png" class="w-full h-auto rounded-xl" />
            <div class="col-span-3 md:col-span-2">
                <h1 data-aos="fade-up" class="mb-6 font-bold text-black text-2xl md:text-4xl text-center md:text-start">
                    <?= htmlspecialchars($t['heading']) ?>
                </h1>
                <div data-aos="fade-up" data-aos-delay="200">
                    <p class="mb-3"><?= htmlspecialchars($t['p1']) ?></p>
                    <p class="mb-3"><?= htmlspecialchars($t['p2']) ?></p>
                    <p class="mb-3"><?= htmlspecialchars($t['p3']) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Profile Information End -->
