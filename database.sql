-- Divar Clone Database
-- Created for XAMPP / MySQL (MariaDB)

CREATE DATABASE IF NOT EXISTS `divar`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `divar`;

-- Users table
CREATE TABLE IF NOT EXISTS `user` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `namefull` VARCHAR(100) DEFAULT NULL,
  `mobile` VARCHAR(20) NOT NULL,
  `password` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_mobile` (`mobile`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ads table
CREATE TABLE IF NOT EXISTS `agahi` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `onvan` VARCHAR(150) NOT NULL,
  `karkard` VARCHAR(100) DEFAULT NULL,
  `price` VARCHAR(100) DEFAULT NULL,
  `saat` VARCHAR(100) DEFAULT NULL,
  `img_agahi` VARCHAR(255) DEFAULT NULL,
  `category` VARCHAR(60) DEFAULT 'سایر',
  `city` VARCHAR(60) DEFAULT 'تهران',
  `description` TEXT DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `status` ENUM('active','archived') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_category` (`category`),
  KEY `idx_city` (`city`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data
INSERT INTO `user` (`namefull`, `mobile`, `password`) VALUES
('کاربر نمونه', '09120000000', '12345');

INSERT INTO `agahi` (`onvan`, `karkard`, `price`, `saat`, `img_agahi`, `category`, `city`, `description`) VALUES
('آیفون ۱۳ پرو سالم', 'کارکرده', '۳۵,۰۰۰,۰۰۰ تومان', 'لحظاتی پیش در تهران', 'https://images.unsplash.com/photo-1632661674596-df8be070a5c5?w=600&q=80&auto=format&fit=crop', 'کالای دیجیتال', 'تهران', 'گوشی در حد نو، باتری ۸۹٪، بدون خط و خش.'),
('مبل راحتی ۷ نفره', 'در حد نو', '۱۸,۵۰۰,۰۰۰ تومان', '۱ ساعت پیش در تهران', 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600&q=80&auto=format&fit=crop', 'خانه و آشپزخانه', 'تهران', 'مبل بسیار تمیز و راحت، پارچه نانو.'),
('دوچرخه کوهستان', 'کارکرده', '۶,۲۰۰,۰۰۰ تومان', '۲ ساعت پیش در کرج', 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=600&q=80&auto=format&fit=crop', 'ورزش و سرگرمی', 'کرج', 'دوچرخه سایز ۲۶، دنده سالم، مناسب طبیعت‌گردی.'),
('لپ‌تاپ لنوو ThinkPad', 'کارکرده', '۲۲,۰۰۰,۰۰۰ تومان', 'امروز در تهران', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600&q=80&auto=format&fit=crop', 'کالای دیجیتال', 'تهران', 'i7، رم ۱۶، SSD 512، مناسب برنامه‌نویسی.'),
('پژو ۲۰۶ تیپ ۵', '۱۴۰,۰۰۰ کیلومتر', '۴۸۰,۰۰۰,۰۰۰ تومان', 'دیروز در تهران', 'https://images.unsplash.com/photo-1542362567-b07e54358753?w=600&q=80&auto=format&fit=crop', 'وسایل نقلیه', 'تهران', 'بیمه کامل، فنی سالم، رنگ سفید.');
