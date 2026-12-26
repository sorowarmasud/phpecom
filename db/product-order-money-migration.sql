ALTER TABLE `product_order`
    MODIFY COLUMN `product_price` DECIMAL(12,2) NOT NULL,
    MODIFY COLUMN `product_total` DECIMAL(12,2) NOT NULL,
    MODIFY COLUMN `product_dis` DECIMAL(12,2) NOT NULL,
    MODIFY COLUMN `product_ship_ch` DECIMAL(12,2) NOT NULL,
    MODIFY COLUMN `product_grand_total` DECIMAL(12,2) NOT NULL;
