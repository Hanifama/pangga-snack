-- Buat database panggasnack jika belum ada
CREATE DATABASE IF NOT EXISTS panggasnack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Pakai database panggasnack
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
    main_title VARCHAR(255) NOT NULL,
    sub_title VARCHAR(255),
    profile_image_url VARCHAR(255),
    description TEXT
);

INSERT INTO brand_profile (id, main_title, sub_title, profile_image_url, description) VALUES
(1,
 'Pangga Snack is the best choice',
 'Where tradition meets the tropical richeness of Indonesia!',
 '/assets/images/profile-pangga.png',
 'At Pangga, we take pride in crafting crispy, flavorful fruit chips that capture the essence of our homeland’s finest fruits. Every bite is a testament to our dedication to quality and authenticity.

We carefully select perfectly ripened fruits, working directly with local farmers to ensure each chip carries the natural sweetness and vibrant flavor of Indonesia’s tropical bounty. From the beloved jackfruit to the tangy mango, every product reflects our passion for excellence.

We’re committed to keeping it pure and natural – no additives, no preservatives, just the wholesome goodness of real fruit. Whether you’re savoring our chips on a busy day or sharing them with loved ones, Pangga Fruit Chips promise a snacking experience that’s as nutritious as it is'
);


-- Tabel certifications
CREATE TABLE certifications (
    id INT PRIMARY KEY,
    image_url VARCHAR(255) NOT NULL,
    alt_text VARCHAR(100),
    name VARCHAR(100) NOT NULL,
    display_order INT DEFAULT 0
);

INSERT INTO certifications (id, image_url, alt_text, name, display_order) VALUES
(1, '/assets/images/certified-iso.png', 'certified iso 22000', 'ISO 22000 Certified', 0),
(2, '/assets/images/certified-haccp.png', 'certified haccp', 'HACCP Certified', 1),
(3, '/assets/images/certified-halal.png', 'certified halal', 'Halal Certified', 2),
(4, '/assets/images/certified-bpom.png', 'certified bpom', 'BPOM Certified', 3);


-- Tabel passions
CREATE TABLE passions (
    id INT PRIMARY KEY,
    image_url VARCHAR(255) NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    display_order INT DEFAULT 0
);

INSERT INTO passions (id, image_url, title, description, display_order) VALUES
(1, '/assets/images/passion-1.png', 'Professional Service', 'Provide comfort to clients without having to worry about future consequences.', 0),
(2, '/assets/images/passion-2.png', 'Quality Control Factory', 'Our products are made through stages to achieve superior product quality.', 1),
(3, '/assets/images/passion-3.png', 'Supply Logistics', "Panggasnack's supply chain and logistics system ensures on-time delivery.", 2),
(4, '/assets/images/passion-4.png', '100% Real Fruits', 'Each of our products is made from real, quality fruit.', 3),
(5, '/assets/images/passion-5.png', 'Natural material', 'Our products use natural ingredients to maintain the original flavor and texture.', 4),
(6, '/assets/images/passion-6.png', 'Healthy Snack', 'A healthy snack product that is derived from natural fruit ingredients.', 5),
(7, '/assets/images/passion-7.png', 'Low Calories', 'Each of our products is made from real, quality fruit and is low in calories.', 6),
(8, '/assets/images/passion-8.png', 'Zero Sugar', 'Our products do not use added sweeteners/sugar, the natural sweetness is obtained from the processed fruit.', 7),
(9, '/assets/images/passion-9.png', 'Certified', 'National and international certificate support to provide full confidence.', 8);


-- Tabel company_history
CREATE TABLE company_history (
    id INT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    year YEAR
);

INSERT INTO company_history (id, title, description, year) VALUES
(1, 'Humble Beginnings', 
'Pangga''s journey began humbly in 2018, driven by a vision to support local entrepreneurs within communities in Karawang, West Java. Collaborating with passionate individuals, we provided them with the tools and resources needed to thrive in their micro-business ventures.', 
2018),
(2, 'Growth and Expansion',
'By fostering nine micro-businesses, Pangga helped elevate these ventures to new heights, successfully penetrating the modern market in West Java. Encouraged by the positive response from our initial customers, we embarked on a mission to expand beyond regional boundaries. Today, we are proud to announce that Pangga Fruit Chips and Snacks are available nationwide—from Sumatra, Java, Bali, Lombok, Sulawesi, and Kalimantan to West and East Nusa Tenggara.', 
NULL);


-- Tabel products
CREATE TABLE products (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    name_local VARCHAR(100),
    net_weight VARCHAR(50),
    description TEXT,
    highlights TEXT,
    nutrition_facts TEXT,
    ingredients TEXT,
    availability TEXT,
    image_path VARCHAR(255)
);

INSERT INTO products (id, name, name_local, net_weight, description, highlights, nutrition_facts, ingredients, availability, image_path) VALUES
(1, 
 'Mango Chips', 
 'Keripik Mangga', 
 '100g', 
 'Delicious and crispy mango chips made with premium quality mangoes using vacuum frying techniques.', 
 'Crispy texture, natural flavor, vacuum fried for health.', 
 'Calories: 150 kcal per serving; Fat: 5g; Carbohydrates: 25g; Protein: 1g', 
 'Fresh mango slices, vegetable oil, salt.', 
 'Available nationwide', 
 '/assets/images/product-1.png'),

(2, 
 'Pineapple Chips', 
 'Keripik Nanas', 
 '100g', 
 'Sweet and tangy pineapple chips made from ripe pineapples using advanced vacuum frying.', 
 'Sweet and tangy taste, crunchy, vacuum fried.', 
 'Calories: 140 kcal per serving; Fat: 4g; Carbohydrates: 27g; Protein: 1g', 
 'Fresh pineapple slices, vegetable oil, sugar, salt.', 
 'Available nationwide', 
 '/assets/images/product-2.png'),

(3, 
 'Apple Chips', 
 'Keripik Apel', 
 '100g', 
 'Natural apple chips with crispy bite, made from fresh apples with vacuum frying technique.', 
 'Natural sweetness, crispy, vacuum fried.', 
 'Calories: 130 kcal per serving; Fat: 3g; Carbohydrates: 30g; Protein: 0.5g', 
 'Fresh apple slices, vegetable oil, cinnamon, salt.', 
 'Available nationwide', 
 '/assets/images/product-3.png'),

(4, 
 'Salacca Chips', 
 'Keripik Salak', 
 '100g', 
 'Crunchy salacca fruit chips with unique flavor, crafted using vacuum frying for maximum taste and health.', 
 'Unique taste, crunchy texture, vacuum fried.', 
 'Calories: 145 kcal per serving; Fat: 4.5g; Carbohydrates: 28g; Protein: 0.8g', 
 'Salacca fruit slices, vegetable oil, salt.', 
 'Available nationwide', 
 '/assets/images/product-4.png');


-- Tabel customers
CREATE TABLE customers (
    id INT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    alt_text VARCHAR(255)
);

INSERT INTO customers (id, image_path, alt_text) VALUES
(1, '/assets/images/customer/cust-ltr-1.png', 'Customer Logo 1'),
(2, '/assets/images/customer/cust-ltr-2.png', 'Customer Logo 2'),
(3, '/assets/images/customer/cust-ltr-3.png', 'Customer Logo 3'),
(4, '/assets/images/customer/cust-ltr-4.png', 'Customer Logo 4'),
(5, '/assets/images/customer/cust-ltr-5.png', 'Customer Logo 5'),
(6, '/assets/images/customer/cust-ltr-6.png', 'Customer Logo 6'),
(7, '/assets/images/customer/cust-ltr-7.png', 'Customer Logo 7'),
(8, '/assets/images/customer/cust-ltr-8.png', 'Customer Logo 8'),
(9, '/assets/images/customer/cust-ltr-9.png', 'Customer Logo 9');


-- Tabel news_blog
CREATE TABLE news_blog (
    id INT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    thumbnail_path VARCHAR(255) NOT NULL,
    summary TEXT,
    content TEXT,
    publish_date DATE
);

INSERT INTO news_blog (id, title, thumbnail_path, summary, content, publish_date) VALUES
(1, 'Blog Title 1', '/assets/images/blog-thumbnail.png', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Isi lengkap blog 1...', '2024-04-19'),
(2, 'Blog Title 2', '/assets/images/blog-thumbnail.png', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Isi lengkap blog 2...', '2024-04-19'),
(3, 'Blog Title 3', '/assets/images/blog-thumbnail.png', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Isi lengkap blog 3...', '2024-04-19'),
(4, 'Blog Title 4', '/assets/images/blog-thumbnail.png', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Isi lengkap blog 4...', '2024-04-19'),
(5, 'Blog Title 5', '/assets/images/blog-thumbnail.png', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Isi lengkap blog 5...', '2024-04-19'),
(6, 'Blog Title 6', '/assets/images/blog-thumbnail.png', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'Isi lengkap blog 6...', '2024-04-19');


CREATE TABLE company_contact (
    id INT PRIMARY KEY,
    contact_type VARCHAR(50) NOT NULL UNIQUE,
    contact_detail TEXT NOT NULL,
    icon_svg TEXT
);

INSERT INTO company_contact (id, contact_type, contact_detail, icon_svg) VALUES
(1, 'Office Address', 'Rukan Karaba Indah Blok ZZ 7-8B, Wadas, Telukjambe Timur, Karawang, West Java, 41361 Indonesia', '<svg>...</svg>'),
(2, 'Factory Address', 'Kavling Agraria Perum Karaba Indah Blok XA 05 B, RT 006 RW. 009, Wadas, Telukjambe Timur, Karawang, West Java 41361 Indonesia', '<svg>...</svg>'),
(3, 'Phone Number', '+62-812-8602-8104', '<svg>...</svg>'),
(4, 'E-Mail', 'ptpanggasuryadipala@gmail.com', '<svg>...</svg>');



