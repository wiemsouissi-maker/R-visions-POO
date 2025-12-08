CREATE DATABASE IF NOT EXISTS `draft_shop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `draft_shop`;

CREATE TABLE `category` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `photos` JSON NOT NULL,
  `price` INT UNSIGNED NOT NULL,
  `description` TEXT NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `category_id` INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_product_category` (`category_id`),
  CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `category` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Vêtements', 'Catégorie pour les vêtements', '2024-01-01 10:00:00', '2024-01-01 10:00:00'),
(2, 'Électronique', 'Catégorie pour les produits électroniques', '2024-01-01 10:00:00', '2024-01-01 10:00:00'),
(3, 'Accessoires', 'Catégorie pour les accessoires', '2024-01-01 10:00:00', '2024-01-01 10:00:00');

INSERT INTO `product` (`id`, `name`, `photos`, `price`, `description`, `quantity`, `created_at`, `updated_at`, `category_id`) VALUES
(1, 'T-shirt blanc', '["https://picsum.photos/200/300"]', 1500, 'Un t-shirt blanc de qualité', 50, '2024-01-01 10:00:00', '2024-01-01 10:00:00', 1),
(2, 'Jean bleu', '["https://picsum.photos/200/301", "https://picsum.photos/200/302"]', 5000, 'Un jean bleu classique', 30, '2024-01-01 10:00:00', '2024-01-01 10:00:00', 1),
(3, 'Smartphone', '["https://picsum.photos/200/303"]', 80000, 'Smartphone dernière génération', 15, '2024-01-01 10:00:00', '2024-01-01 10:00:00', 2),
(4, 'Casque audio', '["https://picsum.photos/200/304"]', 12000, 'Casque audio sans fil', 25, '2024-01-01 10:00:00', '2024-01-01 10:00:00', 2),
(5, 'Montre connectée', '["https://picsum.photos/200/305"]', 25000, 'Montre connectée avec GPS', 20, '2024-01-01 10:00:00', '2024-01-01 10:00:00', 3),
(6, 'Sac à dos', '["https://picsum.photos/200/306"]', 4500, 'Sac à dos résistant', 40, '2024-01-01 10:00:00', '2024-01-01 10:00:00', 3),
(7, 'Chaussures de sport', '["https://picsum.photos/200/307"]', 8000, 'Chaussures de sport confortables', 35, '2024-01-01 10:00:00', '2024-01-01 10:00:00', 1),
(8, 'Tablette', '["https://picsum.photos/200/308"]', 45000, 'Tablette 10 pouces', 12, '2024-01-01 10:00:00', '2024-01-01 10:00:00', 2),
(9, 'Lunettes de soleil', '["https://picsum.photos/200/309"]', 3000, 'Lunettes de soleil UV400', 60, '2024-01-01 10:00:00', '2024-01-01 10:00:00', 3),
(10, 'Veste en cuir', '["https://picsum.photos/200/310"]', 15000, 'Veste en cuir véritable', 10, '2024-01-01 10:00:00', '2024-01-01 10:00:00', 1);