-- database/schema.sql
-- Complete Database Schema for Cashback & Coupon Website

-- Drop tables if exists
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `withdrawal_requests`;
DROP TABLE IF EXISTS `referral_earnings`;
DROP TABLE IF EXISTS `referrals`;
DROP TABLE IF EXISTS `cashback_transactions`;
DROP TABLE IF EXISTS `clicks`;
DROP TABLE IF EXISTS `user_favorites`;
DROP TABLE IF EXISTS `coupon_uses`;
DROP TABLE IF EXISTS `coupons`;
DROP TABLE IF EXISTS `deals`;
DROP TABLE IF EXISTS `stores`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- Users table
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `mobile` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `avatar` varchar(255) DEFAULT NULL,
  `referral_code` varchar(20) UNIQUE DEFAULT NULL,
  `referred_by` int(11) DEFAULT NULL,
  `wallet_balance` decimal(10,2) DEFAULT 0.00,
  `total_cashback_earned` decimal(10,2) DEFAULT 0.00,
  `total_withdrawn` decimal(10,2) DEFAULT 0.00,
  `email_verified` tinyint(1) DEFAULT 0,
  `mobile_verified` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_referral_code` (`referral_code`),
  KEY `idx_referred_by` (`referred_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin
INSERT INTO `users` (`name`, `email`, `password`, `role`, `referral_code`, `status`) 
VALUES ('Admin', 'admin@cashbackhub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, 'active');
-- Default password: password

-- Categories table
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL UNIQUE,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_slug` (`slug`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Stores table
CREATE TABLE `stores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL UNIQUE,
  `category_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `website_url` varchar(255) NOT NULL,
  `affiliate_network` varchar(50) DEFAULT NULL,
  `affiliate_id` varchar(100) DEFAULT NULL,
  `cashback_percentage` decimal(5,2) DEFAULT 0.00,
  `cashback_type` enum('percentage','flat','variable') DEFAULT 'percentage',
  `cashback_amount` decimal(10,2) DEFAULT 0.00,
  `cashback_terms` text DEFAULT NULL,
  `tracking_time` int(11) DEFAULT 48 COMMENT 'Hours for tracking',
  `confirmation_time` int(11) DEFAULT 90 COMMENT 'Days for confirmation',
  `featured` tinyint(1) DEFAULT 0,
  `trending` tinyint(1) DEFAULT 0,
  `rating` decimal(2,1) DEFAULT 0.0,
  `total_clicks` int(11) DEFAULT 0,
  `total_orders` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category_id`),
  KEY `idx_slug` (`slug`),
  KEY `idx_featured` (`featured`),
  KEY `idx_trending` (`trending`),
  KEY `idx_active` (`is_active`),
  FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Deals table
CREATE TABLE `deals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `store_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL UNIQUE,
  `description` text DEFAULT NULL,
  `deal_url` varchar(500) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `deal_type` enum('offer','deal','sale','discount') DEFAULT 'deal',
  `discount_type` enum('percentage','flat','bogo','free_shipping') DEFAULT 'percentage',
  `discount_value` varchar(50) DEFAULT NULL,
  `original_price` decimal(10,2) DEFAULT NULL,
  `discounted_price` decimal(10,2) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `hot_deal` tinyint(1) DEFAULT 0,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `total_clicks` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_store` (`store_id`),
  KEY `idx_slug` (`slug`),
  KEY `idx_featured` (`featured`),
  KEY `idx_active` (`is_active`),
  KEY `idx_dates` (`start_date`, `end_date`),
  FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Coupons table
CREATE TABLE `coupons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `store_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL UNIQUE,
  `description` text DEFAULT NULL,
  `coupon_code` varchar(50) NOT NULL,
  `coupon_type` enum('code','deal','sale') DEFAULT 'code',
  `discount_type` enum('percentage','flat','bogo','free_shipping') DEFAULT 'percentage',
  `discount_value` varchar(50) DEFAULT NULL,
  `minimum_order` decimal(10,2) DEFAULT NULL,
  `maximum_discount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) DEFAULT 0,
  `success_count` int(11) DEFAULT 0,
  `featured` tinyint(1) DEFAULT 0,
  `verified` tinyint(1) DEFAULT 0,
  `exclusive` tinyint(1) DEFAULT 0,
  `start_date` datetime DEFAULT NULL,
  `expiry_date` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_store` (`store_id`),
  KEY `idx_slug` (`slug`),
  KEY `idx_code` (`coupon_code`),
  KEY `idx_featured` (`featured`),
  KEY `idx_active` (`is_active`),
  KEY `idx_expiry` (`expiry_date`),
  FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Coupon uses table
CREATE TABLE `coupon_uses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `coupon_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `success` tinyint(1) DEFAULT 0,
  `feedback` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_coupon` (`coupon_id`),
  KEY `idx_user` (`user_id`),
  FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- User favorites table
CREATE TABLE `user_favorites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `store_id` int(11) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_store_unique` (`user_id`, `store_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_store` (`store_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Clicks tracking table
CREATE TABLE `clicks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `store_id` int(11) NOT NULL,
  `click_type` enum('store','deal','coupon') DEFAULT 'store',
  `reference_id` int(11) DEFAULT NULL COMMENT 'deal_id or coupon_id',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `referrer` varchar(500) DEFAULT NULL,
  `device_type` varchar(50) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_store` (`store_id`),
  KEY `idx_type` (`click_type`),
  KEY `idx_date` (`created_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cashback transactions table
CREATE TABLE `cashback_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `store_id` int(11) NOT NULL,
  `click_id` int(11) DEFAULT NULL,
  `order_id` varchar(100) DEFAULT NULL,
  `order_amount` decimal(10,2) NOT NULL,
  `cashback_percentage` decimal(5,2) NOT NULL,
  `total_cashback` decimal(10,2) NOT NULL,
  `user_cashback` decimal(10,2) NOT NULL,
  `admin_commission` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','approved','rejected','paid') DEFAULT 'pending',
  `tracking_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `confirmation_date` datetime DEFAULT NULL,
  `approval_date` datetime DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_store` (`store_id`),
  KEY `idx_status` (`status`),
  KEY `idx_dates` (`tracking_date`, `confirmation_date`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`click_id`) REFERENCES `clicks` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Referrals table
CREATE TABLE `referrals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `referrer_id` int(11) NOT NULL,
  `referred_id` int(11) NOT NULL,
  `referral_code` varchar(20) NOT NULL,
  `bonus_earned` decimal(10,2) DEFAULT 0.00,
  `bonus_status` enum('pending','credited') DEFAULT 'pending',
  `bonus_date` datetime DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_referrer` (`referrer_id`),
  KEY `idx_referred` (`referred_id`),
  FOREIGN KEY (`referrer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`referred_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Referral earnings table
CREATE TABLE `referral_earnings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `referrer_id` int(11) NOT NULL,
  `referred_id` int(11) NOT NULL,
  `cashback_transaction_id` int(11) NOT NULL,
  `earning_amount` decimal(10,2) NOT NULL,
  `earning_percentage` decimal(5,2) NOT NULL,
  `status` enum('pending','credited') DEFAULT 'pending',
  `credited_date` datetime DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_referrer` (`referrer_id`),
  KEY `idx_referred` (`referred_id`),
  KEY `idx_transaction` (`cashback_transaction_id`),
  FOREIGN KEY (`referrer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`referred_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`cashback_transaction_id`) REFERENCES `cashback_transactions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Withdrawal requests table
CREATE TABLE `withdrawal_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `withdrawal_method` enum('bank_transfer','upi','paytm','paypal') NOT NULL,
  `account_details` text NOT NULL,
  `status` enum('pending','processing','completed','rejected') DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `processed_date` datetime DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_status` (`status`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Notifications table
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('cashback','withdrawal','referral','deal','coupon','system') DEFAULT 'system',
  `reference_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_read` (`is_read`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Activity logs table
CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_date` (`created_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample categories
INSERT INTO `categories` (`name`, `slug`, `description`, `display_order`, `is_active`) VALUES
('Fashion & Apparel', 'fashion-apparel', 'Clothing, footwear and fashion accessories', 1, 1),
('Electronics & Gadgets', 'electronics-gadgets', 'Mobiles, laptops, cameras and electronics', 2, 1),
('Home & Kitchen', 'home-kitchen', 'Furniture, home decor and kitchen appliances', 3, 1),
('Beauty & Personal Care', 'beauty-personal-care', 'Cosmetics, skincare and personal care products', 4, 1),
('Books & Education', 'books-education', 'Books, courses and educational materials', 5, 1),
('Travel & Hotels', 'travel-hotels', 'Flight bookings, hotels and travel packages', 6, 1),
('Food & Restaurants', 'food-restaurants', 'Food delivery and restaurant bookings', 7, 1),
('Health & Fitness', 'health-fitness', 'Health supplements, fitness equipment', 8, 1),
('Web Hosting & Domains', 'web-hosting-domains', 'Web hosting services and domain registration', 9, 1),
('Online Courses', 'online-courses', 'Online learning platforms and courses', 10, 1);
