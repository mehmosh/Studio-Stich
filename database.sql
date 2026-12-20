-- ============================================================================
-- Studio Stitched - Group 3 Crochet E-Commerce Store
-- Complete MySQL / MariaDB Database Schema & Sample Data
-- Database Name: group3_store
-- Compatible with XAMPP (phpMyAdmin import ready)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `group3_store`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `group3_store`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `messages`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- TABLE 1: users
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `user_id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `address` TEXT NOT NULL,
  `role` ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uk_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- TABLE 2: categories
-- ----------------------------------------------------------------------------
CREATE TABLE `categories` (
  `category_id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- TABLE 3: products
-- ----------------------------------------------------------------------------
CREATE TABLE `products` (
  `product_id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `stock` INT NOT NULL DEFAULT 0,
  `image` VARCHAR(255) NOT NULL,
  `category_id` INT NOT NULL,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`product_id`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_featured` (`featured`),
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- TABLE 4: orders
-- ----------------------------------------------------------------------------
CREATE TABLE `orders` (
  `order_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `order_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total_amount` DECIMAL(10, 2) NOT NULL,
  `address` TEXT NOT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
  `customer_name` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `payment_method` VARCHAR(50) NOT NULL DEFAULT 'Cash on Delivery',
  PRIMARY KEY (`order_id`),
  KEY `idx_orders_user` (`user_id`),
  KEY `idx_orders_status` (`status`),
  CONSTRAINT `fk_orders_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- TABLE 5: order_items
-- ----------------------------------------------------------------------------
CREATE TABLE `order_items` (
  `item_id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  PRIMARY KEY (`item_id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- TABLE 6: posts
-- ----------------------------------------------------------------------------
CREATE TABLE `posts` (
  `post_id` INT NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `post_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`post_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- TABLE 7: messages
-- ----------------------------------------------------------------------------
CREATE TABLE `messages` (
  `message_id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `subject` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `sent_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`message_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SAMPLE DATA
-- ============================================================================

-- Users (1 Admin + 3 Customer Test Accounts)
-- Admin login:    admin@studiostitched.pk   / Admin@1234
-- Customer login: ayesha@example.com        / Customer@123
INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `phone`, `address`, `role`, `created_at`) VALUES
(1, 'Studio Stitched Admin', 'admin@studiostitched.pk', '$2y$10$WAX/Pf9ysZbFeOElIB6ymuEGArGkvA5.0U9T4kwJSs6ULMgPL2IbG', '+92 300 1112233', 'Studio 3, Craft Lane, Gulberg III, Lahore', 'admin', '2026-11-01 09:00:00'),
(2, 'Ayesha Khan', 'ayesha@example.com', '$2y$10$K2/sokTjpzECkOi8a1K84..DFE4zsLYEJjcn4IbBjncx7sV.RsPEC', '+92 321 4567890', 'House 14, Street 6, F-7/2, Islamabad', 'customer', '2026-11-10 14:20:00'),
(3, 'Zainab Tariq', 'zainab@example.com', '$2y$10$K2/sokTjpzECkOi8a1K84..DFE4zsLYEJjcn4IbBjncx7sV.RsPEC', '+92 333 9876543', 'Apartment 4B, Clifton Block 5, Karachi', 'customer', '2026-11-18 11:45:00'),
(4, 'Hamza Raza', 'hamza@example.com', '$2y$10$K2/sokTjpzECkOi8a1K84..DFE4zsLYEJjcn4IbBjncx7sV.RsPEC', '+92 345 1239876', '22-B Model Town Link Road, Lahore', 'customer', '2026-11-25 16:10:00');

-- Categories (4 categories)
INSERT INTO `categories` (`category_id`, `name`, `image`, `description`) VALUES
(1, 'Keychains & Charms', 'images/products/product-2.jpeg', 'Dainty handmade bag charms, phone straps and keyring keepsakes.'),
(2, 'Bags & Hair Accessories', 'images/products/product-7.jpeg', 'Hand-stitched button pouches, mini carries and soft ruffled scrunchies.'),
(3, 'Home & Desk Decor', 'images/products/product-6.jpeg', 'Warm cotton coasters and botanical crochet bookmarks for everyday spaces.'),
(4, 'Plushies & Flowers', 'images/products/product-13.jpeg', 'Eternal crochet tulip bouquets and character amigurumi plushie companions.');

-- Products (12 products using provided images)
INSERT INTO `products` (`product_id`, `name`, `description`, `price`, `stock`, `image`, `category_id`, `featured`) VALUES
(1, 'Pastel Crochet Ribbon Bow Keychains', 'Dainty hand-crocheted ribbon bow keychains stitched from soft cotton-blend yarn in sage green, lilac, blush pink, and baby blue. Finished with sturdy silver keyrings, these lightweight bows clip effortlessly onto totes, backpacks, or everyday keys.', 450.00, 25, 'images/products/product-2.jpeg', 1, 1),
(2, 'Monochrome Crochet Headphone Keychain', 'A miniature black-and-cream crocheted headphone charm sculpted stitch by stitch with plush padding inside each ear cup. Complete with a silver clasp, it makes a playful accessory for music lovers, AirPods cases, and school bags.', 550.00, 18, 'images/products/product-4.jpeg', 1, 1),
(3, 'Mini Ocean Whale & Shark Phone Charms', 'Chunky velvet-soft amigurumi sea friend charms featuring a gentle grey shark, pastel blue whale, and classic black-and-white orca. Each charm comes on a white phone loop accented with a pearlescent star clasp.', 650.00, 20, 'images/products/product-8.jpeg', 1, 0),
(4, 'Sakura Cherry Blossom Crochet Keychains', 'Delicate five-petal cherry blossom keychains handmade with crisp white petals and soft blush-pink embroidered centers. A sweet everyday keepsake for gifting friends or brightening up zippered pouches.', 400.00, 30, 'images/products/product-9.jpeg', 1, 0),
(5, 'White Lily-of-the-Valley Bag Charms', 'Botanical twin-blossom hanging crochet charms crafted in snow-white yarn with lush forest-green leaves and a braided loop. Designed to drape gently from handbag straps, car mirrors, or tote handles.', 750.00, 15, 'images/products/product-10.jpeg', 1, 0),
(6, 'Mini Flower Bouquet Keychains', 'Pocket-sized handmade crochet flower bouquets—featuring white daisy, coral tulip, and bright sunflower options—tucked into miniature textured wraps with tiny yarn ribbon bows.', 600.00, 22, 'images/products/product-12.jpeg', 1, 0),
(7, 'Floral & Granny Square Crochet Pouches', 'Handcrafted envelope pouches available in romantic dusty-blush floral squares and timeless cream-and-navy granny squares. Softly structured to protect cosmetics, chargers, stationery, or Kindle accessories with ribbon-tie closures.', 1850.00, 12, 'images/products/product-7.jpeg', 2, 1),
(8, 'Navy & Cream Ruffle Crochet Scrunchies (Set of 3)', 'A trio of full, bouncy hand-crocheted ruffled hair scrunchies in solid navy, cream with navy edging, and navy with cream trim. Gentle on hair without creasing and thick enough to double as a wrist accessory.', 950.00, 24, 'images/products/product-3.jpeg', 2, 0),
(9, 'Sage & Cream Crochet Bookmarks (Set of 4)', 'Four botanical-inspired flat crochet bookmarks in sage green and warm cream—featuring daisy chains, gingham check with a dainty bow, leafy vines, and stitched hearts finished with soft combed tassels.', 1200.00, 16, 'images/products/product-1.jpeg', 3, 1),
(10, 'Crimson Bow Scalloped Coaster Set (4 Pieces)', 'Set of four rich crimson hand-crocheted scalloped coasters detailed with cream running-stitch borders and miniature hand-tied bows. Thick cotton yarn absorbs condensation and protects wooden coffee tables and desks.', 1450.00, 14, 'images/products/product-6.jpeg', 3, 0),
(11, 'Spider-Verse Crochet Amigurumi Plushie Duo', 'Hand-stitched collectible amigurumi plushie pair inspired by Ghost-Spider in blush-trimmed white and Miles Morales in deep black and crimson. Made with hypoallergenic fiberfill and tight stitches for lasting display or gifting.', 3200.00, 8, 'images/products/product-5.jpeg', 4, 1),
(12, 'Blush & Dusty Rose Crochet Tulip Bouquet', 'Five everlasting hand-crocheted tulips in pastel blush, dusty rose, and mauve tones paired with sculpted sage-green leaves and tied with a soft satin ribbon. Never wilts and makes a heartfelt birthday, graduation, or anniversary gift.', 2450.00, 10, 'images/products/product-13.jpeg', 4, 1);

-- Gallery Posts (8 visual portfolio stories)
INSERT INTO `posts` (`post_id`, `title`, `description`, `image`, `post_date`) VALUES
(1, 'Behind the Stitches: Sage & Cream Bookmarks', 'Designed for quiet reading afternoons, each bookmark in this botanical set combines tight cotton stitches with soft handmade tassels in our signature sage and cream palette.', 'images/gallery/product-1.jpeg', '2026-11-12 10:30:00'),
(2, 'Eternal Blooms: Blush & Dusty Rose Tulips', 'Every petal is shaped by hand around floral stems so these tulips hold their gentle curve for years—wrapped in satin ribbon ready for gifting across Pakistan.', 'images/gallery/product-13.jpeg', '2026-11-16 15:00:00'),
(3, 'Pastel Ribbon Bow Keychains in Four Shades', 'From soft sage to lilac, blush, and sky blue, our ribbon bow keychains were created to add a playful handmade touch to everyday bags and keys.', 'images/gallery/product-2.jpeg', '2026-11-20 12:15:00'),
(4, 'Floral & Granny Square Envelope Pouches', 'Two distinct moods of slow craft: vintage navy-and-cream granny squares alongside warm burgundy floral motifs finished with hand-tied bows.', 'images/gallery/product-7.jpeg', '2026-11-24 17:40:00'),
(5, 'Custom Amigurumi Duo: Spider-Verse Craft', 'Small details like hooded silhouettes and embroidered emblems take hours of careful tension control—showing how versatile crochet storytelling can be.', 'images/gallery/product-5.jpeg', '2026-11-28 11:05:00'),
(6, 'Warm Table Accents: Crimson Scalloped Coasters', 'Rich berry-red cotton rounds accented with crisp ivory bow stitches bring cozy boutique charm to tea trays and study desks.', 'images/gallery/product-6.jpeg', '2026-12-02 13:25:00'),
(7, 'Ocean Friends: Velvet Whale & Shark Charms', 'Plush chenille yarn gives our tiny whale, shark, and orca phone charms an irresistibly soft squeeze, paired with pearlescent star clasps.', 'images/gallery/product-8.jpeg', '2026-12-06 16:00:00'),
(8, 'Pocket-Sized Bouquets: Daisy, Tulip & Sunflower', 'Created as tiny tokens of appreciation, these mini wrapped flower keychains let you carry a little handmade sunshine wherever you go.', 'images/gallery/product-12.jpeg', '2026-12-10 09:50:00');

-- Sample Orders
INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `total_amount`, `address`, `status`, `customer_name`, `email`, `phone`, `notes`, `payment_method`) VALUES
(1, 2, '2026-12-05 15:20:00', 3650.00, 'House 14, Street 6, F-7/2, Islamabad', 'Delivered', 'Ayesha Khan', 'ayesha@example.com', '+92 321 4567890', 'Please include a small gift note.', 'Cash on Delivery'),
(2, 3, '2026-12-10 18:05:00', 2550.00, 'Apartment 4B, Clifton Block 5, Karachi', 'Processing', 'Zainab Tariq', 'zainab@example.com', '+92 333 9876543', 'Blush pink ribbon preference if available.', 'Cash on Delivery');

INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 12, 1, 2450.00),
(2, 1, 9, 1, 1200.00),
(3, 2, 7, 1, 1850.00),
(4, 2, 1, 1, 450.00);

-- Sample Contact Messages
INSERT INTO `messages` (`message_id`, `name`, `email`, `phone`, `subject`, `message`, `sent_at`) VALUES
(1, 'Mariam Siddiqui', 'mariam@example.com', '+92 301 7788990', 'Custom Colour Tulip Bouquet', 'Hello! Can I order a 7-stem crochet tulip bouquet in lavender and cream for next week?', '2026-12-09 14:12:00'),
(2, 'Saad Ahmed', 'saad@example.com', '+92 312 5544332', 'Bulk Keychain Gift Favors', 'Looking for 15 sakura flower keychains for a university event in Lahore. Do you offer custom gift wrapping?', '2026-12-11 11:30:00');
