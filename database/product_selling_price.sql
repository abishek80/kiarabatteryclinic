-- Save the entered (GST-inclusive) selling price on the product. Run once on every environment (local + live).
-- Existing products stay NULL; the form rebuilds their selling price from product_price + CGST % + SGST %.
ALTER TABLE `product` ADD COLUMN `selling_price` varchar(30) DEFAULT NULL AFTER `mrp_price`;
