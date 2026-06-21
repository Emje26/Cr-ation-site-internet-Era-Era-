-- Données de démonstration Era Era
-- À importer après schema.sql.

INSERT INTO `ee_categories` (`id`, `name`, `slug`, `description`) VALUES
    (1, 'Vêtements', 'vetements', 'Collection de vêtements Era Era.'),
    (2, 'Accessoires', 'accessoires', 'Accessoires et compléments.'),
    (3, 'Maison', 'maison', 'Décoration et art de vivre.');

INSERT INTO `ee_products`
    (`category_id`, `sku`, `name`, `slug`, `description`, `price`, `stock_quantity`, `is_featured`, `status`) VALUES
    (1, 'EE-TS-001', 'T-shirt signature', 't-shirt-signature', 'T-shirt en coton bio, coupe moderne.', 29.90, 50, 1, 'publish'),
    (1, 'EE-HD-002', 'Sweat à capuche', 'sweat-a-capuche', 'Sweat confortable, intérieur molletonné.', 59.00, 30, 1, 'publish'),
    (2, 'EE-CAP-003', 'Casquette logo', 'casquette-logo', 'Casquette ajustable brodée.', 24.50, 80, 0, 'publish'),
    (2, 'EE-BAG-004', 'Tote bag', 'tote-bag', 'Sac en toile résistante, sérigraphié.', 15.00, 120, 1, 'publish'),
    (3, 'EE-MUG-005', 'Mug céramique', 'mug-ceramique', 'Mug 35cl, passe au lave-vaisselle.', 14.90, 60, 0, 'publish'),
    (3, 'EE-CAN-006', 'Bougie parfumée', 'bougie-parfumee', 'Cire végétale, parfum boisé.', 19.90, 40, 1, 'publish');
