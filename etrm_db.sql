-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 07:09 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `etrm_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `resource_id` int(11) NOT NULL,
  `resource_name` varchar(150) NOT NULL,
  `resource_description` text DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `availability_status` enum('available','unavailable') NOT NULL DEFAULT 'available',
  `added_by` int(11) NOT NULL
) ;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`resource_id`, `resource_name`, `resource_description`, `quantity`, `availability_status`, `added_by`) VALUES
(1, 'Laptop', 'Dell laptop for employee work', 10, 'available', 7),
(2, 'Printer', 'Office printer for document printing', 5, 'available', 7),
(3, 'Projector', 'Projector for meetings and presentations', 2, 'unavailable', 7),
(4, 'fasfsa', 'fsaf', 2, 'available', 10);

-- --------------------------------------------------------

--
-- Table structure for table `resource_requests`
--

CREATE TABLE `resource_requests` (
  `request_id` int(11) NOT NULL,
  `resource_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `quantity_requested` int(11) NOT NULL,
  `request_status` enum('pending','approved','rejected','cancelled','returned') NOT NULL DEFAULT 'pending',
  `request_date` timestamp NULL DEFAULT current_timestamp(),
  `approved_by` int(11) DEFAULT NULL
) ;

--
-- Dumping data for table `resource_requests`
--

INSERT INTO `resource_requests` (`request_id`, `resource_id`, `employee_id`, `quantity_requested`, `request_status`, `request_date`, `approved_by`) VALUES
(1, 1, 10, 2, 'pending', '2026-11-27 15:34:42', NULL),
(2, 3, 10, 1, 'approved', '2026-11-27 15:34:42', NULL),
(3, 3, 10, 2, 'pending', '2026-11-27 15:38:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `task_id` int(11) NOT NULL,
  `task_title` varchar(150) NOT NULL,
  `task_description` text NOT NULL,
  `required_skills` varchar(255) DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `task_status` enum('available','assigned','in_progress','completed','cancelled') NOT NULL DEFAULT 'available',
  `posted_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`task_id`, `task_title`, `task_description`, `required_skills`, `deadline`, `task_status`, `posted_by`, `created_at`) VALUES
(1, 'Database Management', 'Organize and maintain the company database.', 'SQL, MySQL, Database Management', '2026-12-15', '', 7, '2026-11-27 15:34:42'),
(2, 'Website Development', 'Develop and improve the company website.', 'HTML, CSS, JavaScript, PHP', '2026-12-20', 'in_progress', 7, '2026-11-27 15:34:42'),
(3, 'Network Maintenance', 'Inspect and maintain office network connections.', 'Networking, Troubleshooting', '2026-12-25', 'completed', 7, '2026-11-27 15:34:42'),
(4, 'hipak', '20x', 'suyop', '2026-11-27', 'in_progress', 10, '2026-11-27 15:35:31'),
(5, 'fsahfhsaghfas', 'fsagfsag', 'fadsgda', '2026-11-28', 'completed', 8, '2026-11-27 16:32:35');

-- --------------------------------------------------------

--
-- Table structure for table `task_applications`
--

CREATE TABLE `task_applications` (
  `application_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `application_status` enum('pending','approved','rejected','withdrawn') NOT NULL DEFAULT 'pending',
  `application_date` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task_applications`
--

INSERT INTO `task_applications` (`application_id`, `task_id`, `employee_id`, `application_status`, `application_date`) VALUES
(1, 1, 10, 'pending', '2026-11-27 15:34:42'),
(2, 3, 10, 'approved', '2026-11-27 15:34:42');

-- --------------------------------------------------------

--
-- Table structure for table `task_updates`
--

CREATE TABLE `task_updates` (
  `update_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `progress_description` text NOT NULL,
  `update_date` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task_updates`
--

INSERT INTO `task_updates` (`update_id`, `task_id`, `employee_id`, `progress_description`, `update_date`) VALUES
(6, 1, 10, 'Initial task review completed. Preparing the requirements.', '2026-11-27 15:34:42'),
(7, 3, 10, 'Development progress updated. Testing is ongoing.', '2026-11-27 15:34:42'),
(8, 1, 10, 'uselesss', '2026-11-27 15:37:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','manager','employee') NOT NULL DEFAULT 'employee',
  `contact_number` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `role`, `contact_number`, `created_at`) VALUES
(7, 'System Administrator', 'admin@gmail.com', '$2y$12$YXOg4mSgU0zI/mLMI6YsW.zGp3EJ5GsA57DDyHLswCzmxSXRhTkzS', 'admin', '09123456789', '2026-11-13 08:32:54'),
(8, 'Task Manager', 'manager@gmail.com', '$2y$12$tP36.nxMn1Vnq5sXuP0QFu/4CFtSKJlYXyKnia7zZNcamP1Nf8fbu', 'manager', '09123456780', '2026-11-13 08:32:54'),
(9, 'Employee User', 'employee@gmail.com', '$2y$12$gbspx7rRhArhVbx9keu2uuyYzGuZ.LdjYp4KFswS4EYdXC/7DnhUm', 'employee', '09123456781', '2026-11-13 08:32:54'),
(10, 'Jack Sanchez', 'Jacksanchez@gmail.com', '$2y$12$9usrTA03dvc6XOzDg9v/e.MYoxBx6K9uychV4kVwSA0sQ.lRZUhei', 'employee', '09811547995', '2026-11-27 15:12:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`resource_id`),
  ADD KEY `added_by` (`added_by`);

--
-- Indexes for table `resource_requests`
--
ALTER TABLE `resource_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `resource_id` (`resource_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`task_id`),
  ADD KEY `posted_by` (`posted_by`);

--
-- Indexes for table `task_applications`
--
ALTER TABLE `task_applications`
  ADD PRIMARY KEY (`application_id`),
  ADD UNIQUE KEY `task_id` (`task_id`,`employee_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `task_updates`
--
ALTER TABLE `task_updates`
  ADD PRIMARY KEY (`update_id`),
  ADD KEY `task_id` (`task_id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resource_requests`
--
ALTER TABLE `resource_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `task_applications`
--
ALTER TABLE `task_applications`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `task_updates`
--
ALTER TABLE `task_updates`
  MODIFY `update_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `resources`
--
ALTER TABLE `resources`
  ADD CONSTRAINT `resources_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `resource_requests`
--
ALTER TABLE `resource_requests`
  ADD CONSTRAINT `resource_requests_ibfk_1` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`resource_id`),
  ADD CONSTRAINT `resource_requests_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `resource_requests_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`posted_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `task_applications`
--
ALTER TABLE `task_applications`
  ADD CONSTRAINT `task_applications_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`task_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_applications_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `task_updates`
--
ALTER TABLE `task_updates`
  ADD CONSTRAINT `task_updates_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`task_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_updates_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
