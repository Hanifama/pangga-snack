<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lang = $_SESSION['lang'] ?? 'en';

$texts = [
    'en' => [
        'title' => 'Contact Us',
        'desc' => 'Contact Pangga Snack right now! Our experts will get to you as soon as possible!',
        'name' => 'Name*',
        'email' => 'Email*',
        'phone' => 'Phone*',
        'country' => 'Country*',
        'notes' => 'Please tell us what you need*',
        'button' => 'Send',
        'map_title' => 'Find Pangga on Maps',
    ],
    'id' => [
        'title' => 'Hubungi Kami',
        'desc' => 'Hubungi Pangga Snack sekarang! Tim kami akan menghubungi Anda secepat mungkin!',
        'name' => 'Nama*',
        'email' => 'Email*',
        'phone' => 'Telepon*',
        'country' => 'Negara*',
        'notes' => 'Silakan beri tahu kami kebutuhan Anda*',
        'button' => 'Kirim',
        'map_title' => 'Temukan Pangga di Peta',
    ]
];

$t = $texts[$lang];
?>

<!-- Form Contact Us Section Start -->
<section class="bg-[var(--pink-color)]">
  <div data-aos="fade-up" class="container mx-auto px-6 md:px-12 py-12 md:py-24">
    <h1 class="font-bold text-black text-2xl md:text-4xl text-center"><?= $t['title'] ?></h1>
    <p class="font-regular text-black text-sm md:text-lg mt-3 text-center"><?= $t['desc'] ?></p>
    <form method="POST" action="">
      <div class="grid grid-cols-1 md:grid-cols-2 mt-15 gap-3">
        <div>
          <label for="name" class="sr-only">Name</label>
          <input type="text" name="name" placeholder="<?= $t['name'] ?>" class="w-full bg-white p-2 border border-[var(--red-color)] rounded-sm" />
        </div>
        <div>
          <label for="email" class="sr-only">Email</label>
          <input type="email" name="email" placeholder="<?= $t['email'] ?>" class="w-full bg-white p-2 border border-[var(--red-color)] rounded-sm" />
        </div>
        <div>
          <label for="phone" class="sr-only">Phone</label>
          <input type="number" name="phone" placeholder="<?= $t['phone'] ?>" class="w-full bg-white p-2 border border-[var(--red-color)] rounded-sm" />
        </div>
        <div>
          <label for="country" class="sr-only">Country</label>
          <input type="text" name="country" placeholder="<?= $t['country'] ?>" class="w-full bg-white p-2 border border-[var(--red-color)] rounded-sm" />
        </div>
        <div class="md:col-span-2">
          <label for="notes" class="sr-only">Notes</label>
          <textarea name="notes" rows="4" placeholder="<?= $t['notes'] ?>" class="w-full bg-white p-2 border border-[var(--red-color)] rounded-sm"></textarea>
        </div>
        <div class="md:col-span-2">
          <button type="submit" class="w-full bg-[var(--red-color)] text-white font-semibold text-lg py-2 px-4 rounded-sm hover:bg-[var(--red-color)]/80 cursor-pointer">
            <?= $t['button'] ?>
          </button>
        </div>
      </div>
    </form>
  </div>
</section>
<!-- Form Contact Us Section End -->

<!-- Map Section Start -->
<section class="bg-white">
  <div class="container mx-auto px-6 pt-12 pb-6 md:pt-24 md:pb-6">
    <h1 data-aos="fade-up" class="font-bold text-black text-2xl md:text-4xl text-center"><?= $t['map_title'] ?></h1>
    <div data-aos="fade-up" class="mt-15 w-full bg-gray-200 h-[500px]">
      <iframe id="iframe-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.5541470295093!2d107.27265217601551!3d-6.322140793667317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699de0fc032a21%3A0x579c2d6b6b36def7!2sPangga%20Snack!5e0!3m2!1sen!2sid!4v1748064860136!5m2!1sen!2:id" class="w-full h-[500px] rounded-lg" style="border: 0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</section>
<!-- Map Section End -->
