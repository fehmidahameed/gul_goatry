-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2026 at 07:55 PM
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
-- Database: `fehmi`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'Login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-25 20:04:56'),
(2, 1, 'Login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-25 20:16:50'),
(3, 1, 'Login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-25 20:20:01'),
(4, 1, 'Login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-25 20:23:26'),
(5, 1, 'Login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-25 20:30:03'),
(6, 1, 'Login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-25 20:32:04'),
(7, 1, 'Login', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-26 21:13:32'),
(8, 1, 'Logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-26 22:48:42');

-- --------------------------------------------------------

--
-- Table structure for table `animals`
--

CREATE TABLE `animals` (
  `id` int(11) NOT NULL,
  `tag_number` varchar(50) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `type` enum('goat','sheep') NOT NULL,
  `breed` varchar(100) DEFAULT NULL,
  `gender` enum('male','female') NOT NULL,
  `birth_date` date DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `weight_kg` decimal(5,2) DEFAULT NULL,
  `status` enum('active','pregnant','lactating','sold','deceased') DEFAULT 'active',
  `purchase_price` decimal(10,2) DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `mother_id` int(11) DEFAULT NULL,
  `father_id` int(11) DEFAULT NULL,
  `health_status` enum('healthy','sick','treatment','quarantine') DEFAULT 'healthy',
  `vet_notes` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `animals`
--

INSERT INTO `animals` (`id`, `tag_number`, `name`, `type`, `breed`, `gender`, `birth_date`, `color`, `weight_kg`, `status`, `purchase_price`, `purchase_date`, `mother_id`, `father_id`, `health_status`, `vet_notes`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'G001', 'Gulab', 'goat', 'Beetal', 'male', '2025-01-15', 'Brown', 45.50, 'active', 12000.00, '2025-01-20', NULL, NULL, 'healthy', NULL, NULL, '2026-08-25 19:40:26', NULL),
(2, 'G002', 'Gulshan', 'goat', 'Beetal', 'female', '2024-06-10', 'White', 35.00, 'pregnant', 15000.00, '2024-07-01', NULL, NULL, 'healthy', 'Recovered from Digestive issues', NULL, '2026-08-25 19:40:26', '2026-08-25 21:02:59'),
(3, 'G003', 'Gulkand', 'goat', 'Nachi', 'female', '2024-08-20', 'Black', 32.50, 'lactating', 14000.00, '2024-09-01', NULL, NULL, 'healthy', NULL, NULL, '2026-08-25 19:40:26', NULL),
(4, 'G004', 'Gulfam', 'goat', 'Damani', 'female', '2024-11-05', 'Brown', 30.00, 'active', 10000.00, '2024-11-15', NULL, NULL, 'healthy', NULL, NULL, '2026-08-25 19:40:26', NULL),
(5, 'G005', 'Gulrez', 'goat', 'Beetal', 'male', '2025-03-01', 'White', 40.00, 'active', 8000.00, '2025-03-10', NULL, NULL, 'healthy', NULL, NULL, '2026-08-25 19:40:26', NULL),
(6, 'S001', 'Sheru', 'sheep', 'Balkhi', 'male', '2024-12-01', 'White', 65.00, 'active', 18000.00, '2024-12-10', NULL, NULL, 'healthy', NULL, NULL, '2026-08-25 19:40:26', NULL),
(7, 'S002', 'Simran', 'sheep', 'Karakul', 'female', '2024-07-15', 'Black', 55.00, 'pregnant', 20000.00, '2024-08-01', NULL, NULL, 'healthy', NULL, NULL, '2026-08-25 19:40:26', NULL),
(8, 'S003', 'Sonia', 'sheep', 'Balkhi', 'female', '2024-09-20', 'White', 50.00, 'lactating', 16000.00, '2024-10-01', NULL, NULL, 'healthy', NULL, NULL, '2026-08-25 19:40:26', NULL),
(9, 'S004', 'Sultan', 'sheep', 'Karakul', 'male', '2025-02-01', 'Black', 70.00, 'active', 22000.00, '2025-02-10', NULL, NULL, 'healthy', NULL, NULL, '2026-08-25 19:40:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `breeding_records`
--

CREATE TABLE `breeding_records` (
  `id` int(11) NOT NULL,
  `female_id` int(11) NOT NULL,
  `male_id` int(11) NOT NULL,
  `mating_date` date NOT NULL,
  `expected_delivery` date DEFAULT NULL,
  `actual_delivery` date DEFAULT NULL,
  `pregnancy_status` enum('confirmed','suspected','failed','delivered') DEFAULT 'suspected',
  `offspring_count` int(11) DEFAULT 0,
  `offspring_alive` int(11) DEFAULT 0,
  `notes` text DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `breeding_records`
--

INSERT INTO `breeding_records` (`id`, `female_id`, `male_id`, `mating_date`, `expected_delivery`, `actual_delivery`, `pregnancy_status`, `offspring_count`, `offspring_alive`, `notes`, `recorded_by`, `created_at`) VALUES
(1, 2, 1, '2026-07-15', '2026-12-15', NULL, 'confirmed', 0, 0, 'Successful mating, pregnancy confirmed', 1, '2026-08-25 19:40:26'),
(2, 3, 5, '2026-07-20', '2026-12-20', NULL, 'confirmed', 0, 0, 'Pregnancy confirmed, healthy', 1, '2026-08-25 19:40:26');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `total_orders` int(11) DEFAULT 0,
  `total_spent` decimal(10,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `customer_name`, `phone`, `email`, `address`, `total_orders`, `total_spent`, `created_at`) VALUES
(1, 'Ahmed Khan', '0300-1111111', 'ahmed@gmail.com', 'Lahore, Pakistan', 0, 0.00, '2026-08-25 19:40:26'),
(2, 'Fatima Ali', '0301-2222222', 'fatima@gmail.com', 'Karachi, Pakistan', 0, 0.00, '2026-08-25 19:40:26'),
(3, 'Muhammad Usman', '0302-3333333', 'usman@gmail.com', 'Islamabad, Pakistan', 0, 0.00, '2026-08-25 19:40:26');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `expense_category` enum('feed','medical','equipment','staff','transport','utilities','maintenance','other') NOT NULL,
  `description` text NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `expense_date` date NOT NULL,
  `payment_method` enum('cash','bank','online') DEFAULT 'cash',
  `receipt_number` varchar(50) DEFAULT NULL,
  `vendor` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `expense_category`, `description`, `amount`, `expense_date`, `payment_method`, `receipt_number`, `vendor`, `notes`, `recorded_by`, `created_at`) VALUES
(1, 'feed', 'Monthly hay purchase', 25000.00, '2026-08-01', 'cash', NULL, 'Hay Supply Co', NULL, 1, '2026-08-25 19:40:26'),
(2, 'feed', 'Goat feed supplement', 15000.00, '2026-08-05', 'cash', NULL, 'Feed Mart', NULL, 1, '2026-08-25 19:40:26'),
(3, 'medical', 'Vaccination for goats', 8000.00, '2026-08-10', 'cash', NULL, 'Dr. Khan Vet', NULL, 1, '2026-08-25 19:40:26'),
(4, 'equipment', 'Milking machine', 45000.00, '2026-08-12', 'cash', NULL, 'Farm Equipment', NULL, 1, '2026-08-25 19:40:26'),
(5, 'staff', 'Staff salary - July', 60000.00, '2026-08-01', 'cash', NULL, 'Staff', NULL, 1, '2026-08-25 19:40:26'),
(6, 'transport', 'Product delivery', 5000.00, '2026-08-15', 'cash', NULL, 'Transport Service', NULL, 1, '2026-08-25 19:40:26'),
(7, 'utilities', 'Electricity bill', 12000.00, '2026-08-20', 'cash', NULL, 'Utility Company', NULL, 1, '2026-08-25 19:40:26'),
(8, 'maintenance', 'Fence repair', 8000.00, '2026-08-18', 'cash', NULL, 'Construction Services', NULL, 1, '2026-08-25 19:40:26');

-- --------------------------------------------------------

--
-- Table structure for table `farm_settings`
--

CREATE TABLE `farm_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_group` varchar(50) DEFAULT 'general',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `farm_settings`
--

INSERT INTO `farm_settings` (`id`, `setting_key`, `setting_value`, `setting_group`, `created_at`, `updated_at`) VALUES
(1, 'farm_name', 'GUL GOATRY FARMING', 'general', '2026-08-25 19:40:26', NULL),
(2, 'farm_address', '123 Farm Road, Punjab, Pakistan', 'general', '2026-08-25 19:40:26', NULL),
(3, 'farm_phone', '0300-0000000', 'general', '2026-08-25 19:40:26', NULL),
(4, 'farm_email', 'info@gulgoatry.com', 'general', '2026-08-25 19:40:26', NULL),
(5, 'currency', 'PKR', 'general', '2026-08-25 19:40:26', NULL),
(6, 'timezone', 'Asia/Karachi', 'general', '2026-08-25 19:40:26', NULL),
(7, 'low_stock_threshold', '10', 'inventory', '2026-08-25 19:40:26', NULL),
(8, 'tax_rate', '5', 'invoice', '2026-08-25 19:40:26', NULL),
(9, 'invoice_prefix', 'GUL-', 'invoice', '2026-08-25 19:40:26', NULL),
(10, 'maintenance_mode', '0', 'system', '2026-08-25 19:40:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `feeding_schedule`
--

CREATE TABLE `feeding_schedule` (
  `id` int(11) NOT NULL,
  `animal_type` enum('goat','sheep') NOT NULL,
  `age_group` enum('kid/lamb','yearling','adult','pregnant','lactating') NOT NULL,
  `feed_type` varchar(100) NOT NULL,
  `quantity_kg` decimal(5,2) NOT NULL,
  `frequency_per_day` int(11) DEFAULT 2,
  `time_slot` varchar(50) DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feeding_schedule`
--

INSERT INTO `feeding_schedule` (`id`, `animal_type`, `age_group`, `feed_type`, `quantity_kg`, `frequency_per_day`, `time_slot`, `instructions`, `created_at`, `updated_at`) VALUES
(1, 'goat', 'kid/lamb', 'Milk Replacer + Starter Feed', 1.50, 3, '8am, 12pm, 6pm', 'Mix milk replacer with warm water', '2026-08-25 19:40:26', NULL),
(2, 'goat', 'yearling', 'Hay + Grain Mix', 2.50, 2, '7am, 5pm', 'Provide fresh water always', '2026-08-25 19:40:26', NULL),
(3, 'goat', 'adult', 'Hay + Grains + Minerals', 3.00, 2, '7am, 5pm', 'Include mineral salt lick', '2026-08-25 19:40:26', NULL),
(4, 'goat', 'pregnant', 'Alfalfa + Grain Mix + Supplements', 3.50, 3, '6am, 12pm, 6pm', 'Increase feed in last trimester', '2026-08-25 19:40:26', NULL),
(5, 'goat', 'lactating', 'Alfalfa + Grain Mix + Protein', 4.00, 3, '6am, 12pm, 6pm', 'High protein diet for milk production', '2026-08-25 19:40:26', NULL),
(6, 'sheep', 'kid/lamb', 'Milk Replacer', 1.50, 3, '8am, 12pm, 6pm', 'Gradually introduce solids', '2026-08-25 19:40:26', NULL),
(7, 'sheep', 'yearling', 'Hay + Silage', 2.50, 2, '8am, 4pm', 'Provide clean water', '2026-08-25 19:40:26', NULL),
(8, 'sheep', 'adult', 'Hay + Silage + Minerals', 3.50, 2, '8am, 4pm', 'Include salt block', '2026-08-25 19:40:26', NULL),
(9, 'sheep', 'pregnant', 'Silage + Supplements', 4.50, 2, '7am, 3pm', 'Increase calcium intake', '2026-08-25 19:40:26', NULL),
(10, 'sheep', 'lactating', 'Alfalfa + Grain Mix', 4.00, 3, '6am, 12pm, 6pm', 'High energy diet', '2026-08-25 19:40:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `health_records`
--

CREATE TABLE `health_records` (
  `id` int(11) NOT NULL,
  `animal_id` int(11) NOT NULL,
  `record_date` date NOT NULL,
  `condition` varchar(100) NOT NULL,
  `symptoms` text DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `treatment` text DEFAULT NULL,
  `medicine` varchar(100) DEFAULT NULL,
  `dosage` varchar(50) DEFAULT NULL,
  `vet_name` varchar(100) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `follow_up_date` date DEFAULT NULL,
  `recovered` tinyint(1) DEFAULT 0,
  `notes` text DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `health_records`
--

INSERT INTO `health_records` (`id`, `animal_id`, `record_date`, `condition`, `symptoms`, `diagnosis`, `treatment`, `medicine`, `dosage`, `vet_name`, `cost`, `follow_up_date`, `recovered`, `notes`, `recorded_by`, `created_at`) VALUES
(1, 1, '2026-08-05', 'Fever', 'High temperature, loss of appetite', 'Bacterial infection', 'Antibiotics for 5 days', 'Amoxicillin', NULL, 'Dr. Khan', 1500.00, NULL, 0, NULL, 1, '2026-08-25 19:40:26'),
(2, 2, '2026-08-10', 'Digestive issues', 'Bloating, reduced eating', 'Gastric issues', 'Digestive medicine', 'Digestive Syrup', NULL, 'Dr. Ahmed', 800.00, NULL, 1, NULL, 1, '2026-08-25 19:40:26');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_movements`
--

CREATE TABLE `inventory_movements` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `movement_type` enum('in','out','adjustment') NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `previous_quantity` decimal(10,2) NOT NULL,
  `new_quantity` decimal(10,2) NOT NULL,
  `reference_type` varchar(50) DEFAULT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','warning','success','danger') DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `link` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `is_read`, `link`, `created_at`) VALUES
(1, 1, 'Welcome to GUL GOATRY FARMING', 'Your farm management system is ready!', 'success', 0, '/dashboard', '2026-08-25 19:40:26'),
(2, 1, 'Low Stock Alert', 'Some products are running low on stock', 'warning', 0, '/products/stock', '2026-08-25 19:40:26');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `order_date` datetime NOT NULL,
  `delivery_date` date DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `tax` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','bank_transfer','online','credit') DEFAULT 'cash',
  `payment_status` enum('paid','partial','pending') DEFAULT 'pending',
  `order_status` enum('pending','processing','ready','delivered','cancelled') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `customer_name`, `customer_phone`, `customer_email`, `customer_address`, `order_date`, `delivery_date`, `subtotal`, `discount`, `tax`, `total_amount`, `payment_method`, `payment_status`, `order_status`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'ORD-20260801-0001', 'Ahmed Khan', '0300-1111111', NULL, NULL, '2026-08-01 10:30:00', NULL, 3400.00, 0.00, 170.00, 3570.00, 'cash', 'paid', 'delivered', NULL, 1, '2026-08-25 19:40:27', NULL),
(2, 'ORD-20260805-0002', 'Fatima Ali', '0301-2222222', NULL, NULL, '2026-08-05 14:15:00', NULL, 5000.00, 200.00, 240.00, 5040.00, 'online', 'paid', 'processing', NULL, 1, '2026-08-25 19:40:27', NULL),
(3, 'ORD-20260810-0003', 'Muhammad Usman', '0302-3333333', NULL, NULL, '2026-08-10 09:45:00', NULL, 7200.00, 0.00, 360.00, 7560.00, 'bank_transfer', 'pending', 'pending', NULL, 1, '2026-08-25 19:40:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `total_price`, `notes`) VALUES
(1, 1, 1, 2.00, 850.00, 1700.00, NULL),
(2, 1, 6, 1.00, 1800.00, 1800.00, NULL),
(3, 2, 4, 1.00, 1800.00, 1800.00, NULL),
(4, 2, 2, 3.00, 950.00, 2850.00, NULL),
(5, 2, 19, 1.00, 3500.00, 3500.00, NULL),
(6, 3, 3, 1.00, 2500.00, 2500.00, NULL),
(7, 3, 9, 2.00, 1200.00, 2400.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `unit` enum('liter','kg','piece','gram','dozen','bundle') DEFAULT 'kg',
  `price_per_unit` decimal(10,2) NOT NULL,
  `wholesale_price` decimal(10,2) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` decimal(10,2) DEFAULT 0.00,
  `min_stock_level` decimal(10,2) DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_featured` tinyint(1) DEFAULT 0,
  `seasonal` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `product_name`, `description`, `sku`, `unit`, `price_per_unit`, `wholesale_price`, `cost_price`, `stock_quantity`, `min_stock_level`, `image`, `is_active`, `is_featured`, `seasonal`, `created_at`, `updated_at`) VALUES
(1, 1, 'Fresh Goat Milk', 'Pure organic goat milk, rich in nutrients', NULL, 'liter', 850.00, NULL, NULL, 50.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(2, 1, 'Fresh Sheep Milk', 'Premium sheep milk, creamy and delicious', NULL, 'liter', 950.00, NULL, NULL, 40.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(3, 1, 'Goat Cheese', 'Handmade artisan cheese from goat milk', NULL, 'kg', 2500.00, NULL, NULL, 20.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(4, 1, 'Sheep Yogurt', 'Traditional yogurt from sheep milk', NULL, 'kg', 1800.00, NULL, NULL, 25.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(5, 1, 'Goat Butter', 'Pure butter from organic goat milk', NULL, 'kg', 2200.00, NULL, NULL, 15.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(6, 1, 'Goat Milk Powder', 'Premium powdered goat milk', NULL, 'kg', 3500.00, NULL, NULL, 10.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(7, 2, 'Goat Meat', 'Fresh halal goat meat', NULL, 'kg', 1800.00, NULL, NULL, 100.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(8, 2, 'Sheep Meat', 'Premium sheep mutton', NULL, 'kg', 2000.00, NULL, NULL, 80.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(9, 2, 'Lamb Chops', 'Tender lamb chops', NULL, 'kg', 2500.00, NULL, NULL, 50.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(10, 2, 'Goat Liver', 'Fresh goat liver', NULL, 'kg', 1200.00, NULL, NULL, 30.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(11, 2, 'Mutton Curry Cut', 'Curry cut mutton pieces', NULL, 'kg', 2200.00, NULL, NULL, 60.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(12, 3, 'Raw Wool', 'Natural sheep wool', NULL, 'kg', 800.00, NULL, NULL, 200.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(13, 3, 'Mohair', 'Premium mohair from Angora goats', NULL, 'kg', 1500.00, NULL, NULL, 100.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(14, 3, 'Wool Yarn', 'Hand-spun wool yarn', NULL, 'kg', 2000.00, NULL, NULL, 50.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(15, 3, 'Wool Blanket', 'Handmade wool blanket', NULL, 'piece', 5000.00, NULL, NULL, 20.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(16, 4, 'Breeding Goat', 'Pure breed goat for breeding', NULL, 'piece', 25000.00, NULL, NULL, 10.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(17, 4, 'Breeding Sheep', 'Pure breed sheep for breeding', NULL, 'piece', 30000.00, NULL, NULL, 8.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(18, 4, 'Young Goat', 'Healthy young goat', NULL, 'piece', 15000.00, NULL, NULL, 15.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(19, 4, 'Young Sheep', 'Healthy young sheep', NULL, 'piece', 18000.00, NULL, NULL, 12.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(20, 4, 'Pregnant Goat', 'Pregnant goat ready for delivery', NULL, 'piece', 35000.00, NULL, NULL, 5.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(21, 5, 'Goat Skin', 'Premium goat leather', NULL, 'piece', 2500.00, NULL, NULL, 50.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(22, 5, 'Sheep Hide', 'Quality sheep hide', NULL, 'piece', 3000.00, NULL, NULL, 40.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(23, 5, 'Leather Belt', 'Handmade leather belt', NULL, 'piece', 1500.00, NULL, NULL, 30.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(24, 6, 'Goat Sausage', 'Traditional goat meat sausages', NULL, 'kg', 2200.00, NULL, NULL, 40.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(25, 6, 'Cured Mutton', 'Aged cured mutton', NULL, 'kg', 3500.00, NULL, NULL, 25.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(26, 6, 'Goat Jerky', 'Dried goat meat snack', NULL, 'kg', 2800.00, NULL, NULL, 30.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(27, 6, 'Pickled Lamb', 'Traditional pickled lamb', NULL, 'kg', 1800.00, NULL, NULL, 20.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(28, 7, 'Organic Manure', 'Natural fertilizer from farm waste', NULL, 'kg', 200.00, NULL, NULL, 1000.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(29, 7, 'Compost', 'Premium organic compost', NULL, 'kg', 300.00, NULL, NULL, 800.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(30, 7, 'Liquid Fertilizer', 'Organic liquid fertilizer', NULL, 'liter', 500.00, NULL, NULL, 200.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(31, 8, 'Mineral Feed', 'Nutrient supplement for goats', NULL, 'kg', 1200.00, NULL, NULL, 150.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(32, 8, 'Hay Bale', 'Premium dried hay', NULL, 'bundle', 500.00, NULL, NULL, 100.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(33, 8, 'Protein Supplement', 'High protein feed supplement', NULL, 'kg', 1500.00, NULL, NULL, 80.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(34, 8, 'Goat Feed', 'Complete balanced goat feed', NULL, 'kg', 800.00, NULL, NULL, 200.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL),
(35, 8, 'Sheep Feed', 'Complete balanced sheep feed', NULL, 'kg', 850.00, NULL, NULL, 180.00, 0.00, NULL, 1, 0, NULL, '2026-08-25 19:40:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `category_name`, `description`, `icon`, `is_active`, `created_at`) VALUES
(1, 'Milk & Dairy', 'Fresh milk, cheese, yogurt, butter', 'fa-glass-milk', 1, '2026-08-25 19:40:26'),
(2, 'Meat', 'Goat meat, sheep meat, mutton', 'fa-drumstick', 1, '2026-08-25 19:40:26'),
(3, 'Wool & Fiber', 'Wool, mohair, yarn', 'fa-tshirt', 1, '2026-08-25 19:40:26'),
(4, 'Livestock', 'Live goats, live sheep, breeding stock', 'fa-horse', 1, '2026-08-25 19:40:26'),
(5, 'Skin & Hides', 'Leather, hides, skins', 'fa-shoe-prints', 1, '2026-08-25 19:40:26'),
(6, 'Processed Products', 'Sausages, cured meat, pickled items', 'fa-box', 1, '2026-08-25 19:40:26'),
(7, 'Organic Fertilizer', 'Manure, compost', 'fa-seedling', 1, '2026-08-25 19:40:26'),
(8, 'Feed & Supplements', 'Animal feed, mineral supplements', 'fa-bowl-food', 1, '2026-08-25 19:40:26');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `supply_type` enum('feed','medicine','equipment','animals','other') DEFAULT 'other',
  `payment_terms` varchar(50) DEFAULT NULL,
  `rating` int(1) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_name`, `contact_person`, `phone`, `email`, `address`, `supply_type`, `payment_terms`, `rating`, `notes`, `is_active`, `created_at`) VALUES
(1, 'Hay Supply Co', 'Mr. Ali', '0300-1234567', 'ali@haysupply.com', NULL, 'feed', NULL, 5, 'Premium hay supplier', 1, '2026-08-25 19:40:26'),
(2, 'Feed Mart', 'Mr. Hassan', '0301-7654321', 'hassan@feedmart.com', NULL, 'feed', NULL, 4, 'Complete feed supplier', 1, '2026-08-25 19:40:26'),
(3, 'Vet Care Center', 'Dr. Khan', '0302-9876543', 'drkhan@vetcare.com', NULL, 'medicine', NULL, 5, 'Veterinary medicines and supplies', 1, '2026-08-25 19:40:26'),
(4, 'Farm Equipment', 'Mr. Ahmed', '0303-4567890', 'ahmed@farmequip.com', NULL, 'equipment', NULL, 4, 'Farm equipment and machinery', 1, '2026-08-25 19:40:26');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `task_title` varchar(200) NOT NULL,
  `task_description` text DEFAULT NULL,
  `task_type` enum('feeding','milking','cleaning','medical','maintenance','other') DEFAULT 'other',
  `assigned_to` int(11) DEFAULT NULL,
  `assigned_by` int(11) DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `due_date` date DEFAULT NULL,
  `status` enum('pending','in_progress','completed','overdue') DEFAULT 'pending',
  `completed_date` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `task_title`, `task_description`, `task_type`, `assigned_to`, `assigned_by`, `priority`, `due_date`, `status`, `completed_date`, `notes`, `created_at`) VALUES
(1, 'Morning Feeding', 'Feed all goats and sheep with morning meal', 'feeding', 1, 1, 'high', '2026-08-26', 'pending', NULL, NULL, '2026-08-25 19:40:26'),
(2, 'Milk Collection', 'Collect milk from lactating animals', 'milking', 1, 1, 'high', '2026-08-26', 'pending', NULL, NULL, '2026-08-25 19:40:26'),
(3, 'Cleaning Sheds', 'Clean and disinfect animal sheds', 'cleaning', 1, 1, 'medium', '2026-08-26', 'pending', NULL, NULL, '2026-08-25 19:40:26'),
(4, 'Health Checkup', 'Weekly health checkup for all animals', 'medical', 1, 1, 'high', '2026-08-27', 'pending', NULL, NULL, '2026-08-25 19:40:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `role` enum('admin','manager','staff','accountant') DEFAULT 'staff',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `phone`, `address`, `is_active`, `last_login`, `created_at`) VALUES
(1, 'admin', 'admin@gulgoatry.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Farm Admin', 'admin', NULL, NULL, 1, '2026-08-26 18:13:32', '2026-08-25 19:40:26');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_animal_health`
-- (See below for the actual view)
--
CREATE TABLE `view_animal_health` (
`id` int(11)
,`tag_number` varchar(50)
,`name` varchar(100)
,`type` enum('goat','sheep')
,`breed` varchar(100)
,`gender` enum('male','female')
,`status` enum('active','pregnant','lactating','sold','deceased')
,`health_status` enum('healthy','sick','treatment','quarantine')
,`health_visits` bigint(21)
,`last_visit` date
,`health_condition` varchar(15)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_order_summary`
-- (See below for the actual view)
--
CREATE TABLE `view_order_summary` (
`id` int(11)
,`order_number` varchar(50)
,`customer_name` varchar(100)
,`order_date` datetime
,`total_amount` decimal(10,2)
,`payment_status` enum('paid','partial','pending')
,`order_status` enum('pending','processing','ready','delivered','cancelled')
,`staff_name` varchar(100)
,`item_count` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_product_stock`
-- (See below for the actual view)
--
CREATE TABLE `view_product_stock` (
`id` int(11)
,`product_name` varchar(200)
,`sku` varchar(50)
,`category_name` varchar(100)
,`unit` enum('liter','kg','piece','gram','dozen','bundle')
,`stock_quantity` decimal(10,2)
,`min_stock_level` decimal(10,2)
,`price_per_unit` decimal(10,2)
,`stock_value` decimal(20,4)
,`stock_status` varchar(12)
);

-- --------------------------------------------------------

--
-- Structure for view `view_animal_health`
--
DROP TABLE IF EXISTS `view_animal_health`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_animal_health`  AS SELECT `a`.`id` AS `id`, `a`.`tag_number` AS `tag_number`, `a`.`name` AS `name`, `a`.`type` AS `type`, `a`.`breed` AS `breed`, `a`.`gender` AS `gender`, `a`.`status` AS `status`, `a`.`health_status` AS `health_status`, count(`hr`.`id`) AS `health_visits`, max(`hr`.`record_date`) AS `last_visit`, CASE WHEN `a`.`health_status` = 'healthy' THEN 'Good' WHEN `a`.`health_status` = 'sick' THEN 'Critical' WHEN `a`.`health_status` = 'treatment' THEN 'Under Treatment' ELSE 'Needs Attention' END AS `health_condition` FROM (`animals` `a` left join `health_records` `hr` on(`a`.`id` = `hr`.`animal_id`)) GROUP BY `a`.`id` ;

-- --------------------------------------------------------

--
-- Structure for view `view_order_summary`
--
DROP TABLE IF EXISTS `view_order_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_order_summary`  AS SELECT `o`.`id` AS `id`, `o`.`order_number` AS `order_number`, `o`.`customer_name` AS `customer_name`, `o`.`order_date` AS `order_date`, `o`.`total_amount` AS `total_amount`, `o`.`payment_status` AS `payment_status`, `o`.`order_status` AS `order_status`, `u`.`full_name` AS `staff_name`, count(`oi`.`id`) AS `item_count` FROM ((`orders` `o` left join `users` `u` on(`o`.`created_by` = `u`.`id`)) left join `order_items` `oi` on(`o`.`id` = `oi`.`order_id`)) GROUP BY `o`.`id` ;

-- --------------------------------------------------------

--
-- Structure for view `view_product_stock`
--
DROP TABLE IF EXISTS `view_product_stock`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_product_stock`  AS SELECT `p`.`id` AS `id`, `p`.`product_name` AS `product_name`, `p`.`sku` AS `sku`, `c`.`category_name` AS `category_name`, `p`.`unit` AS `unit`, `p`.`stock_quantity` AS `stock_quantity`, `p`.`min_stock_level` AS `min_stock_level`, `p`.`price_per_unit` AS `price_per_unit`, `p`.`stock_quantity`* `p`.`price_per_unit` AS `stock_value`, CASE WHEN `p`.`stock_quantity` <= `p`.`min_stock_level` THEN 'Low Stock' WHEN `p`.`stock_quantity` = 0 THEN 'Out of Stock' ELSE 'In Stock' END AS `stock_status` FROM (`products` `p` join `product_categories` `c` on(`p`.`category_id` = `c`.`id`)) WHERE `p`.`is_active` = 1 ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `animals`
--
ALTER TABLE `animals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tag_number` (`tag_number`),
  ADD KEY `mother_id` (`mother_id`),
  ADD KEY `father_id` (`father_id`),
  ADD KEY `idx_animals_type` (`type`),
  ADD KEY `idx_animals_status` (`status`),
  ADD KEY `idx_animals_health` (`health_status`);

--
-- Indexes for table `breeding_records`
--
ALTER TABLE `breeding_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `female_id` (`female_id`),
  ADD KEY `male_id` (`male_id`),
  ADD KEY `recorded_by` (`recorded_by`),
  ADD KEY `idx_breeding_female` (`female_id`),
  ADD KEY `idx_breeding_male` (`male_id`),
  ADD KEY `idx_breeding_date` (`mating_date`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recorded_by` (`recorded_by`),
  ADD KEY `idx_expenses_date` (`expense_date`),
  ADD KEY `idx_expenses_category` (`expense_category`);

--
-- Indexes for table `farm_settings`
--
ALTER TABLE `farm_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `feeding_schedule`
--
ALTER TABLE `feeding_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `health_records`
--
ALTER TABLE `health_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `animal_id` (`animal_id`),
  ADD KEY `recorded_by` (`recorded_by`),
  ADD KEY `idx_health_animal` (`animal_id`),
  ADD KEY `idx_health_date` (`record_date`);

--
-- Indexes for table `inventory_movements`
--
ALTER TABLE `inventory_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_orders_date` (`order_date`),
  ADD KEY `idx_orders_status` (`order_status`),
  ADD KEY `idx_orders_payment` (`payment_status`),
  ADD KEY `idx_orders_customer` (`customer_name`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `idx_order_items_order` (`order_id`),
  ADD KEY `idx_order_items_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `idx_products_category` (`category_id`),
  ADD KEY `idx_products_sku` (`sku`),
  ADD KEY `idx_products_stock` (`stock_quantity`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assigned_to` (`assigned_to`),
  ADD KEY `assigned_by` (`assigned_by`),
  ADD KEY `idx_tasks_assigned` (`assigned_to`),
  ADD KEY `idx_tasks_status` (`status`),
  ADD KEY `idx_tasks_due` (`due_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `animals`
--
ALTER TABLE `animals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `breeding_records`
--
ALTER TABLE `breeding_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `farm_settings`
--
ALTER TABLE `farm_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `feeding_schedule`
--
ALTER TABLE `feeding_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `health_records`
--
ALTER TABLE `health_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `inventory_movements`
--
ALTER TABLE `inventory_movements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `breeding_records`
--
ALTER TABLE `breeding_records`
  ADD CONSTRAINT `breeding_records_ibfk_1` FOREIGN KEY (`female_id`) REFERENCES `animals` (`id`),
  ADD CONSTRAINT `breeding_records_ibfk_2` FOREIGN KEY (`male_id`) REFERENCES `animals` (`id`),
  ADD CONSTRAINT `breeding_records_ibfk_3` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_ibfk_1` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `health_records`
--
ALTER TABLE `health_records`
  ADD CONSTRAINT `health_records_ibfk_1` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`id`),
  ADD CONSTRAINT `health_records_ibfk_2` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `inventory_movements`
--
ALTER TABLE `inventory_movements`
  ADD CONSTRAINT `inventory_movements_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `inventory_movements_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`);

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
