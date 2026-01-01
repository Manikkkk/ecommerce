-- Add delivery address and phone columns to sales table
ALTER TABLE `sales` 
ADD COLUMN `delivery_address` TEXT NOT NULL AFTER `sales_date`,
ADD COLUMN `delivery_phone` VARCHAR(100) NOT NULL AFTER `delivery_address`;
