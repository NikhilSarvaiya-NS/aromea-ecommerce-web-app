-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 12, 2026 at 02:43 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aromea`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `a_id` int(11) NOT NULL,
  `a_username` varchar(50) NOT NULL,
  `a_email` varchar(100) NOT NULL,
  `a_password` varchar(255) NOT NULL,
  `a_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`a_id`, `a_username`, `a_email`, `a_password`, `a_time`) VALUES
(1, 'nk_admin', 'admin@gmail.com', 'qazxsw', '2025-08-28 18:23:46');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `cat_id` int(11) NOT NULL,
  `cat_name` varchar(255) NOT NULL,
  `cat_description` text DEFAULT NULL,
  `cat_status` tinyint(1) DEFAULT 1,
  `cat_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`cat_id`, `cat_name`, `cat_description`, `cat_status`, `cat_time`) VALUES
(3, 'Gift', 'Perfume gift sets and combos', 1, 1754998192),
(7, 'Luxury', 'List of luxury perfume', 1, 2025),
(8, 'DailyWear', 'For Daily Use', 1, 2025),
(9, 'Romantic', 'For Romantic or Date', 1, 2025);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `username`, `email`, `message`, `created_at`) VALUES
(4, 'asd', 'asd@gmail.com', 'sieufwoec', '2025-11-05 16:00:08');

-- --------------------------------------------------------

--
-- Table structure for table `home_banners`
--

CREATE TABLE `home_banners` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL COMMENT 'Banner image file name'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_banners`
--

INSERT INTO `home_banners` (`id`, `title`, `subtitle`, `image`) VALUES
(1, 'For Him', 'Refined fragrances for men', '1758958733_banner-05.jpg'),
(2, 'For Her', 'Elegant fragrances for women', '1758958841_banner-04.jpg'),
(3, 'Summer', 'Light & fresh', '1762403123_1758958932_banner-08.jpg'),
(4, 'Winter', 'Warm & cozy', '1762403154_outdoor-beauty-hoarfrost-background-season.jpg'),
(5, 'Monsoon', 'Fresh & earthy', '1758958960_banner-09.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `subscribed_at`) VALUES
(3, 'sihbi@gmail.com', '2025-09-28 04:16:39');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `address1` varchar(255) NOT NULL,
  `address2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `alt_phone` varchar(15) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `payment_method` enum('cod','card','upi') NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `grand_total` decimal(10,2) NOT NULL,
  `status` enum('pending','completed','failed','cancelled') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `full_name`, `email`, `mobile`, `address1`, `address2`, `city`, `state`, `pincode`, `alt_phone`, `notes`, `payment_method`, `subtotal`, `discount`, `grand_total`, `status`, `created_at`) VALUES
(5, 15, 'shyam', 'shyam@gmail.com', '1234567890', 'demo', 'demo', 'demo', 'demo', '1234', '1029384756', 'nothing', 'cod', 5097.00, 199.00, 4898.00, 'pending', '2025-11-06 10:50:10'),
(6, 16, 'ram', 'ram@gmail.com', '1234567890', 'demo', 'demo', 'demo', 'demo', '123', '1029384756', 'nothing', 'card', 4097.00, 199.00, 3898.00, 'pending', '2025-11-06 12:24:06');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(6, 5, 7, 2, 1799.00),
(7, 5, 6, 1, 1499.00),
(8, 6, 8, 1, 999.00),
(9, 6, 5, 1, 1299.00),
(10, 6, 3, 1, 1799.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `p_id` int(11) NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `p_description` text DEFAULT NULL,
  `p_price` decimal(10,2) NOT NULL,
  `p_cat_id` int(11) DEFAULT NULL,
  `p_brand` varchar(255) DEFAULT NULL,
  `season` enum('Summer','Winter','Monsoon','All') NOT NULL DEFAULT 'All',
  `p_gender` varchar(50) DEFAULT 'Male',
  `p_img1` varchar(255) DEFAULT NULL,
  `p_img2` varchar(255) DEFAULT NULL,
  `p_img3` varchar(255) DEFAULT NULL,
  `p_volume_ml` int(11) DEFAULT NULL,
  `p_time` int(11) DEFAULT NULL,
  `p_status` tinyint(1) DEFAULT 1,
  `p_long_description` text NOT NULL,
  `p_fragrance_family` varchar(255) DEFAULT NULL,
  `p_top_notes` varchar(255) DEFAULT NULL,
  `p_middle_notes` varchar(255) DEFAULT NULL,
  `p_base_notes` varchar(255) DEFAULT NULL,
  `p_longevity` varchar(100) DEFAULT NULL,
  `p_sillage` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`p_id`, `p_name`, `p_description`, `p_price`, `p_cat_id`, `p_brand`, `season`, `p_gender`, `p_img1`, `p_img2`, `p_img3`, `p_volume_ml`, `p_time`, `p_status`, `p_long_description`, `p_fragrance_family`, `p_top_notes`, `p_middle_notes`, `p_base_notes`, `p_longevity`, `p_sillage`) VALUES
(1, 'Royal Ember', 'Royal Amber is bold, strong and commanding. It roars with the strength of the Tiger that defines the East of India. The smoky warmth of tobacco and spice unfolds into the vetiver\'s earthy calm and amber’s golden glow. Anchored by dry woods, the perfume resonates with timeless regality.', 1499.00, 7, 'FloraLux', 'Winter', 'Male', '1759079553_1_Royal_Amber_5_copy.jpg', '1759079554_2_RoyalAmber4.jpg', '1759079554_3_RoyalAmber4copy.jpg', 50, 1762405036, 1, 'FRAGANOTE ROYAL AMBER\r\nFraganote Eau De Parfum\r\n\r\nAlcohol Content: (95% v/v) 72% w/w Denatured with t-Butyl Alcohol + Denatonium Benzoate. \r\n\r\nINGREDIENTS: Alcohol Denat., Fragrance (Perfume), Aqua. \r\n\r\nCaution: Flammable until dry. Keep away from flames and heat. Avoid spraying your eyes. Do not use it on irritated skin. Keep out of reach of children. For external use only. \r\n\r\nUsage: Spray the perfume towards your pulse points from 1 feet away. For best result, spray it on your wrist, neckline, back of neck or under elbows. \r\n\r\nStorage: Store it in a cool and dry place. Keep away from direct sunlight and high temperatures. \r\n\r\nBest before 3 years of manufacturing date, specified on the pack.', '', '', '', '', '', ''),
(2, 'Persian Oud', 'Persian Oud borrows its key profile from agarwood, raspberry, and juicy pear. The sensuality of the Bulgarian rose in the top note merges with the freshness of the orange blossom in the heart note. This alluring combination is then made complete with agarwood’s grandeur, amber’s warmth, with undertones of patchouli.', 999.00, 7, 'Lux', 'Monsoon', 'Male', '1759079873_1_Persian_Oud_04.png', '1759079873_2_Persian_Oud_03.png', '1759079874_3_Persian_Oud_05.png', 50, 1762405036, 1, 'FRAGANOTE PERSIAN OUD\r\nFraganote Eau De Parfum\r\n\r\nAlcohol Content: (95% v/v) 80% w/w Denatured with t-Butyl Alcohol + Denatonium Benzoate. \r\n\r\nINGREDIENTS: Alcohol Denat., Fragrance (Perfume), Aqua. \r\n\r\nCaution: Flammable until dry. Keep away from flames and heat. Avoid spraying your eyes. Do not use it on irritated skin. Keep out of reach of children. For external use only. \r\n\r\nUsage: Spray the perfume towards your pulse points from 1 feet away. For best result, spray it on your wrist, neckline, back of neck or under elbows. \r\n\r\nStorage: Store it in a cool and dry place. Keep away from direct sunlight and high temperatures. \r\n\r\nBest before 3 years of manufacturing date, specified on the pack.', '', '', '', '', '', ''),
(3, 'London Bar', 'London Bar embodies the spirit of London\'s elegant nightlife, capturing the essence of a dimly lit bar where spiced rum mingles with the aroma of a lit cigar. This fragrance is your ticket to a world of refined indulgence and intrigue, an olfactory journey that\'s smoky, boozy, spicy, woody and perfect for those unforgettable nights.', 1799.00, 3, 'spark', 'All', 'Male', '1759080017_1_London_Bar_05.png', '1759080018_2_London_Bar_04.png', '1759080018_3_London_Bar_03.png', 50, 1762405036, 1, 'London Bar embodies the spirit of London\'s elegant nightlife, capturing the essence of a dimly lit bar where spiced rum mingles with the aroma of a lit cigar. This fragrance is your ticket to a world of refined indulgence and intrigue, an olfactory journey that\'s smoky, boozy, spicy, woody and perfect for those unforgettable nights.', '', '', '', '', '', ''),
(4, 'Spice Wood', 'Rich, complex, and genderless, this is a typical strong noir fragrance. The combination of warm spices, sweet gourmand notes, and rich woody undertones creates a fragrance that exudes elegance and a mature sophistication that is equally at home on all individuals. It is a gourmand treasure.', 1999.00, 9, 'Rion', 'All', 'Male', '1759080145_1_SpiceWood04.png', '1759080145_2_A7401981_2_1.jpg', '1759080145_3_SpiceWood03.png', 50, 1762405036, 1, 'FRAGANOTE SPICE WOOD\r\nFraganote Eau De Parfum\r\n\r\nAlcohol Content: (95% v/v) 80% w/w Denatured with t-Butyl Alcohol + Denatonium Benzoate. \r\n\r\nINGREDIENTS: Alcohol Denat., Fragrance (Perfume), Aqua. \r\n\r\nCaution: Flammable until dry. Keep away from flames and heat. Avoid spraying your eyes. Do not use it on irritated skin. Keep out of reach of children. For external use only. \r\n\r\nUsage: Spray the perfume towards your pulse points from 1 feet away. For best result, spray it on your wrist, neckline, back of neck or under elbows. \r\n\r\nStorage: Store it in a cool and dry place. Keep away from direct sunlight and high temperatures. \r\n\r\nBest before 3 years of manufacturing date, specified on the pack.', 'sofin', 'ibi', 'ijbij', 'ijbij', 'ijb', 'ijb'),
(5, 'Royal Gardens - West', 'Royal Gardens captures the beauty of palatial gardens and forts of West India. These are places where fruit, flowers, and fort walls meet in timeless elegance. Platters of guava once served in royal durbars and the serenity of lotus lead the way. At its heart bloom tuberose, mogra, Indian jasmine, and orange blossom; florals that adorned palace courtyards. Anchored by the softness of white musk, the fragrance lingers with radiant grace and quiet beauty.', 1299.00, 3, 'Royal', 'Winter', 'Female', '1762404195_1_RoyalGardens6copy.jfif', '1762404195_2_RoyalGardens4copy.jfif', '1762404195_3_RoyalGardens3copy.jfif', 50, 1762404195, 1, 'FRAGANOTE ROYAL GARDENS\r\nFraganote Eau De Parfum\r\n\r\nAlcohol Content: (95% v/v) 72% w/w Denatured with t-Butyl Alcohol + Denatonium Benzoate. \r\n\r\nINGREDIENTS: Alcohol Denat., Fragrance (Perfume), Aqua. \r\n\r\nCaution: Flammable until dry. Keep away from flames and heat. Avoid spraying your eyes. Do not use it on irritated skin. Keep out of reach of children. For external use only. \r\n\r\nUsage: Spray the perfume towards your pulse points from 1 feet away. For best result, spray it on your wrist, neckline, back of neck or under elbows. \r\n\r\nStorage: Store it in a cool and dry place. Keep away from direct sunlight and high temperatures. \r\n\r\nBest before 3 years of manufacturing date, specified on the pack. \r\n\r\nMarketed and Distributed by: Fraganote Fragrances Private Limited, 7/25 D, Second Floor, Kirti Nagar Industrial Area, New Delhi 110015, India.\r\n\r\nManufactured by: Stella Indusstries Limited, Old Khandsa Road, Sector 37, HSIIDC, Gurugram 122 004, Haryana, India.', '', '', '', '', '', ''),
(6, 'Vanilla Wood', 'It\'s not your typical sweet vanilla perfume. Vanilla Wood opens with hints of vanilla bean and Irish cream liqueur and finishes with woody notes of amber and sandalwood in the base. In the middle notes you find floral accents of may rose and jasmine. Vanilla Wood strikes a perfect balance between warmth and strength, making it an ideal choice for anyone seeking a unique, gender-neutral fragrance.', 1499.00, 8, 'FloraLux', 'Summer', 'Unisex', '1762404356_1_2_18.jfif', '1762404357_2_1_17.jfif', '1762404357_3_3_16.jfif', 50, 1762404357, 1, 'FRAGANOTE VANILLA WOOD\r\nFraganote Eau De Parfum\r\n\r\nAlcohol Content: (95% v/v) 80% w/w Denatured with t-Butyl Alcohol + Denatonium Benzoate. \r\n\r\nINGREDIENTS: Alcohol Denat., Fragrance (Perfume), Aqua. \r\n\r\nCaution: Flammable until dry. Keep away from flames and heat. Avoid spraying your eyes. Do not use it on irritated skin. Keep out of reach of children. For external use only. \r\n\r\nUsage: Spray the perfume towards your pulse points from 1 feet away. For best result, spray it on your wrist, neckline, back of neck or under elbows. \r\n\r\nStorage: Store it in a cool and dry place. Keep away from direct sunlight and high temperatures. \r\n\r\nBest before 3 years of manufacturing date, specified on the pack. \r\n\r\nMarketed and Distributed by: Fraganote Fragrances Private Limited, 7/25 D, Second Floor, Kirti Nagar Industrial Area, New Delhi 110015, India.\r\n\r\nManufactured by: Stella Indusstries Limited, Old Khandsa Road, Sector 37, HSIIDC, Gurugram 122 004, Haryana, India.\r\nM. L. No.: M.123-Cos-(H). Permit No.: L-42-A.\r\n\r\nManufactured by: Aroma De France, Block No. 324, Vill. Ranu, Ta. Padra, Dist. Vadodara, Gujarat - 391445, M. L.: GC/942.', '', '', '', '', '', ''),
(7, 'Devil\'s Berry', 'Imagine the sensation of squishing dark berries in your hands–their rich, tangy sweetness filling the air, tempting and irresistible. Devil’s Berry is best described as a seductive and intoxicating fragrance that will leave you wanting more. Crafted for those who seek adventure and thrill, this unisex fragrance blends fruity notes of blackcurrant and cherry with rich depth of mulberry and orange blossom. Whether you’re dressing to impress on a first date or gearing up for an important meeting, Devil’s Berry is your perfect companion. It is the perfect \"finishing touch\" to any first date outfit or a romantic night out. It is your go-to fragrance for moments when confidence is your best accessory.', 1799.00, 7, 'DVM', 'All', 'Unisex', '1762404533_1_1_6.jfif', '1762404533_2_2_7.jfif', '1762404534_3_3_6.jfif', 50, 1762404534, 1, 'FRAGANOTE DEVIL\'S BERRY\r\nFraganote Eau De Parfum\r\n\r\nAlcohol Content: (95% v/v) 80% w/w Denatured with t-Butyl Alcohol + Denatonium Benzoate. \r\n\r\nINGREDIENTS: Alcohol Denat., Fragrance (Perfume), Aqua. \r\n\r\nCaution: Flammable until dry. Keep away from flames and heat. Avoid spraying your eyes. Do not use it on irritated skin. Keep out of reach of children. For external use only. \r\n\r\nUsage: Spray the perfume towards your pulse points from 1 feet away. For best result, spray it on your wrist, neckline, back of neck or under elbows. \r\n\r\nStorage: Store it in a cool and dry place. Keep away from direct sunlight and high temperatures. \r\n\r\nBest before 3 years of manufacturing date, specified on the pack. \r\n\r\nMarketed and Distributed by: Fraganote Fragrances Private Limited, 7/25 D, Second Floor, Kirti Nagar Industrial Area, New Delhi 110015, India.\r\n\r\nManufactured by: Stella Indusstries Limited, Old Khandsa Road, Sector 37, HSIIDC, Gurugram 122 004, Haryana, India.\r\nM. L. No.: M.123-Cos-(H). Permit No.: L-42-A.\r\n\r\nManufactured by: Aroma De France, Block No. 324, Vill. Ranu, Ta. Padra, Dist. Vadodara, Gujarat - 391445, M. L.: GC/942.', '', '', '', '', '', ''),
(8, 'Not Just Mango', 'Not Just Mango is a pulpy, mouth-watering escape to an Indian summer — where mango season rules and every moment feels sun-kissed and carefree. Imagine the fragrance of ripe, golden mangoes — sweet, juicy, and dripping with nostalgia, finished with a fruity, floral and creamy twist. This isn’t just another fruity fragrance — it’s a joyful, flirty celebration of mango in all its messy, delicious glory.', 999.00, 8, 'DVM', 'Monsoon', 'Female', '1762405035_1_1_11.jfif', '1762405036_2_2_13.jfif', '1762405036_3_3_19.jfif', 50, 1762405036, 1, 'FRAGANOTE NOT JUST MANGO\r\nFraganote Eau De Parfum\r\n\r\nAlcohol Content: (95% v/v) 75% w/w Denatured with t-Butyl Alcohol + Denatonium Benzoate. \r\n\r\nINGREDIENTS: Alcohol Denat., Fragrance (Perfume), Aqua. \r\n\r\nCaution: Flammable until dry. Keep away from flames and heat. Avoid spraying your eyes. Do not use it on irritated skin. Keep out of reach of children. For external use only. \r\n\r\nUsage: Spray the perfume towards your pulse points from 1 feet away. For best result, spray it on your wrist, neckline, back of neck or under elbows. \r\n\r\nStorage: Store it in a cool and dry place. Keep away from direct sunlight and high temperatures. \r\n\r\nBest before 3 years of manufacturing date, specified on the pack. \r\n\r\nMarketed and Distributed by: Fraganote Fragrances Private Limited, 7/25 D, Second Floor, Kirti Nagar Industrial Area, New Delhi 110015, India.\r\n\r\nManufactured by: Stella Indusstries Limited, Old Khandsa Road, Sector 37, HSIIDC, Gurugram 122 004, Haryana, India.\r\nM. L. No.: M.123-Cos-(H). Permit No.: L-42-A.\r\n\r\nManufactured by: Aroma De France, Block No. 324, Vill. Ranu, Ta. Padra, Dist. Vadodara, Gujarat - 391445, M. L.: GC/942.', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `review` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `site_name` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `site_name`, `logo`, `address`, `phone`, `email`, `facebook`, `instagram`, `twitter`, `updated_at`) VALUES
(1, 'Aromea', '1759081114_Gemini_Generated_Image_uq9eziuq9eziuq9e-removebg-preview.png', 'Coza Store HQ, 8th Floor, 379 Hudson St, New York, NY 10018, US', '+1 (800) 123-6879445', 'aromea@gmail.com', 'https://facebook.com', 'https://instagram.com', 'https://twitter.com', '2025-09-28 17:38:34');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `button_text` varchar(100) DEFAULT 'Shop Now',
  `button_url` varchar(255) DEFAULT 'product.php',
  `image` varchar(255) NOT NULL,
  `animation_title` varchar(50) DEFAULT 'fadeInDown',
  `animation_subtitle` varchar(50) DEFAULT 'fadeInUp',
  `animation_button` varchar(50) DEFAULT 'zoomIn',
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `subtitle`, `button_text`, `button_url`, `image`, `animation_title`, `animation_subtitle`, `animation_button`, `sort_order`, `status`, `created_at`) VALUES
(1, 'abc', 'hgi', 'Shop Now', 'product.php', '1758893638_banner-01.jpg', 'fadeInDown', 'fadeInUp', 'zoomIn', 0, 0, '2025-09-26 13:33:58'),
(3, 'new demo', 'mean collection', 'Shop Now', 'product.php', '1758944988_banner-06.jpg', 'fadeInDown', 'fadeInUp', 'zoomIn', 2, 0, '2025-09-27 03:47:09'),
(4, 'New Arrivals', 'New collection for man and woman', 'Shop Now', 'product.php', '1758945651_front-view-cologne-bottle-branch-rotten-wood-nude-background.jpg', 'fadeInUp', 'fadeInLeft', 'jackInTheBox', 1, 1, '2025-09-27 04:00:51'),
(5, 'Let Your Aura Speaks', 'Welcome To Store Of Aura', 'Shop Now', 'product.php', '1759082566_freepik__talk__54360.png', 'fadeInLeft', 'fadeInRight', 'zoomInUp', 0, 1, '2025-09-28 17:51:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `u_id` int(11) NOT NULL,
  `u_username` varchar(50) NOT NULL,
  `u_password` varchar(255) NOT NULL,
  `u_email` varchar(100) NOT NULL,
  `u_mno` varchar(15) NOT NULL,
  `u_time` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`u_id`, `u_username`, `u_password`, `u_email`, `u_mno`, `u_time`) VALUES
(15, 'shyam', '$2y$10$rrrvxpUG3ij9wCv0Ppd0tugKe9oP6vVE.NbJLHvp3pFDlDi6.rqnO', 'shyam@gmail.com', '1234567890', 1762406348),
(16, 'ram', '$2y$10$B.1GwXg7emZwlMuKL/87UuYTTHRCxcU4.uuqhgMoY73U8Vf99YFVW', 'ram@gmail.com', '1234567890', 1762406510),
(17, 'john', '$2y$10$GtmsO1di4fU1JyQIh9Rqleq1.E1DsCCVlEp1zQuZE93oJ75i0NB7S', 'john@gmail.com', '1234567890', 1762406651);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`a_id`),
  ADD UNIQUE KEY `a_username` (`a_username`),
  ADD UNIQUE KEY `a_email` (`a_email`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_banners`
--
ALTER TABLE `home_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`p_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`u_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `home_banners`
--
ALTER TABLE `home_banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `u_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`u_id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`p_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`u_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`p_id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`p_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
