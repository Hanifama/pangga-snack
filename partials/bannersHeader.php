<?php
require_once 'connection.php';

require_once 'config.php'; 

$sql = "SELECT * FROM banners_header ORDER BY id ASC";
$result = $conn->query($sql);
?>

<section>
  <div id="home-banner">
    <div class="swiper w-screen">
      <div class="swiper-wrapper">
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <div class="swiper-slide">
              <img src="<?= htmlspecialchars($base_url . '/' . $row['image_url']) ?>" 
                   alt="<?= htmlspecialchars($row['alt_text'] ?? 'banner') ?>" 
                   class="w-full object-cover" />
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <!-- Fallback jika tidak ada data -->
          <div class="swiper-slide">
            <img src="<?= $base_url ?>/assets/images/home-banner-1.png" alt="banner" class="w-full object-cover" />
          </div>
          <div class="swiper-slide">
            <img src="<?= $base_url ?>/assets/images/home-banner-2.png" alt="banner" class="w-full object-cover" />
          </div>
          <div class="swiper-slide">
            <img src="<?= $base_url ?>/assets/images/home-banner-3.png" alt="banner" class="w-full object-cover" />
          </div>
        <?php endif; ?>
      </div>
      <div class="swiper-button-prev"></div>
      <div class="swiper-button-next"></div>
    </div>
  </div>
</section>
