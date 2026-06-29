-- Add columns to users table for password recovery
ALTER TABLE `users`
ADD COLUMN `reset_token` VARCHAR(255) NULL DEFAULT NULL AFTER `address`,
ADD COLUMN `reset_token_expires_at` DATETIME NULL DEFAULT NULL AFTER `reset_token`;

-- Modify user_item table for order tracking
ALTER TABLE `user_item`
ADD COLUMN `tracking_number` VARCHAR(100) NULL DEFAULT NULL AFTER `status`,
ADD COLUMN `estimated_delivery_date` DATE NULL DEFAULT NULL AFTER `tracking_number`,
MODIFY COLUMN `status` ENUM('Added to cart', 'Confirmed', 'Processing', 'Shipped', 'Out for Delivery', 'Delivered', 'Cancelled') NOT NULL;

-- It's good practice to add an index for the new tracking_number for faster lookups
ALTER TABLE `user_item`
ADD INDEX `idx_tracking_number` (`tracking_number`);
