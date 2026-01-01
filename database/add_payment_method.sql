-- Add payment_method column to sales table
ALTER TABLE `sales` 
ADD COLUMN `payment_method` VARCHAR(50) NOT NULL DEFAULT 'cod' AFTER `delivery_phone`;
