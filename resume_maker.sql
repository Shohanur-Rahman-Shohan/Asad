-- phpMyAdmin SQL Dump
-- Database: `resume_maker`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `resume_maker`
--
CREATE DATABASE IF NOT EXISTS `resume_maker` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `resume_maker`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `templates`
--

CREATE TABLE `templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `category` varchar(50) DEFAULT 'Resume',
  `price` decimal(10,2) DEFAULT 0.00,
  `sales` int(11) DEFAULT 0,
  `featured` tinyint(1) DEFAULT 0,
  `status` enum('pending','approved','rejected') DEFAULT 'approved',
  `preview_icon` varchar(20) DEFAULT '📄',
  `author_id` int(11) DEFAULT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `author_id` (`author_id`),
  CONSTRAINT `fk_template_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `resumes`
--

CREATE TABLE `resumes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `template_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT 'My Resume',
  `resume_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`resume_data`)),
  `created_at` timestamp DEFAULT current_timestamp(),
  `updated_at` timestamp DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `template_id` (`template_id`),
  CONSTRAINT `fk_resume_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_resume_template` FOREIGN KEY (`template_id`) REFERENCES `templates` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `template_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('completed','pending','failed') DEFAULT 'completed',
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `template_id` (`template_id`),
  CONSTRAINT `fk_transaction_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_transaction_template` FOREIGN KEY (`template_id`) REFERENCES `templates` (`id`) ON DELETE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Dumping data for table `users`
--

-- Password for all dummy users is: password
INSERT INTO `users` (`id`, `fullname`, `email`, `password_hash`, `role`) VALUES
(1, 'Admin User', 'admin@resumemaker.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, 'Sarah Johnson', 'demo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
(3, 'John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- --------------------------------------------------------

--
-- Dumping data for table `templates`
--

INSERT INTO `templates` (`id`, `name`, `description`, `category`, `price`, `sales`, `featured`, `status`, `preview_icon`, `author_id`) VALUES
(1, 'Modern Pro', 'Clean, professional design perfect for corporate jobs. ATS-friendly layout.', 'Resume', 0.00, 15420, 1, 'approved', '📘', 1),
(2, 'Creative Designer', 'Stand out with this creative layout. Perfect for designers & artists.', 'Resume', 4.99, 8920, 0, 'approved', '🎨', 1),
(3, 'Executive Suite', 'Premium template for senior professionals and executives.', 'CV', 9.99, 3450, 1, 'approved', '💼', 1),
(4, 'Minimalist', 'Simple, elegant, and focused on content. Less is more.', 'Resume', 0.00, 18700, 0, 'approved', '✨', 1),
(5, 'Academic CV', 'Perfect for academia, research positions, and publications.', 'CV', 7.99, 2100, 0, 'approved', '🎓', 2),
(6, 'Tech Developer', 'Modern design with tech skills visualization. Perfect for developers.', 'Resume', 5.99, 6300, 1, 'approved', '💻', 2),
(7, 'Classic Professional', 'Timeless design that never goes out of style.', 'Resume', 0.00, 12300, 0, 'pending', '📄', 3),
(8, 'Healthcare Pro', 'Specifically designed for medical and healthcare professionals.', 'CV', 8.99, 1800, 0, 'rejected', '🏥', 3);

-- --------------------------------------------------------

--
-- Dumping data for table `resumes`
--

INSERT INTO `resumes` (`id`, `user_id`, `template_id`, `title`, `resume_data`) VALUES
(1, 2, 1, 'Software Engineer Resume', '{\"personal\":{\"fullName\":\"Sarah Johnson\",\"email\":\"demo@example.com\",\"phone\":\"+1 234 567 8900\"},\"skills\":[\"JavaScript\",\"React\",\"Node.js\"],\"education\":[{\"degree\":\"BSc Computer Science\",\"institution\":\"University of Technology\"}],\"experience\":[{\"jobTitle\":\"Software Engineer\",\"companyName\":\"Tech Corp\"}],\"template\":{\"name\":\"Modern Pro\",\"price\":0,\"type\":\"resume\",\"id\":1}}'),
(2, 3, 3, 'Product Manager CV', '{\"personal\":{\"fullName\":\"John Doe\",\"email\":\"john@example.com\",\"phone\":\"+1 987 654 3210\"},\"skills\":[\"Product Management\",\"Agile\",\"Scrum\"],\"education\":[{\"degree\":\"MBA\",\"institution\":\"Business School\"}],\"experience\":[{\"jobTitle\":\"Product Manager\",\"companyName\":\"Startup Inc\"}],\"template\":{\"name\":\"Executive Suite\",\"price\":9.99,\"type\":\"cv\",\"id\":3}}');

-- --------------------------------------------------------

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `template_id`, `amount`, `status`) VALUES
(1, 2, 2, 4.99, 'completed'),
(2, 3, 3, 9.99, 'completed'),
(3, 2, 6, 5.99, 'completed'),
(4, 3, 5, 7.99, 'pending');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
