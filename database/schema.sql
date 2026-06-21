-- Schéma de base de données Era Era
-- Compatible MySQL / MariaDB (même moteur que WordPress/WooCommerce).
-- Préfixe de tables par défaut : ee_ (configurable via DB_PREFIX).

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Catégories de produits (équivalent product_cat WooCommerce)
CREATE TABLE IF NOT EXISTS `ee_categories` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(150) NOT NULL,
    `slug`        VARCHAR(150) NOT NULL,
    `description` TEXT NULL,
    `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_category_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Produits (champs alignés sur le vocabulaire WooCommerce)
CREATE TABLE IF NOT EXISTS `ee_products` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id`    INT UNSIGNED NULL,
    `sku`            VARCHAR(100) NULL,
    `name`           VARCHAR(255) NOT NULL,
    `slug`           VARCHAR(255) NOT NULL,
    `description`    TEXT NULL,
    `price`          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `sale_price`     DECIMAL(10,2) NULL,
    `stock_quantity` INT NOT NULL DEFAULT 0,
    `image`          VARCHAR(255) NULL,
    `is_featured`    TINYINT(1) NOT NULL DEFAULT 0,
    `status`         VARCHAR(20) NOT NULL DEFAULT 'publish', -- publish | draft
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_product_slug` (`slug`),
    KEY `idx_product_category` (`category_id`),
    KEY `idx_product_status` (`status`),
    CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`)
        REFERENCES `ee_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Commandes
CREATE TABLE IF NOT EXISTS `ee_orders` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reference`      VARCHAR(40) NOT NULL,
    `customer_name`  VARCHAR(150) NOT NULL,
    `customer_email` VARCHAR(150) NOT NULL,
    `total`          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status`         VARCHAR(20) NOT NULL DEFAULT 'pending', -- pending | paid | shipped | cancelled
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_order_reference` (`reference`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lignes de commande
CREATE TABLE IF NOT EXISTS `ee_order_items` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id`   INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NULL,
    `name`       VARCHAR(255) NOT NULL,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `quantity`   INT NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    KEY `idx_orderitem_order` (`order_id`),
    CONSTRAINT `fk_orderitem_order` FOREIGN KEY (`order_id`)
        REFERENCES `ee_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
