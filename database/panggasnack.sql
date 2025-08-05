-- Create database panggasnack 
CREATE DATABASE IF NOT EXISTS panggasnack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- database panggasnack
USE panggasnack;

-- Tabel banners 
CREATE TABLE banners_header (
    id INT PRIMARY KEY,
    image_url VARCHAR(255) NOT NULL,
    alt_text VARCHAR(100)
);

INSERT INTO banners_header (id, image_url, alt_text) VALUES
(1, '/assets/images/home-banner-1.png', 'Pangga Snack Banner 1'),
(2, '/assets/images/home-banner-2.png', 'Pangga Snack Banner 2'),
(3, '/assets/images/home-banner-3.png', 'Pangga Snack Banner 3');


-- Tabel brand_profile
CREATE TABLE brand_profile (
    id INT PRIMARY KEY,
    main_title_id VARCHAR(255) NOT NULL,
    main_title_en VARCHAR(255),
    sub_title_id VARCHAR(255),
    sub_title_en VARCHAR(255),
    profile_image_url VARCHAR(255),
    description_id TEXT,
    description_en TEXT
);
INSERT INTO brand_profile (
  id,
  main_title_id,
  main_title_en,
  sub_title_id,
  sub_title_en,
  profile_image_url,
  description_id,
  description_en
) VALUES (
  1,
  'Pangga Snack <span class="text-black">adalah pilihan terbaik</span>',
  'Pangga Snack <span class="text-black">is the best choice</span>',
  'Di mana tradisi bertemu kekayaan tropis Indonesia!',
  'Where tradition meets the tropical richness of Indonesia!',
  '/assets/images/profile-pangga.png',
  '<p class="mb-4">Di Pangga, kami bangga membuat keripik buah renyah dan lezat yang menangkap esensi buah terbaik tanah air. Setiap gigitan adalah bukti dedikasi kami pada kualitas dan keaslian.</p>
   <p class="mb-4">Kami memilih buah yang sudah matang dengan sempurna, bekerja langsung dengan petani lokal untuk memastikan setiap keripik membawa manis alami dan cita rasa tropis Indonesia. Dari nangka hingga mangga yang segar, semua produk kami mencerminkan semangat kami akan keunggulan.</p>
   <p class="mb-4">Kami berkomitmen menjaga keaslian tanpa tambahan pengawet atau zat kimia. Baik dinikmati sendiri ataupun bersama keluarga, Keripik Buah Pangga menghadirkan pengalaman ngemil yang sehat dan nikmat.</p>',
  '<p class="mb-4">At Pangga, we take pride in crafting crispy, flavorful fruit chips that capture the essence of our homeland’s finest fruits. Every bite is a testament to our dedication to quality and authenticity.</p>
   <p class="mb-4">We carefully select perfectly ripened fruits, working directly with local farmers to ensure each chip carries the natural sweetness and vibrant flavor of Indonesia’s tropical bounty. From the beloved jackfruit to the tangy mango, every product reflects our passion for excellence.</p>
   <p class="mb-4">We’re committed to keeping it pure and natural – no additives, no preservatives, just the wholesome goodness of real fruit. Whether you’re savoring our chips on a busy day or sharing them with loved ones, Pangga Fruit Chips promise a snacking experience that’s as nutritious as it is delicious.</p>'
);


-- Tabel Certificate
CREATE TABLE certifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_url VARCHAR(255) NOT NULL,
    alt_text VARCHAR(100),
    name_en VARCHAR(100) NOT NULL,
    name_id VARCHAR(100) NOT NULL,
    display_order INT DEFAULT 0
);
INSERT INTO certifications (image_url, alt_text, name_en, name_id, display_order) VALUES
('/assets/images/certified-iso.png', 'certified iso 22000', 'ISO 22000 Certified', 'Sertifikasi ISO 22000', 1),
('/assets/images/certified-haccp.png', 'certified haccp', 'HACCP Certified', 'Sertifikasi HACCP', 2),
('/assets/images/certified-halal.png', 'certified halal', 'Halal Certified', 'Sertifikasi Halal', 3),
('/assets/images/certified-bpom.png', 'certified bpom', 'BPOM Certified', 'Sertifikasi BPOM', 4),
('/assets/images/certificate-1.png', 'certified iso 22000', 'ISO 22000 Certified', 'Sertifikasi ISO 22000', 1),
('/assets/images/certificate-2.png', 'certified haccp', 'HACCP Certified', 'Sertifikasi HACCP', 2),
('/assets/images/certificate-3.png', 'certified halal', 'Halal Certified', 'Sertifikasi Halal', 3),
('/assets/images/certificate-4.png', 'certified bpom', 'BPOM Certified', 'Sertifikasi BPOM', 4);

-- Tabel passions
CREATE TABLE passions (
    id INT PRIMARY KEY,
    image_url VARCHAR(255) NOT NULL,
    title_id VARCHAR(100) NOT NULL,
    title_en VARCHAR(100) NOT NULL,
    description_id TEXT NOT NULL,
    description_en TEXT NOT NULL,
    display_order INT DEFAULT 0
);
INSERT INTO passions (id, image_url, title_id, title_en, description_id, description_en, display_order) VALUES
(1, '/assets/images/passion-1.png', 'Layanan Profesional', 'Professional Service', 'Memberikan kenyamanan kepada klien tanpa khawatir akan konsekuensi di masa depan.', 'Provide comfort to clients without having to worry about future consequences.', 1),
(2, '/assets/images/passion-2.png', 'Kontrol Kualitas Pabrik', 'Quality Control Factory', 'Produk kami dibuat melalui tahapan untuk mencapai kualitas produk unggulan.', 'Our products are made through stages to achieve superior product quality.', 2),
(3, '/assets/images/passion-3.png', 'Logistik Pasokan', 'Supply Logistics', 'Sistem rantai pasokan dan logistik Panggasnack memastikan pengiriman tepat waktu.', "Panggasnack's supply chain and logistics system ensures on-time delivery.", 3),
(4, '/assets/images/passion-4.png', '100% Buah Asli', '100% Real Fruits', 'Setiap produk kami dibuat dari buah asli berkualitas.', 'Each of our products is made from real, quality fruit.', 4),
(5, '/assets/images/passion-5.png', 'Bahan Alami', 'Natural material', 'Produk kami menggunakan bahan alami untuk mempertahankan cita rasa dan tekstur asli.', 'Our products use natural ingredients to maintain the original flavor and texture.', 5),
(6, '/assets/images/passion-6.png', 'Camilan Sehat', 'Healthy Snack', 'Produk camilan sehat yang berasal dari bahan buah alami.', 'A healthy snack product that is derived from natural fruit ingredients.', 6),
(7, '/assets/images/passion-7.png', 'Rendah Kalori', 'Low Calories', 'Setiap produk kami rendah kalori dan dibuat dari buah asli berkualitas.', 'Each of our products is made from real, quality fruit and is low in calories.', 7),
(8, '/assets/images/passion-8.png', 'Tanpa Gula', 'Zero Sugar', 'Produk kami tidak menggunakan pemanis tambahan/gula, kemanisan alami dari buah olahan.', 'Our products do not use added sweeteners/sugar, the natural sweetness is obtained from the processed fruit.', 8),
(9, '/assets/images/passion-9.png', 'Tersertifikasi', 'Certified', 'Sertifikat nasional dan internasional untuk memberikan kepercayaan penuh.', 'National and international certificate support to provide full confidence.', 9);


-- Tabel company_history
CREATE TABLE company_history (
    id INT PRIMARY KEY,
    title_id VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    description_id TEXT NOT NULL,
    description_en TEXT NOT NULL,
    year YEAR
);
INSERT INTO company_history (id, title_id, title_en, description_id, description_en, year) VALUES
(1,
 'Sejarah Perusahaan',
 'Company History',
 '<p>Perjalanan Pangga dimulai secara sederhana pada tahun 2018, didorong oleh visi untuk mendukung para pengusaha lokal dalam komunitas di Karawang, Jawa Barat. Bekerjasama dengan individu penuh semangat, kami memberikan alat dan sumber daya yang dibutuhkan untuk berkembang dalam usaha mikro mereka.</p><p>Dengan membina sembilan usaha mikro, Pangga membantu meningkatkan usaha tersebut hingga menembus pasar modern di Jawa Barat. Terinspirasi oleh respon positif pelanggan awal, kami memutuskan untuk memperluas jangkauan ke luar wilayah regional. Kini, kami bangga mengumumkan bahwa Pangga Fruit Chips and Snacks tersedia secara nasional—dari Sumatra, Jawa, Bali, Lombok, Sulawesi, dan Kalimantan hingga Nusa Tenggara Barat dan Timur.</p>',
 '<p>Pangga`s journey began humbly in 2018, driven by a vision to support local entrepreneurs within communities in Karawang, West Java. Collaborating with passionate individuals, we provided them with the tools and resources needed to thrive in their micro-business ventures.</p><p>By fostering nine micro-businesses, Pangga helped elevate these ventures to new heights, successfully penetrating the modern market in West Java. Encouraged by the positive response from our initial customers, we embarked on a mission to expand beyond regional boundaries. Today, we are proud to announce that Pangga Fruit Chips and Snacks are available nationwide— from Sumatra, Java, Bali, Lombok, Sulawesi, and Kalimantan to West and East Nusa Tenggara.</p>',
 2018
);

-- Tabel Products
CREATE TABLE products (
    id INT PRIMARY KEY,
    name_id VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    net_weight VARCHAR(50),
    description_id TEXT,
    description_en TEXT,
    highlights JSON,         -- ganti HTML jadi JSON
    nutrition_facts JSON,    -- ganti HTML jadi JSON
    ingredients_id TEXT,
    ingredients_en TEXT,
    ingredients_list JSON,   -- ganti HTML jadi JSON
    availability_id TEXT,
    availability_en TEXT,
    image_path VARCHAR(255)
);
INSERT INTO products (
    id,
    name_id,
    name_en,
    net_weight,
    description_id,
    description_en,
    highlights,
    nutrition_facts,
    ingredients_id,
    ingredients_en,
    ingredients_list,
    availability_id,
    availability_en,
    image_path
) VALUES (
    1,
    'Keripik Mangga',
    'Mango Chips',
    '40 g',
    'Keripik mangga dari buah asli tanpa tambahan gula atau pemanis buatan. Teksturnya renyah, rasa buah tetap terjaga, dan rendah kalori.',
    'Mango chips with real fruit without added sugar/artificial sweeteners. Crunchy chips, preserved fruit flavor and low calories.',
    '[
        {
            "icon": "/assets/images/detail-product-no-sugar.png",
            "text_id": "Tanpa Gula Tambahan",
            "text_en": "No Added Sugar"
        },
        {
            "icon": "/assets/images/detail-product-real-fruits.png",
            "text_id": "100% Buah Asli",
            "text_en": "100% Real Fruits"
        },
       {
        "icon": "/assets/images/detail-product-low-calories.png",
        "text_id": "Rendah Kalori",
        "text_en": "Low Calories"
        },
        {
        "icon": "/assets/images/detail-product-zro-guilt.png",
        "text_id": "Tanpa Beban",
        "text_en": "Zero Guilt"
        }
    ]',
    '{
        "serving_id": "Informasi Nilai Gizi untuk 40 g:",
        "serving_en": "Nutrition Facts for 40 g:",
        "energy_id": "160 kkal",
        "energy_en": "160 kcal"
    }',
    'Buah mangga segar, minyak kelapa sawit, garam',
    'Fresh mango fruits, palm oil, salt',
    '[
        {
            "label_id": "Lemak Total",
            "value": "6 g",
            "percent_id": "9 %",
            "label_en": "Total Fat",
            "percent_en": "9 %"
        },
        {
            "label_id": "Lemak Jenuh",
            "value": "3,5 g",
            "percent_id": "17 %",
            "label_en": "Saturated Fat",
            "percent_en": "17 %"
        },
        {
            "label_id": "Protein",
            "value": "1 g",
            "percent_id": "2 %",
            "label_en": "Protein",
            "percent_en": "2 %"
        },
        {
            "label_id": "Karbohidrat Total",
            "value": "17 g",
            "percent_id": "5 %",
            "label_en": "Total Carbohydrate",
            "percent_en": "5 %"
        },
        {
            "label_id": "Gula",
            "value": "11 g",
            "percent_id": "-",
            "label_en": "Sugars",
            "percent_en": "-"
        },
        {
            "label_id": "Natrium",
            "value": "20 mg",
            "percent_id": "1 %",
            "label_en": "Sodium",
            "percent_en": "1 %"
        }
    ]',
    'Kamu bisa membeli produk apa pun di marketplace kami.',
    'You can buy any product on our marketplace.',
    '/assets/images/product-1.png'
),
(
    2,
    'Keripik Nanas',
    'Pineapple Chips',
    '40 g',
    'Keripik nanas dengan rasa manis dan asam khas, dibuat dari buah nanas matang menggunakan teknik penggorengan vakum. Teksturnya renyah dan tetap menjaga rasa buah aslinya.',
    'Pineapple chips with a signature sweet and tangy flavor, made from ripe pineapples using vacuum frying technique. Crunchy texture and preserved fruit taste.',
    '[
        {
            "icon": "/assets/images/detail-product-no-sugar.png",
            "text_id": "Tanpa Gula Tambahan",
            "text_en": "No Added Sugar"
        },
        {
            "icon": "/assets/images/detail-product-real-fruits.png",
            "text_id": "100% Buah Asli",
            "text_en": "100% Real Fruits"
        },
        {
            "icon": "/assets/images/detail-product-low-calories.png",
            "text_id": "Rendah Kalori",
            "text_en": "Low Calories"
        },
        {
            "icon": "/assets/images/detail-product-zro-guilt.png",
            "text_id": "Tanpa Beban",
            "text_en": "Zero Guilt"
        }
    ]',
    '{
        "serving_id": "Informasi Nilai Gizi untuk 40 g:",
        "serving_en": "Nutrition Facts for 40 g:",
        "energy_id": "140 kkal",
        "energy_en": "140 kcal"
    }',
    'Irisan nanas segar, minyak sayur, gula, garam',
    'Fresh pineapple slices, vegetable oil, sugar, salt',
    '[
        {
            "label_id": "Lemak Total",
            "value": "6 g",
            "percent_id": "9 %",
            "label_en": "Total Fat",
            "percent_en": "9 %"
        },
        {
            "label_id": "Lemak Jenuh",
            "value": "3,5 g",
            "percent_id": "17 %",
            "label_en": "Saturated Fat",
            "percent_en": "17 %"
        },
        {
            "label_id": "Protein",
            "value": "1 g",
            "percent_id": "2 %",
            "label_en": "Protein",
            "percent_en": "2 %"
        },
        {
            "label_id": "Karbohidrat Total",
            "value": "17 g",
            "percent_id": "5 %",
            "label_en": "Total Carbohydrate",
            "percent_en": "5 %"
        },
        {
            "label_id": "Gula",
            "value": "11 g",
            "percent_id": "-",
            "label_en": "Sugars",
            "percent_en": "-"
        },
        {
            "label_id": "Natrium",
            "value": "20 mg",
            "percent_id": "1 %",
            "label_en": "Sodium",
            "percent_en": "1 %"
        }
    ]',
    'Kamu bisa membeli produk apa pun di marketplace kami.',
    'You can buy any product on our marketplace.',
    '/assets/images/product-2.png'
),
(
    3,
    'Keripik Apel',
    'Apple Chips',
    '40 g',
    'Keripik apel alami yang renyah, dibuat dari apel segar menggunakan teknik penggorengan vakum. Menyajikan rasa manis alami dengan kerenyahan yang pas.',
    'Natural apple chips with a crispy texture, made from fresh apples using vacuum frying. Offers natural sweetness with perfect crunch.',
    '[
        {
            "icon": "/assets/images/detail-product-no-sugar.png",
            "text_id": "Tanpa Gula Tambahan",
            "text_en": "No Added Sugar"
        },
        {
            "icon": "/assets/images/detail-product-real-fruits.png",
            "text_id": "100% Buah Asli",
            "text_en": "100% Real Fruits"
        },
        {
            "icon": "/assets/images/detail-product-low-calories.png",
            "text_id": "Rendah Kalori",
            "text_en": "Low Calories"
        },
        {
            "icon": "/assets/images/detail-product-zro-guilt.png",
            "text_id": "Tanpa Beban",
            "text_en": "Zero Guilt"
        }
    ]',
    '{
        "serving_id": "Informasi Nilai Gizi untuk 40 g:",
        "serving_en": "Nutrition Facts for 40 g:",
        "energy_id": "130 kkal",
        "energy_en": "130 kcal"
    }',
    'Irisan apel segar, minyak sayur, kayu manis, garam',
    'Fresh apple slices, vegetable oil, cinnamon, salt',
    '[
        {
            "label_id": "Lemak Total",
            "value": "6 g",
            "percent_id": "9 %",
            "label_en": "Total Fat",
            "percent_en": "9 %"
        },
        {
            "label_id": "Lemak Jenuh",
            "value": "3,5 g",
            "percent_id": "17 %",
            "label_en": "Saturated Fat",
            "percent_en": "17 %"
        },
        {
            "label_id": "Protein",
            "value": "0.5 g",
            "percent_id": "1 %",
            "label_en": "Protein",
            "percent_en": "1 %"
        },
        {
            "label_id": "Karbohidrat Total",
            "value": "17 g",
            "percent_id": "5 %",
            "label_en": "Total Carbohydrate",
            "percent_en": "5 %"
        },
        {
            "label_id": "Gula",
            "value": "11 g",
            "percent_id": "-",
            "label_en": "Sugars",
            "percent_en": "-"
        },
        {
            "label_id": "Natrium",
            "value": "20 mg",
            "percent_id": "1 %",
            "label_en": "Sodium",
            "percent_en": "1 %"
        }
    ]',
    'Kamu bisa membeli produk apa pun di marketplace kami.',
    'You can buy any product on our marketplace.',
    '/assets/images/product-3.png'
),
(
    4,
    'Keripik Salak',
    'Salacca Chips',
    '40 g',
    'Keripik buah salak yang renyah dengan rasa khas, dibuat menggunakan teknik penggorengan vakum untuk mempertahankan rasa dan gizi alami.',
    'Crunchy salacca fruit chips with a distinctive flavor, crafted using vacuum frying technique to preserve natural taste and nutrition.',
    '[
        {
            "icon": "/assets/images/detail-product-no-sugar.png",
            "text_id": "Tanpa Gula Tambahan",
            "text_en": "No Added Sugar"
        },
        {
            "icon": "/assets/images/detail-product-real-fruits.png",
            "text_id": "100% Buah Asli",
            "text_en": "100% Real Fruits"
        },
        {
            "icon": "/assets/images/detail-product-low-calories.png",
            "text_id": "Rendah Kalori",
            "text_en": "Low Calories"
        },
        {
            "icon": "/assets/images/detail-product-zro-guilt.png",
            "text_id": "Tanpa Beban",
            "text_en": "Zero Guilt"
        }
    ]',
    '{
        "serving_id": "Informasi Nilai Gizi untuk 40 g:",
        "serving_en": "Nutrition Facts for 40 g:",
        "energy_id": "145 kkal",
        "energy_en": "145 kcal"
    }',
    'Irisan buah salak, minyak sayur, garam',
    'Salacca fruit slices, vegetable oil, salt',
    '[
        {
            "label_id": "Lemak Total",
            "value": "4.5 g",
            "percent_id": "7 %",
            "label_en": "Total Fat",
            "percent_en": "7 %"
        },
        {
            "label_id": "Lemak Jenuh",
            "value": "2.5 g",
            "percent_id": "13 %",
            "label_en": "Saturated Fat",
            "percent_en": "13 %"
        },
        {
            "label_id": "Protein",
            "value": "0.8 g",
            "percent_id": "1 %",
            "label_en": "Protein",
            "percent_en": "1 %"
        },
        {
            "label_id": "Karbohidrat Total",
            "value": "15 g",
            "percent_id": "4 %",
            "label_en": "Total Carbohydrate",
            "percent_en": "4 %"
        },
        {
            "label_id": "Gula",
            "value": "9 g",
            "percent_id": "-",
            "label_en": "Sugars",
            "percent_en": "-"
        },
        {
            "label_id": "Natrium",
            "value": "18 mg",
            "percent_id": "1 %",
            "label_en": "Sodium",
            "percent_en": "1 %"
        }
    ]',
    'Kamu bisa membeli produk apa pun di marketplace kami.',
    'You can buy any product on our marketplace.',
    '/assets/images/product-4.png'
);


-- Tabel customers
CREATE TABLE customers (
    id INT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    alt_text_id VARCHAR(255),
    alt_text_en VARCHAR(255)
);
INSERT INTO customers (id, image_path, alt_text_id, alt_text_en) VALUES
(1, '/assets/images/customer/cust-ltr-1.png', 'Pelanggan 1', 'Customer 1'),
(2, '/assets/images/customer/cust-ltr-2.png', 'Pelanggan 2', 'Customer 2'),
(3, '/assets/images/customer/cust-ltr-3.png', 'Pelanggan 3', 'Customer 3'),
(4, '/assets/images/customer/cust-ltr-4.png', 'Pelanggan 4', 'Customer 4'),
(5, '/assets/images/customer/cust-ltr-5.png', 'Pelanggan 5', 'Customer 5'),
(6, '/assets/images/customer/cust-ltr-6.png', 'Pelanggan 6', 'Customer 6'),
(7, '/assets/images/customer/cust-ltr-7.png', 'Pelanggan 7', 'Customer 7'),
(8, '/assets/images/customer/cust-ltr-8.png', 'Pelanggan 8', 'Customer 8'),
(9, '/assets/images/customer/cust-ltr-9.png', 'Pelanggan 9', 'Customer 9'),
(10, '/assets/images/customer/cust-rtl-1.png', 'Pelanggan 1', 'Customer 1'),
(11, '/assets/images/customer/cust-rtl-2.png', 'Pelanggan 2', 'Customer 2'),
(12, '/assets/images/customer/cust-rtl-3.png', 'Pelanggan 3', 'Customer 3'),
(13, '/assets/images/customer/cust-rtl-4.png', 'Pelanggan 4', 'Customer 4'),
(14, '/assets/images/customer/cust-rtl-5.png', 'Pelanggan 5', 'Customer 5'),
(15, '/assets/images/customer/cust-rtl-6.png', 'Pelanggan 6', 'Customer 6'),
(16, '/assets/images/customer/cust-rtl-7.png', 'Pelanggan 7', 'Customer 7'),
(17, '/assets/images/customer/cust-rtl-8.png', 'Pelanggan 8', 'Customer 8'),
(18, '/assets/images/customer/cust-rtl-9.png', 'Pelanggan 9', 'Customer 9');



-- Tabel news_blog
CREATE TABLE news_blog (
    id INT PRIMARY KEY,
    thumbnail_path VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    title_id VARCHAR(255) NOT NULL,
    summary_en TEXT,
    summary_id TEXT,
    content_en TEXT,
    content_id TEXT,
    publish_date DATE
);
INSERT INTO news_blog (id, thumbnail_path, title_en, title_id, summary_en, summary_id, content_en, content_id, publish_date) VALUES
(1, '/assets/images/blog-thumbnail.png', 'Blog Title 1', 'Judul Blog 1', 
 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 
 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 
 'Full content in English for blog 1...', 
 'Konten lengkap dalam Bahasa untuk blog 1...', 
 '2024-04-19'),

(2, '/assets/images/blog-thumbnail.png', 'Blog Title 2', 'Judul Blog 2', 
 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 
 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 
 'Full content in English for blog 2...', 
 'Konten lengkap dalam Bahasa untuk blog 2...', 
 '2024-04-20'),

(3, '/assets/images/blog-thumbnail.png', 'Blog Title 3', 'Judul Blog 3', 
 'Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 
 'Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 
 'Full content in English for blog 3...', 
 'Konten lengkap dalam Bahasa untuk blog 3...', 
 '2024-04-22'),

(4, '/assets/images/blog-thumbnail.png', 'Blog Title 4', 'Judul Blog 4', 
 'Duis aute irure dolor in reprehenderit in voluptate velit esse.', 
 'Duis aute irure dolor in reprehenderit in voluptate velit esse.', 
 'Full content in English for blog 4...', 
 'Konten lengkap dalam Bahasa untuk blog 4...', 
 '2024-04-23'),

(5, '/assets/images/blog-thumbnail.png', 'Blog Title 5', 'Judul Blog 5', 
 'Excepteur sint occaecat cupidatat non proident.', 
 'Excepteur sint occaecat cupidatat non proident.', 
 'Full content in English for blog 5...', 
 'Konten lengkap dalam Bahasa untuk blog 5...', 
 '2024-04-25'),

(6, '/assets/images/blog-thumbnail.png', 'Blog Title 6', 'Judul Blog 6', 
 'Sunt in culpa qui officia deserunt mollit anim id est laborum.', 
 'Sunt in culpa qui officia deserunt mollit anim id est laborum.', 
 'Full content in English for blog 6...', 
 'Konten lengkap dalam Bahasa untuk blog 6...', 
 '2024-04-26');


-- Tabel locations products
CREATE TABLE locations_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    iframe_src TEXT NOT NULL,
    title_en VARCHAR(100) NOT NULL,
    title_id VARCHAR(100) NOT NULL,
    subtitle_en VARCHAR(100) NOT NULL,
    subtitle_id VARCHAR(100) NOT NULL
);
INSERT INTO locations_products (iframe_src, title_en, title_id, subtitle_en, subtitle_id) VALUES
('https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.5541470295093!2d107.27265217601551!3d-6.322140793667317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699de0fc032a21%3A0x579c2d6b6b36def7!2sPangga%20Snack!5e0!3m2!1sen!2sid!4v1748064860136!5m2!1sen!2sid',
 'Center', 'Pusat', 'Karawang', 'Karawang'),

('https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.5541470295093!2d107.27265217601551!3d-6.322140793667317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699df70afe288f%3A0x315851169ef23982!2sMie%20Ayam%20Bakso%20Mas%20Andra!5e0!3m2!1sen!2sid!4v1748064957673!5m2!1sen!2sid',
 'Center', 'Pusat', 'Karawang', 'Karawang'),

('https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.5541470295093!2d107.27265217601551!3d-6.322140793667317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699df70afe288f%3A0x315851169ef23982!2sMie%20Ayam%20Bakso%20Mas%20Andra!5e0!3m2!1sen!2sid!4v1748064957673!5m2!1sen!2sid',
 'Center', 'Pusat', 'Karawang', 'Karawang'),

('https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.5541470295093!2d107.27265217601551!3d-6.322140793667317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699df70afe288f%3A0x315851169ef23982!2sMie%20Ayam%20Bakso%20Mas%20Andra!5e0!3m2!1sen!2sid!4v1748064957673!5m2!1sen!2sid',
 'Center', 'Pusat', 'Karawang', 'Karawang'),

('https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.5541470295093!2d107.27265217601551!3d-6.322140793667317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699df70afe288f%3A0x315851169ef23982!2sMie%20Ayam%20Bakso%20Mas%20Andra!5e0!3m2!1sen!2sid!4v1748064957673!5m2!1sen!2sid',
 'Center', 'Pusat', 'Karawang', 'Karawang'),

('https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.5541470295093!2d107.27265217601551!3d-6.322140793667317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699df70afe288f%3A0x315851169ef23982!2sMie%20Ayam%20Bakso%20Mas%20Andra!5e0!3m2!1sen!2sid!4v1748064957673!5m2!1sen!2sid',
 'Center', 'Pusat', 'Karawang', 'Karawang'),

('https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.5541470295093!2d107.27265217601551!3d-6.322140793667317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699df70afe288f%3A0x315851169ef23982!2sMie%20Ayam%20Bakso%20Mas%20Andra!5e0!3m2!1sen!2sid!4v1748064957673!5m2!1sen!2sid',
 'Center', 'Pusat', 'Karawang', 'Karawang');


-- Tabel Contact Options
CREATE TABLE company_contact (
    id INT PRIMARY KEY,
    contact_type_en VARCHAR(50) NOT NULL,
    contact_type_id VARCHAR(50) NOT NULL,
    contact_detail TEXT NOT NULL,
    icon_svg TEXT
);
INSERT INTO company_contact (id, contact_type_en, contact_type_id, contact_detail, icon_svg) VALUES
(1, 'Office Address', 'Alamat Kantor', 'Rukan Karaba Indah Blok ZZ 7-8B, Wadas, Telukjambe Timur, Karawang, Jawa Barat, 41361 Indonesia', '<svg width="43" height="43" viewBox="0 0 43 43" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M25.667 13.1667H27.7503C28.3029 13.1667 28.8328 12.9472 29.2235 12.5565C29.6142 12.1658 29.8337 11.6359 29.8337 11.0834C29.8337 10.5308 29.6142 10.0009 29.2235 9.61022C28.8328 9.21951 28.3029 9.00002 27.7503 9.00002H25.667C25.1145 9.00002 24.5846 9.21951 24.1939 9.61022C23.8032 10.0009 23.5837 10.5308 23.5837 11.0834C23.5837 11.6359 23.8032 12.1658 24.1939 12.5565C24.5846 12.9472 25.1145 13.1667 25.667 13.1667ZM25.667 21.5H27.7503C28.3029 21.5 28.8328 21.2805 29.2235 20.8898C29.6142 20.4991 29.8337 19.9692 29.8337 19.4167C29.8337 18.8642 29.6142 18.3342 29.2235 17.9436C28.8328 17.5528 28.3029 17.3334 27.7503 17.3334H25.667C25.1145 17.3334 24.5846 17.5528 24.1939 17.9436C23.8032 18.3342 23.5837 18.8642 23.5837 19.4167C23.5837 19.9692 23.8032 20.4991 24.1939 20.8898C24.5846 21.2805 25.1145 21.5 25.667 21.5ZM15.2503 13.1667H17.3337C17.8862 13.1667 18.4161 12.9472 18.8068 12.5565C19.1975 12.1658 19.417 11.6359 19.417 11.0834C19.417 10.5308 19.1975 10.0009 18.8068 9.61022C18.4161 9.21951 17.8862 9.00002 17.3337 9.00002H15.2503C14.6978 9.00002 14.1679 9.21951 13.7772 9.61022C13.3865 10.0009 13.167 10.5308 13.167 11.0834C13.167 11.6359 13.3865 12.1658 13.7772 12.5565C14.1679 12.9472 14.6978 13.1667 15.2503 13.1667ZM15.2503 21.5H17.3337C17.8862 21.5 18.4161 21.2805 18.8068 20.8898C19.1975 20.4991 19.417 19.9692 19.417 19.4167C19.417 18.8642 19.1975 18.3342 18.8068 17.9436C18.4161 17.5528 17.8862 17.3334 17.3337 17.3334H15.2503C14.6978 17.3334 14.1679 17.5528 13.7772 17.9436C13.3865 18.3342 13.167 18.8642 13.167 19.4167C13.167 19.9692 13.3865 20.4991 13.7772 20.8898C14.1679 21.2805 14.6978 21.5 15.2503 21.5ZM40.2503 38.1667H38.167V2.75002C38.167 2.19749 37.9475 1.66758 37.5568 1.27688C37.1661 0.88618 36.6362 0.666687 36.0837 0.666687H6.91699C6.36446 0.666687 5.83455 0.88618 5.44385 1.27688C5.05315 1.66758 4.83366 2.19749 4.83366 2.75002V38.1667H2.75033C2.19779 38.1667 1.66789 38.3862 1.27719 38.7769C0.886486 39.1676 0.666992 39.6975 0.666992 40.25C0.666992 40.8026 0.886486 41.3325 1.27719 41.7232C1.66789 42.1139 2.19779 42.3334 2.75033 42.3334H40.2503C40.8029 42.3334 41.3328 42.1139 41.7235 41.7232C42.1142 41.3325 42.3337 40.8026 42.3337 40.25C42.3337 39.6975 42.1142 39.1676 41.7235 38.7769C41.3328 38.3862 40.8029 38.1667 40.2503 38.1667ZM23.5837 38.1667H19.417V29.8334H23.5837V38.1667ZM34.0003 38.1667H27.7503V27.75C27.7503 27.1975 27.5308 26.6676 27.1401 26.2769C26.7494 25.8862 26.2195 25.6667 25.667 25.6667H17.3337C16.7811 25.6667 16.2512 25.8862 15.8605 26.2769C15.4698 26.6676 15.2503 27.1975 15.2503 27.75V38.1667H9.00033V4.83335H34.0003V38.1667Z"
                  fill="black"
                />
              </svg>'),
(2, 'Factory Address', 'Alamat Pabrik', 'Kavling Agraria Perum Karaba Indah Blok XA 05 B, RT 006 RW. 009, Wadas, Telukjambe Timur, Karawang, Jawa Barat 41361 Indonesia', '<svg width="47" height="42" viewBox="0 0 47 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M44.333 0.166687H2.66634C2.11381 0.166687 1.5839 0.38618 1.1932 0.776881C0.802501 1.16758 0.583008 1.69749 0.583008 2.25002V10.5834C0.586632 11.8728 0.989005 13.1296 1.73496 14.1814C2.48092 15.2332 3.53395 16.0285 4.74967 16.4584V39.75C4.74967 40.3026 4.96917 40.8325 5.35987 41.2232C5.75057 41.6139 6.28047 41.8334 6.83301 41.8334H40.1663C40.7189 41.8334 41.2488 41.6139 41.6395 41.2232C42.0302 40.8325 42.2497 40.3026 42.2497 39.75V16.4584C43.4654 16.0285 44.5184 15.2332 45.2644 14.1814C46.0103 13.1296 46.4127 11.8728 46.4163 10.5834V2.25002C46.4163 1.69749 46.1968 1.16758 45.8061 0.776881C45.4154 0.38618 44.8855 0.166687 44.333 0.166687ZM29.7497 4.33335H33.9163V10.5834C33.9163 11.1359 33.6968 11.6658 33.3061 12.0565C32.9154 12.4472 32.3855 12.6667 31.833 12.6667C31.2805 12.6667 30.7506 12.4472 30.3599 12.0565C29.9692 11.6658 29.7497 11.1359 29.7497 10.5834V4.33335ZM21.4163 4.33335H25.583V10.5834C25.583 11.1359 25.3635 11.6658 24.9728 12.0565C24.5821 12.4472 24.0522 12.6667 23.4997 12.6667C22.9471 12.6667 22.4172 12.4472 22.0265 12.0565C21.6358 11.6658 21.4163 11.1359 21.4163 10.5834V4.33335ZM13.083 4.33335H17.2497V10.5834C17.2497 11.1359 17.0302 11.6658 16.6395 12.0565C16.2488 12.4472 15.7189 12.6667 15.1663 12.6667C14.6138 12.6667 14.0839 12.4472 13.6932 12.0565C13.3025 11.6658 13.083 11.1359 13.083 10.5834V4.33335ZM6.83301 12.6667C6.28047 12.6667 5.75057 12.4472 5.35987 12.0565C4.96917 11.6658 4.74967 11.1359 4.74967 10.5834V4.33335H8.91634V10.5834C8.91634 11.1359 8.69685 11.6658 8.30615 12.0565C7.91545 12.4472 7.38554 12.6667 6.83301 12.6667ZM27.6663 37.6667H19.333V29.3334C19.333 28.2283 19.772 27.1685 20.5534 26.3871C21.3348 25.6057 22.3946 25.1667 23.4997 25.1667C24.6047 25.1667 25.6645 25.6057 26.446 26.3871C27.2274 27.1685 27.6663 28.2283 27.6663 29.3334V37.6667ZM38.083 37.6667H31.833V29.3334C31.833 27.1232 30.955 25.0036 29.3922 23.4408C27.8294 21.878 25.7098 21 23.4997 21C21.2895 21 19.1699 21.878 17.6071 23.4408C16.0443 25.0036 15.1663 27.1232 15.1663 29.3334V37.6667H8.91634V16.4584C9.68211 16.1741 10.3885 15.7503 10.9997 15.2084C12.1456 16.2333 13.629 16.7999 15.1663 16.7999C16.7037 16.7999 18.1871 16.2333 19.333 15.2084C20.4789 16.2333 21.9623 16.7999 23.4997 16.7999C25.037 16.7999 26.5205 16.2333 27.6663 15.2084C28.8122 16.2333 30.2956 16.7999 31.833 16.7999C33.3704 16.7999 34.8538 16.2333 35.9997 15.2084C36.6108 15.7503 37.3172 16.1741 38.083 16.4584V37.6667ZM42.2497 10.5834C42.2497 11.1359 42.0302 11.6658 41.6395 12.0565C41.2488 12.4472 40.7189 12.6667 40.1663 12.6667C39.6138 12.6667 39.0839 12.4472 38.6932 12.0565C38.3025 11.6658 38.083 11.1359 38.083 10.5834V4.33335H42.2497V10.5834Z"
                  fill="black"
                />
              </svg>'),
(3, 'Phone Number', 'Nomor Telepon', '+62-812-8602-8104', ' <svg width="43" height="42" viewBox="0 0 43 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M36.9991 23.0833C36.5408 23.0833 36.0616 22.9374 35.6033 22.8333C34.6751 22.6287 33.763 22.3572 32.8741 22.0208C31.9076 21.6692 30.8453 21.6874 29.8914 22.072C28.9376 22.4566 28.1597 23.1804 27.7074 24.1041L27.2491 25.0416C25.2199 23.9128 23.3553 22.5108 21.7074 20.8749C20.0715 19.227 18.6696 17.3624 17.5408 15.3333L18.4158 14.7499C19.3395 14.2977 20.0632 13.5198 20.4478 12.566C20.8325 11.6121 20.8507 10.5497 20.4991 9.58326C20.1683 8.69248 19.8969 7.78076 19.6866 6.8541C19.5824 6.39576 19.4991 5.9166 19.4366 5.43743C19.1836 3.96997 18.415 2.64106 17.2692 1.69001C16.1233 0.738963 14.6756 0.22828 13.1866 0.249929H6.93661C6.03876 0.241498 5.14963 0.426623 4.32976 0.7927C3.50988 1.15878 2.77851 1.69721 2.18542 2.37135C1.59234 3.04549 1.15148 3.8395 0.892836 4.69933C0.634198 5.55917 0.56386 6.46463 0.686611 7.3541C1.79648 16.082 5.7825 24.1913 12.0151 30.4013C18.2476 36.6112 26.3714 40.5677 35.1033 41.6458H35.8949C37.4312 41.648 38.9145 41.0844 40.0616 40.0624C40.7207 39.4729 41.2472 38.7503 41.6063 37.9423C41.9655 37.1342 42.149 36.2592 42.1449 35.3749V29.1249C42.1194 27.6778 41.5925 26.2844 40.654 25.1826C39.7155 24.0807 38.4237 23.3387 36.9991 23.0833ZM38.0408 35.5833C38.0404 35.8791 37.977 36.1714 37.8549 36.4408C37.7328 36.7102 37.5547 36.9505 37.3324 37.1458C37.1004 37.3479 36.8282 37.4987 36.5339 37.5885C36.2395 37.6782 35.9295 37.7048 35.6241 37.6666C27.8218 36.6662 20.5746 33.0968 15.0256 27.5214C9.4766 21.946 5.94163 14.6819 4.97828 6.87493C4.94512 6.56976 4.97418 6.26103 5.0637 5.96741C5.15322 5.67379 5.30134 5.40136 5.49911 5.1666C5.69434 4.94437 5.93466 4.76626 6.20407 4.64413C6.47348 4.522 6.76581 4.45864 7.06161 4.45826H13.3116C13.7961 4.44748 14.2692 4.60593 14.6494 4.90633C15.0297 5.20672 15.2933 5.63028 15.3949 6.1041C15.4783 6.67354 15.5824 7.23604 15.7074 7.7916C15.9481 8.88981 16.2684 9.96905 16.6658 11.0208L13.7491 12.3749C13.4997 12.4893 13.2754 12.6519 13.089 12.8533C12.9026 13.0546 12.7579 13.2908 12.663 13.5483C12.5682 13.8057 12.5251 14.0794 12.5363 14.3535C12.5475 14.6277 12.6127 14.8969 12.7283 15.1458C15.7266 21.5682 20.8892 26.7308 27.3116 29.7291C27.8188 29.9375 28.3877 29.9375 28.8949 29.7291C29.1548 29.6362 29.3935 29.4925 29.5974 29.3066C29.8012 29.1206 29.9661 28.896 30.0824 28.6458L31.3741 25.7291C32.4511 26.1143 33.5503 26.4343 34.6658 26.6874C35.2213 26.8124 35.7838 26.9166 36.3533 26.9999C36.8271 27.1016 37.2506 27.3652 37.551 27.7455C37.8514 28.1257 38.0099 28.5988 37.9991 29.0833L38.0408 35.5833Z"
                  fill="black"
                />
              </svg>'),
(4, 'E-Mail', 'Surel', 'ptpanggasuryadipala@gmail.com', ' <svg width="43" height="34" viewBox="0 0 43 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M36.0837 0.333374H6.91699C5.25939 0.333374 3.66968 0.991854 2.49758 2.16396C1.32547 3.33606 0.666992 4.92577 0.666992 6.58337V27.4167C0.666992 29.0743 1.32547 30.664 2.49758 31.8361C3.66968 33.0082 5.25939 33.6667 6.91699 33.6667H36.0837C37.7413 33.6667 39.331 33.0082 40.5031 31.8361C41.6752 30.664 42.3337 29.0743 42.3337 27.4167V6.58337C42.3337 4.92577 41.6752 3.33606 40.5031 2.16396C39.331 0.991854 37.7413 0.333374 36.0837 0.333374ZM35.2295 4.50004L22.9795 16.75C22.7858 16.9453 22.5554 17.1003 22.3015 17.2061C22.0477 17.3118 21.7754 17.3663 21.5003 17.3663C21.2253 17.3663 20.953 17.3118 20.6991 17.2061C20.4453 17.1003 20.2148 16.9453 20.0212 16.75L7.77116 4.50004H35.2295ZM38.167 27.4167C38.167 27.9692 37.9475 28.4991 37.5568 28.8898C37.1661 29.2805 36.6362 29.5 36.0837 29.5H6.91699C6.36446 29.5 5.83455 29.2805 5.44385 28.8898C5.05315 28.4991 4.83366 27.9692 4.83366 27.4167V7.43754L17.0837 19.6875C18.2555 20.858 19.8441 21.5154 21.5003 21.5154C23.1566 21.5154 24.7451 20.858 25.917 19.6875L38.167 7.43754V27.4167Z"
                  fill="black"
                />
              </svg>');




