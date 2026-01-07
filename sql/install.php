<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

return [
    'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . "pcadvancedoptician_option` (
        `id_option` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `option_type` VARCHAR(32) NOT NULL,
        `name` VARCHAR(255) NOT NULL,
        `description` TEXT NULL,
        `price` DECIMAL(20,6) NOT NULL DEFAULT 0,
        `lens_type_id` INT UNSIGNED NULL,
        `lens_index_id` INT UNSIGNED NULL,
        `id_shop` INT UNSIGNED NOT NULL,
        `id_lang` INT UNSIGNED NOT NULL,
        `active` TINYINT(1) NOT NULL DEFAULT 1,
        `position` INT UNSIGNED NOT NULL DEFAULT 0,
        PRIMARY KEY (`id_option`),
        KEY `option_type` (`option_type`),
        KEY `context` (`id_shop`, `id_lang`),
        KEY `lens_context` (`lens_type_id`, `lens_index_id`)
    ) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8mb4;',
    'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . "pcadvancedoptician_graduation` (
        `id_graduation` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `id_cart` INT UNSIGNED NOT NULL,
        `id_product` INT UNSIGNED NOT NULL,
        `id_customer` INT UNSIGNED NULL,
        `configuration` LONGTEXT NOT NULL,
        `final_price` DECIMAL(20,6) NOT NULL DEFAULT 0,
        `prescription_image` VARCHAR(255) NULL,
        `prescription_alt` VARCHAR(255) NULL,
        `created_at` DATETIME NOT NULL,
        PRIMARY KEY (`id_graduation`),
        KEY `cart_product` (`id_cart`, `id_product`)
    ) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8mb4;'
];
