-- Kigali Hearth Restaurant Database Schema & Seed Data
-- Compatible with MySQL / MariaDB (XAMPP phpMyAdmin)

CREATE DATABASE IF NOT EXISTS `restaurant_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `restaurant_db`;

-- --------------------------------------------------------
-- Table 1: menu_items
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `item_name` VARCHAR(100) NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table 2: reservations
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `reservations` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `reservation_date` DATE NOT NULL,
  `reservation_time` TIME NOT NULL,
  `guests` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table 3: messages
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Seed Data for menu_items (10 Curated Dishes & Beverages)
-- --------------------------------------------------------
INSERT INTO `menu_items` (`item_name`, `category`, `description`, `price`, `image`) VALUES
(
  'Crispy Lake Kivu Sambaza',
  'Starters',
  'Lightly spiced whole Lake Kivu silverfish crisped to order, served with charred lime, bird''s-eye chili aioli, and pickled red shallots.',
  9.50,
  'images/dish_sambaza_fritters.jpg'
),
(
  'Highland Avocado & Mango Tartare',
  'Starters',
  'Diced Rwandan highland avocado and green mango layered with toasted sesame crisp, fresh coriander oil, and flaky sea salt.',
  11.00,
  'images/dish_avocado_tartare.jpg'
),
(
  'Spiced Cassava & Herb Croquettes',
  'Starters',
  'Golden-crusted cassava and smoked garlic croquettes paired with fire-roasted tomato coulis and garden chives.',
  10.50,
  'images/dish_cassava_croquettes.jpg'
),
(
  'Pan-Seared Lake Kivu Tilapia',
  'Main Courses',
  'Crispy-skin whole tilapia fillet finished in lemon-thyme brown butter with blistered cherry tomatoes and golden plantain medallions.',
  24.00,
  'images/dish_kivu_tilapia.jpg'
),
(
  'Char-Grilled Beef Tenderloin Brochette',
  'Main Courses',
  'Prime Rwandan beef tenderloin skewers grilled over acacia embers, glazed in tamarind-garlic jus with whipped herb potato puree.',
  26.50,
  'images/dish_beef_brochette.jpg'
),
(
  'Coconut & Wild Mushroom Plantain Stew',
  'Main Courses',
  'Slow-simmered coastal coconut curry with Nyungwe forest mushrooms, caramelized sweet plantains, roasted cashews, and blistered flatbread.',
  19.50,
  'images/dish_plantain_curry.jpg'
),
(
  'Virunga Dark Chocolate & Passionfruit Tart',
  'Desserts',
  'Single-origin dark chocolate ganache in crisp cacao pastry, topped with golden passionfruit glaze, toasted nibs, and edible marigold.',
  12.00,
  'images/dish_virunga_tart.jpg'
),
(
  'Cardamom Roasted Pineapple Pavlova',
  'Desserts',
  'Crisp meringue nest filled with cardamom-infused Chantilly cream, hearth-roasted pineapple, and fresh garden mint.',
  10.50,
  'images/dish_pineapple_pavlova.jpg'
),
(
  'Ruby Hibiscus & Ginger Spritz',
  'Beverages',
  'Cold-steeped Rwandan hibiscus flower infusion brightened with pressed ginger root, fresh orange peel, and sparkling botanical water.',
  6.50,
  'images/dish_hibiscus_spritz.jpg'
),
(
  'Virunga Single-Origin Espresso Tonic',
  'Beverages',
  'Double ristretto of high-altitude Nyamasheke Bourbon coffee poured over artisanal tonic water and expressed orange zest.',
  5.50,
  'images/dish_virunga_espresso.jpg'
);
