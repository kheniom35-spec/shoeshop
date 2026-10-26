-- ShoeShop Complete Database Backup
-- Generated on 2026-10-26 19:40:22

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('1', 'Men\'s Shoes', 'mens-shoes', '2026-10-26 18:02:34', '2026-10-26 18:02:34');
INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('2', 'Women\'s Shoes', 'womens-shoes', '2026-10-26 18:02:34', '2026-10-26 18:02:34');
INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('3', 'Kids\' Shoes', 'kids-shoes', '2026-10-26 18:02:34', '2026-10-26 18:02:34');
INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES ('4', 'Sports', 'sports', '2026-10-26 18:02:34', '2026-10-26 18:02:34');

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `sizes` varchar(255) DEFAULT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('1', '1', 'Nike Air Max', 'nike-air-max', 'Classic Nike Air Max sneakers for men. Comfortable and stylish.', '3999.00', '50', '/images/products/nike_air_max.jpg', 'Nike', '6,7,8,9,10,11', '1', '2026-10-26 18:02:34', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('2', '1', 'Adidas Ultraboost', 'adidas-ultraboost', 'Premium running shoes with Boost technology.', '4999.00', '30', 'https://images.unsplash.com/photo-1582588678413-dbf45f4823e9?w=600', 'Adidas', '7,8,9,10,11', '1', '2026-10-26 18:02:34', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('3', '1', 'Puma RS-X', 'puma-rs-x', 'Bold and chunky sneakers from Puma.', '2999.00', '40', 'https://images.unsplash.com/photo-1575537302964-96cd47c06b1b?w=600', 'Puma', '6,7,8,9,10', '0', '2026-10-26 18:02:34', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('4', '2', 'Nike React', 'nike-react-women', 'Lightweight and responsive women running shoes.', '3499.00', '35', 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=600', 'Nike', '4,5,6,7,8', '1', '2026-10-26 18:02:34', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('5', '2', 'Adidas Stan Smith', 'adidas-stan-smith', 'Iconic white tennis shoes for women.', '2799.00', '45', 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=600', 'Adidas', '4,5,6,7,8', '0', '2026-10-26 18:02:34', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('6', '3', 'Nike Kids Air', 'nike-kids-air', 'Fun and colorful shoes for kids.', '1999.00', '60', '/images/products/nike_kids_air.jpg', 'Nike', '1,2,3,4,5', '0', '2026-10-26 18:02:34', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('7', '4', 'Asics Gel-Nimbus', 'asics-gel-nimbus', 'Professional running shoes with gel cushioning.', '5499.00', '20', 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=600', 'Asics', '7,8,9,10,11', '1', '2026-10-26 18:02:34', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('8', '4', 'New Balance 990', 'new-balance-990', 'Premium comfort for all-day wear and sports.', '6999.00', '15', 'https://images.unsplash.com/photo-1539185441755-769473a23570?w=600', 'New Balance', '7,8,9,10,11,12', '1', '2026-10-26 18:02:34', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('9', '1', 'Nike Air Force 1', 'nike-air-force-1-282', 'Iconic low-top sneakers with durable leather upper and cushioned sole.', '7995.00', '45', 'https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?w=600', 'Nike', '6,7,8,9,10,11', '1', '2026-10-26 18:11:10', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('10', '1', 'Nike Air Jordan 1', 'nike-air-jordan-1-978', 'Legendary basketball sneaker with premium leather and ankle support.', '12999.00', '20', '/images/products/nike_air_jordan_1.jpg', 'Nike', '7,8,9,10,11', '1', '2026-10-26 18:11:10', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('11', '4', 'Nike Pegasus 40', 'nike-pegasus-40-243', 'Versatile running shoe with React foam and Zoom Air for everyday runs.', '9999.00', '35', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600', 'Nike', '7,8,9,10,11', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('12', '2', 'Nike Air Max 270 Women', 'nike-air-max-270-women-718', 'Lifestyle shoe with the tallest Air unit in heel for all-day comfort.', '8995.00', '30', 'https://images.unsplash.com/photo-1515955656352-a1fa3ffcd111?w=600', 'Nike', '4,5,6,7,8', '1', '2026-10-26 18:11:10', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('13', '3', 'Nike Kids Revolution 6', 'nike-kids-revolution-6-644', 'Lightweight and durable running shoes designed for active kids.', '2999.00', '55', '/images/products/nike_kids_revolution.jpg', 'Nike', '1,2,3,4,5', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('14', '4', 'Nike Metcon 8', 'nike-metcon-8-381', 'Training shoe built for high-intensity workouts and weightlifting.', '10499.00', '25', 'https://images.unsplash.com/photo-1605348532760-6753d2c43329?w=600', 'Nike', '7,8,9,10,11', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('15', '1', 'Puma Suede Classic', 'puma-suede-classic-735', 'Timeless suede sneaker with signature Puma Formstrip on the side.', '4999.00', '40', 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=600', 'Puma', '6,7,8,9,10', '1', '2026-10-26 18:11:10', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('16', '1', 'Puma Smash v2', 'puma-smash-v2-700', 'Court-inspired sneaker with clean canvas upper and rubber outsole.', '2999.00', '50', 'https://images.unsplash.com/photo-1588117305388-c2631a279f82?w=600', 'Puma', '6,7,8,9,10,11', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('17', '2', 'Puma Cali Women', 'puma-cali-women-390', 'California-inspired platform sneaker with premium leather upper.', '5499.00', '28', 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600', 'Puma', '4,5,6,7,8', '1', '2026-10-26 18:11:10', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('18', '4', 'Puma Velocity Nitro 2', 'puma-velocity-nitro-2-550', 'High-performance running shoe with NITRO foam for maximum energy return.', '8999.00', '22', 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=600', 'Puma', '7,8,9,10,11', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('19', '3', 'Puma Kids Anzarun', 'puma-kids-anzarun-334', 'Fun colourful sneakers for kids with cushioned midsole.', '2299.00', '60', '/images/products/puma_kids_anzarun.jpg', 'Puma', '1,2,3,4,5', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:46');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('20', '1', 'Campus Oze', 'campus-oze-851', 'Trendy Indian brand sneaker with mesh upper and lightweight sole.', '1299.00', '70', 'https://images.unsplash.com/photo-1560769629-975ec94e6a86?w=600', 'Campus', '6,7,8,9,10', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('21', '1', 'Campus Ranger', 'campus-ranger-196', 'Sporty everyday sneaker with breathable mesh and cushioned footbed.', '1599.00', '65', 'https://images.unsplash.com/photo-1463100099107-aa0980c362e6?w=600', 'Campus', '6,7,8,9,10,11', '1', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('22', '2', 'Campus Gift', 'campus-gift-543', 'Stylish and affordable women sneaker with soft padding and flexible sole.', '1399.00', '55', 'https://images.unsplash.com/photo-1520256862855-398228c41684?w=600', 'Campus', '4,5,6,7,8', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('23', '4', 'Campus Spin', 'campus-spin-796', 'Sports running shoe with EVA midsole and anti-skid outsole.', '1799.00', '45', 'https://images.unsplash.com/photo-1579338559194-a162d19bf842?w=600', 'Campus', '7,8,9,10,11', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('24', '3', 'Campus Kids Target', 'campus-kids-target-911', 'Affordable and durable kids shoes with velcro strap for easy wear.', '999.00', '80', '/images/products/campus_kids_target.jpg', 'Campus', '1,2,3,4,5', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('25', '1', 'Adidas Samba OG', 'adidas-samba-og-157', 'Classic football-inspired sneaker with suede upper and gum outsole.', '8999.00', '30', 'https://images.unsplash.com/photo-1518002171953-a080ee817e1f?w=600', 'Adidas', '7,8,9,10,11', '1', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('26', '1', 'Adidas Forum Low', 'adidas-forum-low-669', 'Basketball heritage shoe with ankle strap and leather upper.', '7999.00', '35', 'https://images.unsplash.com/photo-1552346154-21d32810aba3?w=600', 'Adidas', '7,8,9,10,11', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('27', '2', 'Adidas Gazelle Women', 'adidas-gazelle-women-975', 'Iconic suede sneaker in classic colourways perfect for everyday style.', '6999.00', '25', 'https://images.unsplash.com/photo-1520256862855-398228c41684?w=600', 'Adidas', '4,5,6,7,8', '1', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('28', '4', 'Adidas Predator Edge', 'adidas-predator-edge-382', 'High-performance football boots with DEMONSKIN texture for ball control.', '11999.00', '15', 'https://images.unsplash.com/photo-1552346154-21d32810aba3?w=600', 'Adidas', '7,8,9,10,11', '1', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('29', '4', 'Adidas Runfalcon 3', 'adidas-runfalcon-3-959', 'Lightweight everyday running shoe with cushioned midsole and flexible sole.', '3999.00', '50', 'https://images.unsplash.com/photo-1587563871167-1ee9c731aefb?w=600', 'Adidas', '7,8,9,10,11', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('30', '3', 'Adidas Kids Racer TR23', 'adidas-kids-racer-tr23-447', 'Sporty kids shoe with hook-and-loop closure and EVA foam cushioning.', '2799.00', '40', '/images/products/adidas_kids_racer.jpg', 'Adidas', '1,2,3,4,5', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('31', '1', 'Red Tape Casual Sneaker', 'red-tape-casual-sneaker-146', 'Premium casual sneaker with PU leather upper and cushioned insole.', '2499.00', '45', 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=600', 'Red Tape', '6,7,8,9,10,11', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('32', '1', 'Red Tape Oxford', 'red-tape-oxford-477', 'Classic leather oxford shoe perfect for formal and semi-formal occasions.', '3499.00', '30', 'https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?w=600', 'Red Tape', '6,7,8,9,10', '1', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('33', '1', 'Red Tape Sports Runner', 'red-tape-sports-runner-668', 'Sports running shoe with mesh upper and anti-skid outsole.', '1999.00', '55', 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=600', 'Red Tape', '7,8,9,10,11', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('34', '2', 'Red Tape Women Loafer', 'red-tape-women-loafer-995', 'Comfortable slip-on loafer with padded collar and flexible outsole.', '2299.00', '35', 'https://images.unsplash.com/photo-1595341888016-a392ef81b7de?w=600', 'Red Tape', '4,5,6,7,8', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('35', '1', 'Reebok Classic Leather', 'reebok-classic-leather-722', 'Clean and timeless leather sneaker with die-cut EVA midsole.', '5499.00', '30', 'https://images.unsplash.com/photo-1581605405669-fcdf81165afa?w=600', 'Reebok', '7,8,9,10,11', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('36', '4', 'Skechers Go Run 7', 'skechers-go-run-7-502', 'Ultra-lightweight running shoe with 5GEN midsole cushioning.', '4299.00', '40', 'https://images.unsplash.com/photo-1562183241-b937e95585b6?w=600', 'Skechers', '7,8,9,10,11', '0', '2026-10-26 18:11:10', '2026-10-26 19:25:47');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `brand`, `sizes`, `featured`, `created_at`, `updated_at`) VALUES ('37', '1', 'Woodland Trekking Boots', 'woodland-trekking-boots-240', 'Heavy-duty outdoor trekking boots with waterproof leather and ankle support.', '6999.00', '20', 'https://images.unsplash.com/photo-1520639888713-7851133b1ed0?w=600', 'Woodland', '7,8,9,10,11', '1', '2026-10-26 18:11:10', '2026-10-26 19:25:47');

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `orders` (`id`, `name`, `email`, `phone`, `address`, `total`, `status`, `created_at`, `updated_at`) VALUES ('1', 'om kheni', 'kheniom35@gmail.com', '9023345580', 'Satellite Road
Sarkhej - Gandhinagar Hwy', '3999.00', 'pending', '2026-10-26 19:32:10', '2026-10-26 19:32:10');

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `size` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `size`, `created_at`, `updated_at`) VALUES ('1', '1', '1', '1', '3999.00', '6', '2026-10-26 19:32:10', '2026-10-26 19:32:10');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=1;
