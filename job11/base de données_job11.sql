USE `draft_shop`;

CREATE TABLE `clothing` (
  `product_id` INT UNSIGNED NOT NULL,
  `size` VARCHAR(50) NOT NULL,
  `color` VARCHAR(50) NOT NULL,
  `type` VARCHAR(100) NOT NULL,
  `material_fee` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`product_id`),
  CONSTRAINT `fk_clothing_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `electronic` (
  `product_id` INT UNSIGNED NOT NULL,
  `brand` VARCHAR(100) NOT NULL,
  `warranty_fee` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`product_id`),
  CONSTRAINT `fk_electronic_product` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `clothing` (`product_id`, `size`, `color`, `type`, `material_fee`) VALUES
(1, 'M', 'Blanc', 'T-shirt', 200),
(2, 'L', 'Bleu', 'Jean', 500),
(7, '42', 'Noir', 'Chaussures', 800),
(10, 'L', 'Marron', 'Veste', 1500);

INSERT INTO `electronic` (`product_id`, `brand`, `warranty_fee`) VALUES
(3, 'Samsung', 5000),
(4, 'Sony', 2000),
(8, 'Apple', 8000);
