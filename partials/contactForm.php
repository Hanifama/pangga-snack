<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = $_SESSION['lang'] ?? 'en';

$texts = [
    'en' => [
        'heading' => 'Contact us',
        'subheading' => 'Contact Pangga Snack right now! Our experts will get to you as soon as possible!',
        'name' => 'Name*',
        'email' => 'Email*',
        'phone' => 'Phone*',
        'country' => 'Country*',
        'notes' => 'Please tell us what you need*',
        'send' => 'Send'
    ],
    'id' => [
        'heading' => 'Hubungi Kami',
        'subheading' => 'Hubungi Pangga Snack sekarang juga! Tim ahli kami akan segera menghubungi Anda!',
        'name' => 'Nama*',
        'email' => 'Email*',
        'phone' => 'Telepon*',
        'country' => 'Negara*',
        'notes' => 'Silakan beri tahu kami kebutuhan Anda*',
        'send' => 'Kirim'
    ]
];
$t = $texts[$lang];
?>

<section>
  <div class="grid grid-cols-1 md:grid-cols-2">
    <div data-aos="fade-right" class="hidden md:block">
      <img src="<?= $base_url ?>/assets/images/all-products.png" alt="..." class="w-full h-full object-cover" />
    </div>
    <div data-aos="fade-left" class="px-6 md:px-12 py-12 bg-[var(--pink-color)]">
      <h1 class="font-bold text-black text-2xl md:text-4xl"><?= $t['heading'] ?></h1>
      <p class="font-regular text-black text-sm md:text-lg mt-3"><?= $t['subheading'] ?></p>
      <form>
        <div class="grid grid-cols-1 md:grid-cols-2 mt-4 gap-3">
          <div>
            <label for="name" class="sr-only"><?= $t['name'] ?></label>
            <input type="text" name="name" placeholder="<?= $t['name'] ?>" class="w-full bg-white p-2 border border-[var(--red-color)] rounded-sm" />
          </div>
          <div>
            <label for="email" class="sr-only"><?= $t['email'] ?></label>
            <input type="email" name="email" placeholder="<?= $t['email'] ?>" class="w-full bg-white p-2 border border-[var(--red-color)] rounded-sm" />
          </div>
          <div>
            <label for="phone" class="sr-only"><?= $t['phone'] ?></label>
            <input type="number" name="phone" placeholder="<?= $t['phone'] ?>" class="w-full bg-white p-2 border border-[var(--red-color)] rounded-sm" />
          </div>
          <div>
            <label for="country" class="sr-only"><?= $t['country'] ?></label>
            <input type="text" name="country" placeholder="<?= $t['country'] ?>" class="w-full bg-white p-2 border border-[var(--red-color)] rounded-sm" />
          </div>
          <div class="md:col-span-2">
            <label for="notes" class="sr-only"><?= $t['notes'] ?></label>
            <textarea name="notes" rows="4" placeholder="<?= $t['notes'] ?>" class="w-full bg-white p-2 border border-[var(--red-color)] rounded-sm"></textarea>
          </div>
          <div class="md:col-span-2">
            <button type="submit" class="w-full bg-[var(--red-color)] text-white font-semibold text-lg py-2 px-4 rounded-sm hover:bg-[var(--red-color)]/80 cursor-pointer">
              <?= $t['send'] ?>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>
