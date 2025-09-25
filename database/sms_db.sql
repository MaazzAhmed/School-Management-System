-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2023 at 01:03 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `school_id`, `role_id`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'khalidbagha', 'hr_webnikes@gmail.com', '$2y$10$PVn1Ew0IE2gXmVIOsFbpBu0bMwTPgOrtlYkMBMhC1Ka/3.vHru9sm', 1, 2, '2023-09-18 01:07:59', '2023-09-18 01:07:59', 4),
(2, 'asdf', 'abcd@a.coms', '$2y$10$RSRFvpbJhQsK7RfB1/KHaO13w5BHuHa1yFU6NN0sEfRVWctdDFmIu', 1, 2, '2023-09-23 04:55:33', '2023-09-23 04:55:33', 11),
(3, 'asdffg', 'saad@saad.comsss', '$2y$10$O0WoSztCwtuUvkV09QDS9emGS96kqtbhhn8HmVIBQrBoCbnq93qhe', 1, 2, '2023-09-23 04:56:54', '2023-09-23 04:56:54', 12);

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `faculty_id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `file_upload` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`id`, `name`, `subject_id`, `faculty_id`, `school_id`, `class_id`, `start_date`, `end_date`, `file_upload`) VALUES
(2, 'sadasdas', 6, 4, 1, 5, '2023-09-01', '2023-09-30', '1694839066.pdf'),
(3, 'Khalid', 5, 5, 1, 3, '2023-09-15', '2023-09-23', '1694760761.webp'),
(4, 'technology', 7, 6, 1, 5, '2023-09-01', '2023-09-02', '1694838234.pdf'),
(5, 'technology', 6, 7, 1, 9, '2023-09-20', '2023-09-30', '1695190884.pdf'),
(6, 'technology 2344', 12, 8, 1, 9, '2023-09-01', '2023-09-23', '1695193555.pdf'),
(7, 'c', 12, 8, 1, 9, '2023-09-23', '2023-09-29', '1695376066.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `assignment_submissions`
--

CREATE TABLE `assignment_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `assign_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `submit_date` date NOT NULL,
  `file` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `marks` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assignment_submissions`
--

INSERT INTO `assignment_submissions` (`id`, `assign_id`, `student_id`, `submit_date`, `file`, `created_at`, `updated_at`, `marks`) VALUES
(1, 3, 9, '2023-09-22', '1695362122.pdf', '2023-09-22 00:55:22', '2023-09-22 00:55:22', 0),
(2, 6, 9, '2023-09-22', '1695364633.pdf', '2023-09-22 01:37:13', '2023-09-22 10:38:07', 10);

-- --------------------------------------------------------

--
-- Table structure for table `attendences`
--

CREATE TABLE `attendences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `date` date DEFAULT NULL,
  `attendance_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`attendance_data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendences`
--

INSERT INTO `attendences` (`id`, `class_id`, `date`, `attendance_data`, `created_at`, `updated_at`) VALUES
(6, 9, '2023-09-18', '{\"9\":{\"present\":true,\"absent\":false},\"10\":{\"present\":false,\"absent\":true}}', '2023-09-18 07:29:39', '2023-09-18 07:29:39'),
(7, 9, '2023-09-19', '{\"9\":{\"present\":true,\"absent\":false},\"10\":{\"present\":true,\"absent\":false}}', '2023-09-19 00:27:35', '2023-09-19 01:13:22'),
(9, 9, '2023-09-20', '{\"EM-37100 -- student1\":{\"present\":true,\"absent\":false},\"EM-10116 -- student2\":{\"present\":true,\"absent\":false}}', '2023-09-20 03:28:01', '2023-09-20 03:28:21'),
(10, 9, '2023-09-22', '{\"EM-37100 -- student1\":{\"present\":true,\"absent\":false},\"EM-10116 -- student2\":{\"present\":true,\"absent\":false}}', '2023-09-22 04:38:34', '2023-09-22 04:39:02');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `book_name` varchar(255) NOT NULL,
  `individual_cost` decimal(8,2) NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `author` varchar(255) NOT NULL,
  `publisher` varchar(255) NOT NULL,
  `rach_no` bigint(20) UNSIGNED NOT NULL,
  `edition` bigint(20) UNSIGNED NOT NULL,
  `copies` bigint(20) UNSIGNED NOT NULL,
  `total` bigint(20) UNSIGNED NOT NULL,
  `created_on` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `book_name`, `individual_cost`, `subject_id`, `author`, `publisher`, `rach_no`, `edition`, `copies`, `total`, `created_on`, `created_at`, `updated_at`) VALUES
(1, 'ISL', '34.00', 4, 'Imran', 'Imran', 23, 45, 344, 11696, '2023-09-14', '2023-09-14 02:18:38', '2023-09-14 02:18:38');

-- --------------------------------------------------------

--
-- Table structure for table `borrows`
--

CREATE TABLE `borrows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `issue_date` date NOT NULL,
  `return_date` date NOT NULL,
  `fine` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `borrows`
--

INSERT INTO `borrows` (`id`, `student_id`, `class_id`, `book_id`, `issue_date`, `return_date`, `fine`, `created_at`, `updated_at`) VALUES
(3, 9, 8, 1, '2023-09-09', '2023-09-16', '0.00', '2023-09-23 00:48:13', '2023-09-23 00:48:13');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `class_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `session_id` bigint(20) UNSIGNED NOT NULL,
  `faculty_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `school_id`, `class_name`, `description`, `created_on`, `created_at`, `updated_at`, `session_id`, `faculty_id`) VALUES
(1, 1, 'Class 1-A', '1-A', '2023-09-05 19:00:00', '2023-09-06 03:36:41', '2023-09-06 03:36:41', 0, 0),
(3, 1, 'Class 3-A', 'Class 3-A', '2023-09-05 19:00:00', '2023-09-06 05:03:51', '2023-09-06 05:03:51', 0, 0),
(4, 1, 'Class 4', 'Class 4', '2023-09-07 19:00:00', '2023-09-08 00:29:46', '2023-09-08 00:29:46', 0, 0),
(5, 1, 'Class 5', 'Class 5', '2023-09-07 19:00:00', '2023-09-08 00:29:59', '2023-09-08 00:29:59', 0, 0),
(7, 1, 'Class 10', 'Class 10', '2023-09-14 19:00:00', '2023-09-15 02:04:46', '2023-09-15 02:04:46', 0, 0),
(8, 1, 'Class 10', 'Class 10', '2023-09-17 19:00:00', '2023-09-18 02:45:25', '2023-09-18 02:45:25', 2, 0),
(9, 1, 'new class 10', 'new class 10', '2023-09-17 19:00:00', '2023-09-18 05:08:54', '2023-09-18 05:08:54', 3, 8);

-- --------------------------------------------------------

--
-- Table structure for table `create__session_tables`
--

CREATE TABLE `create__session_tables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `create__session_tables`
--

INSERT INTO `create__session_tables` (`id`, `name`, `created_on`, `created_at`, `updated_at`) VALUES
(1, '2023-2024', '2023-09-18 06:49:21', '2023-09-18 01:49:21', '2023-09-18 01:49:21'),
(2, '2024-2025', '2023-09-18 07:35:54', '2023-09-18 02:35:54', '2023-09-18 02:35:54'),
(3, 'new 2023-2024', '2023-09-18 10:08:38', '2023-09-18 05:08:38', '2023-09-18 05:08:38');

-- --------------------------------------------------------

--
-- Table structure for table `dress_codes`
--

CREATE TABLE `dress_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `heading` varchar(255) NOT NULL,
  `subheading` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dress_codes`
--

INSERT INTO `dress_codes` (`id`, `role_id`, `school_id`, `heading`, `subheading`, `description`, `image`) VALUES
(2, 6, 1, 'khalid', 'as', 'khalid', '1694840442.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `employee_name` varchar(255) NOT NULL,
  `mail_id` varchar(255) NOT NULL,
  `qualification` varchar(255) NOT NULL,
  `contact_no` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `joining_date` date NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `experience` int(11) NOT NULL,
  `image_upload` varchar(255) NOT NULL,
  `resume_upload` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `role_id`, `school_id`, `employee_name`, `mail_id`, `qualification`, `contact_no`, `type`, `joining_date`, `dob`, `gender`, `address`, `experience`, `image_upload`, `resume_upload`, `created_at`, `updated_at`, `user_id`) VALUES
(3, 5, 1, 'asd', 'asdssfa@gmail.com', 'asd', '234234243', 'asd', '2023-09-20', '2023-09-01', 'male', 'asd', 2, '1695217726.png', '1695217727.xlsx', '2023-09-20 08:48:47', '2023-09-20 08:48:47', 0),
(4, 5, 1, 'hr_webnikes@gmail.com', 'hr_webnikes@gmail.co', 'hr_webnikes@gmail.com', '3453345345', 'hr_webnikes@gmail.com', '2023-09-23', '2023-09-23', 'male', 'hr_webnikes@gmail.com', 5, '1695444775.png', '1695444775.pdf', '2023-09-22 23:52:56', '2023-09-22 23:52:56', 10);

-- --------------------------------------------------------

--
-- Table structure for table `employee_attendences`
--

CREATE TABLE `employee_attendences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `attendance_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`attendance_data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_attendences`
--

INSERT INTO `employee_attendences` (`id`, `school_id`, `attendance_data`, `created_at`, `updated_at`) VALUES
(1, 1, '{\"undefined\":{\"present\":true,\"absent\":true}}', '2023-09-22 19:00:00', '2023-09-23 01:37:20');

-- --------------------------------------------------------

--
-- Table structure for table `exam_schedules`
--

CREATE TABLE `exam_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `from_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `exam_type` varchar(255) NOT NULL,
  `venue` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_schedules`
--

INSERT INTO `exam_schedules` (`id`, `school_id`, `subject_id`, `class_id`, `from_date`, `start_time`, `end_time`, `exam_type`, `venue`) VALUES
(4, 1, 5, 9, '2023-09-02', '18:03:00', '19:03:00', 'midterm', 'R1'),
(5, 1, 10, 9, '2023-09-03', '18:03:00', '19:03:00', 'midterm', 'R1');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `paid to` varchar(255) NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `receipt` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `created_at`, `updated_at`, `title`, `date`, `paid to`, `amount`, `Description`, `type`, `receipt`) VALUES
(2, '2023-09-15 06:19:42', '2023-09-15 06:32:43', 'ABCD', '2023-09-01', 'ABCD', '4000.00', 'sdaasdasdadasd', 'Staff', '1694777563.webp');

-- --------------------------------------------------------

--
-- Table structure for table `faculties`
--

CREATE TABLE `faculties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `faculty_name` varchar(255) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `mail_id` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `total_experience` int(11) NOT NULL,
  `contact_no` varchar(255) NOT NULL,
  `joining_date` date NOT NULL,
  `faculty_code` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `address` text NOT NULL,
  `interest_area` text NOT NULL,
  `resume_upload` varchar(255) NOT NULL,
  `faculty_image_upload` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculties`
--

INSERT INTO `faculties` (`id`, `role_id`, `school_id`, `faculty_name`, `created_on`, `mail_id`, `gender`, `total_experience`, `contact_no`, `joining_date`, `faculty_code`, `dob`, `address`, `interest_area`, `resume_upload`, `faculty_image_upload`, `created_at`, `updated_at`, `user_id`) VALUES
(3, 4, 1, 'Miss Farhats', '2023-09-08 05:26:53', 'abcd@a.com', 'female', 51, '0222312313', '2023-09-08', 'FC-92453', '2023-09-01', 'PIBPIBPIBPIBPIB', 'islamiat', '1694150813.docx', '1694150812.png', '2023-09-08 00:26:53', '2023-09-23 05:58:38', 0),
(4, 4, 1, 'Sir Imran', '2023-09-08 05:27:34', 'Imran@gmail.com', 'male', 10, '123232332', '2023-09-08', 'FC-18565', '2023-09-01', 'ABCD', 'Science', '1694150854.docx', '1694150854.png', '2023-09-08 00:27:34', '2023-09-08 00:27:34', 0),
(5, 4, 1, 'Khalid Bagha6', '2023-09-08 05:28:03', 'khalidbaga222@gmail.com', 'female', 3, '32223423', '2023-09-08', 'FC-23380', '2023-09-01', '326', 'computer', '1694150882.docx', '1694771204.webp', '2023-09-08 00:28:03', '2023-09-15 05:42:38', 0),
(6, 4, 1, 'Umair', '2023-09-08 05:28:42', 'u@ac.com', 'male', 2, '2323233', '2023-09-08', 'FC-58286', '2023-09-01', 'qweqwewq', 'english', '1694150922.png', '1694150922.png', '2023-09-08 00:28:42', '2023-09-08 00:28:42', 0),
(7, 4, 1, 'Sir Aqeel', '2023-09-08 05:29:28', 'Abc@amc.co', 'male', 13, '3232312', '2023-09-08', 'FC-76357', '2023-08-31', '324234', 'Maths', '1694150968.docx', '1694150968.jpg', '2023-09-08 00:29:28', '2023-09-08 00:29:28', 0),
(8, 4, 1, 'asdfa', '2023-09-18 06:31:33', 'asdfa@gmail.com', 'male', 5, '12345678', '2023-09-18', 'FC-06043', '2023-09-16', '12345678', '12345678', '1695018687.pdf', '1695018687.webp', '2023-09-18 01:31:33', '2023-09-18 01:31:33', 6);

-- --------------------------------------------------------

--
-- Table structure for table `faculty_attendences`
--

CREATE TABLE `faculty_attendences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculty_attendencess`
--

CREATE TABLE `faculty_attendencess` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `attendance_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`attendance_data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculty_attendencess`
--

INSERT INTO `faculty_attendencess` (`id`, `school_id`, `attendance_data`, `created_at`, `updated_at`) VALUES
(1, 1, '{\"Miss Farhat\":{\"present\":true,\"absent\":false},\"Sir Imran\":{\"present\":true,\"absent\":false},\"Khalid Bagha6\":{\"present\":true,\"absent\":false},\"Umair\":{\"present\":false,\"absent\":true},\"Sir Aqeel\":{\"present\":false,\"absent\":true},\"asdfa\":{\"present\":true,\"absent\":false}}', '2023-09-22 19:00:00', '2023-09-23 01:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `fee_type` varchar(255) NOT NULL,
  `due_fee` decimal(8,2) NOT NULL,
  `total_Fee` decimal(10,2) NOT NULL,
  `created_on` date NOT NULL,
  `free_payment_from` date NOT NULL,
  `free_payment_to` date NOT NULL,
  `reason_for_fee` varchar(255) NOT NULL,
  `payment_status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tution_Fee` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `student_id`, `class_id`, `fee_type`, `due_fee`, `total_Fee`, `created_on`, `free_payment_from`, `free_payment_to`, `reason_for_fee`, `payment_status`, `created_at`, `updated_at`, `tution_Fee`) VALUES
(1, 7, 5, 'fine', '33.00', '3334.00', '2023-09-11', '2023-09-11', '2023-09-16', 'Fee', 'Not Paid', '2023-09-11 07:05:27', '2023-09-23 06:13:33', '5000.00'),
(2, 7, 5, 'tution', '4234.00', '3434.00', '2023-09-15', '2023-09-01', '2023-09-15', 'ssssssssssss', 'Not Paidasssss', '2023-09-15 06:11:33', '2023-09-15 06:11:33', '343.00'),
(3, 9, 9, 'fine', '0.00', '500.00', '2023-09-20', '2023-09-01', '2023-09-23', 'Fine', 'Not Paid', '2023-09-20 00:34:52', '2023-09-20 00:34:52', '500.00');

-- --------------------------------------------------------

--
-- Table structure for table `holiday_calendars`
--

CREATE TABLE `holiday_calendars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `detail` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `holiday_calendars`
--

INSERT INTO `holiday_calendars` (`id`, `detail`, `date`, `created_at`, `updated_at`) VALUES
(2, 'abcd', '2023-09-21 19:00:00', '2023-09-20 07:39:38', '2023-09-20 07:39:38');

-- --------------------------------------------------------

--
-- Table structure for table `libraries`
--

CREATE TABLE `libraries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fee_id` bigint(20) UNSIGNED NOT NULL,
  `amont_paid` decimal(8,2) NOT NULL,
  `amount_remaining` varchar(255) NOT NULL,
  `created_on` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `marksheets`
--

CREATE TABLE `marksheets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `marksheet_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`marksheet_data`)),
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `exam_type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `marksheets`
--

INSERT INTO `marksheets` (`id`, `class_id`, `student_id`, `marksheet_data`, `created_on`, `created_at`, `updated_at`, `exam_type`) VALUES
(1, 9, 9, '{\"1\":3,\"3\":4}', '2023-09-18 19:00:00', NULL, NULL, 'Monthly'),
(2, 9, 9, '\"{\\\"grade\\\":\\\"F\\\",\\\"percentage\\\":\\\"50.00%\\\",\\\"subjects\\\":{\\\"science\\\":{\\\"max_marks\\\":100,\\\"marks_obtained\\\":\\\"50\\\",\\\"subject_id\\\":9},\\\"computer\\\":{\\\"max_marks\\\":100,\\\"marks_obtained\\\":\\\"50\\\",\\\"subject_id\\\":10},\\\"english\\\":{\\\"max_marks\\\":100,\\\"marks_obtained\\\":\\\"50\\\",\\\"subject_id\\\":11},\\\"maths\\\":{\\\"max_marks\\\":100,\\\"marks_obtained\\\":\\\"50\\\",\\\"subject_id\\\":12}},\\\"total_marks\\\":\\\"400\\\",\\\"totalMarksObtained\\\":\\\"200\\\"}\"', '2023-09-18 19:00:00', NULL, NULL, 'Monthly'),
(3, 9, 9, '\"{\\\"grade\\\":\\\"F\\\",\\\"percentage\\\":\\\"50.00%\\\",\\\"subjects\\\":{\\\"science\\\":{\\\"max_marks\\\":100,\\\"marks_obtained\\\":\\\"50\\\",\\\"subject_id\\\":9},\\\"computer\\\":{\\\"max_marks\\\":100,\\\"marks_obtained\\\":\\\"50\\\",\\\"subject_id\\\":10},\\\"english\\\":{\\\"max_marks\\\":100,\\\"marks_obtained\\\":\\\"50\\\",\\\"subject_id\\\":11},\\\"maths\\\":{\\\"max_marks\\\":100,\\\"marks_obtained\\\":\\\"50\\\",\\\"subject_id\\\":12}},\\\"total_marks\\\":\\\"400\\\",\\\"totalMarksObtained\\\":\\\"200\\\"}\"', '2023-09-18 19:00:00', NULL, NULL, 'Monthly'),
(4, 9, 9, '{\"grade\":\"F\",\"percentage\":\"50.00%\",\"subjects\":{\"science\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":9},\"computer\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":10},\"english\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":11},\"maths\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":12}},\"total_marks\":\"400\",\"totalMarksObtained\":\"200\"}', '2023-09-18 19:00:00', NULL, NULL, 'Final'),
(5, 9, 9, '{\"grade\":\"F\",\"percentage\":\"50.00%\",\"subjects\":{\"science\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":9},\"computer\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":10},\"english\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":11},\"maths\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":12}},\"total_marks\":\"400\",\"totalMarksObtained\":\"200\"}', '2023-09-18 19:00:00', NULL, NULL, 'Quarterly'),
(6, 9, 10, '{\"grade\":\"A\",\"percentage\":\"85.00%\",\"subjects\":{\"science\":{\"max_marks\":100,\"marks_obtained\":\"100\",\"subject_id\":9},\"computer\":{\"max_marks\":100,\"marks_obtained\":0,\"subject_id\":10},\"english\":{\"max_marks\":100,\"marks_obtained\":0,\"subject_id\":11},\"maths\":{\"max_marks\":100,\"marks_obtained\":\"90\",\"subject_id\":12}},\"total_marks\":\"400\",\"totalMarksObtained\":\"340\"}', '2023-09-18 19:00:00', NULL, NULL, 'Final'),
(7, 9, 9, '{\"grade\":\"B\",\"percentage\":\"70.00%\",\"subjects\":{\"science\":{\"max_marks\":100,\"marks_obtained\":\"70\",\"subject_id\":9},\"computer\":{\"max_marks\":100,\"marks_obtained\":\"70\",\"subject_id\":10},\"english\":{\"max_marks\":100,\"marks_obtained\":\"70\",\"subject_id\":11},\"maths\":{\"max_marks\":100,\"marks_obtained\":\"70\",\"subject_id\":12}},\"total_marks\":\"500\",\"totalMarksObtained\":\"350\"}', '2023-09-19 19:00:00', NULL, NULL, 'Final'),
(8, 9, 10, '{\"grade\":\"F\",\"percentage\":\"50.00%\",\"subjects\":{\"science\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":9},\"computer\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":10},\"english\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":11},\"maths\":{\"max_marks\":100,\"marks_obtained\":\"50\",\"subject_id\":12}},\"total_marks\":\"400\",\"totalMarksObtained\":\"200\"}', '2023-09-21 19:00:00', NULL, NULL, 'Monthly'),
(9, 9, 10, '{\"grade\":\"A+\",\"percentage\":\"90.00%\",\"subjects\":{\"science\":{\"max_marks\":100,\"marks_obtained\":\"90\",\"subject_id\":9},\"computer\":{\"max_marks\":100,\"marks_obtained\":\"90\",\"subject_id\":10},\"english\":{\"max_marks\":100,\"marks_obtained\":\"90\",\"subject_id\":11},\"maths\":{\"max_marks\":100,\"marks_obtained\":\"90\",\"subject_id\":12}},\"total_marks\":\"400\",\"totalMarksObtained\":\"360\"}', '2023-09-21 19:00:00', NULL, NULL, 'Quarterly'),
(10, 9, 10, '{\"grade\":\"A+\",\"percentage\":\"90.00%\",\"subjects\":{\"science\":{\"max_marks\":100,\"marks_obtained\":\"90\",\"subject_id\":9},\"computer\":{\"max_marks\":100,\"marks_obtained\":\"90\",\"subject_id\":10},\"english\":{\"max_marks\":100,\"marks_obtained\":\"90\",\"subject_id\":11},\"maths\":{\"max_marks\":100,\"marks_obtained\":\"90\",\"subject_id\":12}},\"total_marks\":\"400\",\"totalMarksObtained\":\"360\"}', '2023-09-21 19:00:00', NULL, NULL, 'Monthly');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_09_05_100716_create_roles_table', 1),
(6, '2023_09_05_101201_create_schools_table', 2),
(7, '2023_09_05_101454_create_super_admins_table', 2),
(8, '2023_09_05_101538_create_admins_table', 2),
(9, '2023_09_05_103526_create_students_table', 3),
(10, '2023_09_05_104519_create_faculties_table', 3),
(11, '2023_09_05_105004_create_employees_table', 3),
(12, '2023_09_06_075617_create_classes_table', 4),
(13, '2023_09_06_080623_alter_students_table', 5),
(14, '2023_09_06_080949_alter_students_table', 5),
(15, '2023_09_06_081044_update_students_table', 5),
(16, '2023_09_06_081052_update_students_table', 5),
(17, '2023_09_06_081348_create_students_table', 6),
(18, '2023_09_07_051705_create_subjects_table', 7),
(19, '2023_09_07_062757_create_timetable_entries_table', 8),
(20, '2023_09_07_074700_create_time_tables_table', 9),
(21, '2023_09_07_081808_alter_timetable', 10),
(22, '2023_09_07_101706_create_assignments_table', 11),
(23, '2023_09_07_113211_create_expenses_table', 12),
(24, '2023_09_08_054635_create_attendences_table', 12),
(25, '2023_09_08_062124_create_exam_schedules_table', 13),
(26, '2023_09_08_070818_create_notice_boards_table', 14),
(27, '2023_09_08_070825_create_dress_codes_table', 14),
(28, '2023_09_08_101420_create_marksheets_table', 15),
(29, '2023_09_09_045052_alter_user_table', 16),
(30, '2023_09_11_053226_alter_table_expenses', 17),
(31, '2023_09_11_054253_create_fees_table', 18),
(32, '2023_09_11_055554_alter_fees__table', 19),
(33, '2023_09_11_103447_alter__fee', 20),
(34, '2023_09_11_122335_create_payments_table', 21),
(35, '2023_09_13_073400_modify_attendance_table', 22),
(36, '2023_09_14_053226_create_libraries_table', 22),
(37, '2023_09_14_053844_create_books_table', 22),
(38, '2023_09_14_055714_create_borrows_table', 23),
(39, '2014_10_12_100000_create_password_resets_table', 24),
(40, '2023_09_18_053254_alter_stu_table', 25),
(41, '2023_09_18_053458_alter_fac_table', 26),
(42, '2023_09_18_060408_alter_admin_table', 26),
(43, '2023_09_18_063213_create_create__session_tables_table', 27),
(44, '2023_09_18_072343_alter_classes', 28),
(45, '2023_09_19_065827_alter_marks_table', 28),
(46, '2023_09_20_071425_alter_classes', 29),
(47, '2023_09_20_121103_create_holiday_calendars_table', 29),
(48, '2023_09_22_051012_create_assignment_submissions_table', 30),
(49, '2023_09_22_053629_alter_assignments', 31),
(50, '2023_09_22_070840_create_faculty_attendences_table', 32),
(51, '2023_09_22_105415_create_faculty_attendences_table', 33),
(52, '2023_09_22_105423_create_employee_attendences_table', 33),
(53, '2023_09_22_120733_altere_emp', 34);

-- --------------------------------------------------------

--
-- Table structure for table `notice_boards`
--

CREATE TABLE `notice_boards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `heading` varchar(255) NOT NULL,
  `subheading` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fee_id` bigint(20) UNSIGNED NOT NULL,
  `amont_paid` decimal(8,2) NOT NULL,
  `amount_remaining` varchar(255) NOT NULL,
  `created_on` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `fee_id`, `amont_paid`, `amount_remaining`, `created_on`, `created_at`, `updated_at`) VALUES
(2, 3, '300.00', '200', '2023-09-20', '2023-09-20 01:08:41', '2023-09-20 01:08:41');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `role_id`, `user_id`, `description`, `created_at`, `updated_at`) VALUES
(1, 6, 7, '$us', '2023-09-22 23:33:56', '2023-09-22 23:33:56'),
(2, 6, 7, '$us', '2023-09-22 23:33:56', '2023-09-22 23:33:56'),
(3, 6, 7, 'reports', '2023-09-22 23:34:33', '2023-09-22 23:34:33'),
(4, 6, 5, 'reports', '2023-09-22 23:35:02', '2023-09-22 23:35:02'),
(5, 4, 6, 'reports', '2023-09-22 23:41:38', '2023-09-22 23:41:38'),
(6, 2, 2, 'userId', '2023-09-22 23:44:26', '2023-09-22 23:44:26'),
(7, 6, 7, 'ponka', '2023-09-23 02:37:22', '2023-09-23 02:37:22'),
(8, 5, 10, 'asdfg', '2023-09-23 02:38:29', '2023-09-23 02:38:29'),
(9, 4, 6, 'use Illuminate\\Support\\Facades\\Mail;', '2023-09-23 02:38:52', '2023-09-23 02:38:52'),
(10, 4, 6, 'view', '2023-09-23 02:40:33', '2023-09-23 02:40:33'),
(11, 1, 1, 'asd', '2023-09-23 02:42:16', '2023-09-23 02:42:16'),
(12, 1, 1, 'asd', '2023-09-23 02:42:38', '2023-09-23 02:42:38'),
(13, 1, 1, 'sd', '2023-09-23 02:42:59', '2023-09-23 02:42:59'),
(14, 6, 7, 'asas', '2023-09-23 02:47:32', '2023-09-23 02:47:32'),
(15, 1, 1, '\'stream\' => [\r\n    \'ssl\' => [\r\n        \'verify_peer\' => false,\r\n        \'verify_peer_name\' => false,\r\n    ],\r\n],', '2023-09-23 02:48:32', '2023-09-23 02:48:32'),
(16, 6, 7, 'asd', '2023-09-23 02:50:38', '2023-09-23 02:50:38'),
(17, 6, 5, 'kh', '2023-09-23 02:55:12', '2023-09-23 02:55:12'),
(18, 2, 2, 'asd', '2023-09-23 03:02:44', '2023-09-23 03:02:44'),
(19, 1, 1, 'asdfg', '2023-09-23 03:05:47', '2023-09-23 03:05:47'),
(20, 2, 2, 'asdfg', '2023-09-23 03:07:34', '2023-09-23 03:07:34'),
(21, 2, 4, 'asdfg', '2023-09-23 03:08:37', '2023-09-23 03:08:37'),
(22, 2, 4, 'asdfg', '2023-09-23 03:08:47', '2023-09-23 03:08:47'),
(23, 6, 5, 'asdfg', '2023-09-23 03:12:05', '2023-09-23 03:12:05'),
(24, 2, 4, 'asdffg', '2023-09-23 03:13:56', '2023-09-23 03:13:56'),
(25, 6, 5, 'asdfgh', '2023-09-23 03:16:58', '2023-09-23 03:16:58'),
(26, 1, 1, 'fg', '2023-09-23 03:19:57', '2023-09-23 03:19:57'),
(27, 1, 1, 'fg', '2023-09-23 03:20:23', '2023-09-23 03:20:23'),
(28, 1, 1, 'fg', '2023-09-23 03:20:30', '2023-09-23 03:20:30'),
(29, 1, 1, 'dasd', '2023-09-23 03:20:43', '2023-09-23 03:20:43'),
(30, 1, 1, 'asd', '2023-09-23 03:28:58', '2023-09-23 03:28:58'),
(31, 1, 1, 's', '2023-09-23 03:30:00', '2023-09-23 03:30:00'),
(32, 2, 4, 'asdf', '2023-09-23 03:32:08', '2023-09-23 03:32:08'),
(33, 1, 1, 'asdf', '2023-09-23 03:37:49', '2023-09-23 03:37:49'),
(34, 1, 1, 'asdf', '2023-09-23 03:37:51', '2023-09-23 03:37:51'),
(35, 1, 1, 'asdfg', '2023-09-23 04:22:38', '2023-09-23 04:22:38'),
(36, 1, 1, 'asd', '2023-09-23 04:33:08', '2023-09-23 04:33:08'),
(37, 6, 7, 'asdfg', '2023-09-23 05:20:08', '2023-09-23 05:20:08');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_on`, `created_at`, `updated_at`) VALUES
(1, 'SuperAdmin', '2023-09-05 12:25:23', NULL, NULL),
(2, 'Admin', '2023-09-05 12:52:35', '2023-09-05 07:52:35', '2023-09-05 07:52:35'),
(3, 'Students', '2023-09-05 12:55:04', '2023-09-05 07:55:04', '2023-09-05 07:55:04'),
(4, 'Faculty', '2023-09-05 12:57:15', '2023-09-05 07:57:15', '2023-09-05 07:57:15'),
(5, 'Employee', '2023-09-05 12:57:25', '2023-09-05 07:57:25', '2023-09-05 07:57:25'),
(6, 'Student', '2023-09-06 09:40:28', '2023-09-06 04:40:28', '2023-09-06 04:40:28');

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schools`
--

INSERT INTO `schools` (`id`, `name`, `address`, `created_on`, `created_at`, `updated_at`) VALUES
(1, 'Karachi folks High School', 'Jamshed Road', '2023-09-05 13:10:36', '2023-09-05 08:10:36', '2023-09-16 00:26:20'),
(2, 'Little Folks', '72/3 Karachi, Sindh', '2023-09-05 13:20:12', '2023-09-05 08:20:12', '2023-09-05 08:20:12'),
(3, 'Little Folks', '72/3 Karachi, Sindh', '2023-09-05 13:20:12', '2023-09-05 08:20:12', '2023-09-05 08:20:12'),
(4, 'i', 'i', '2023-09-05 13:20:21', '2023-09-05 08:20:21', '2023-09-05 08:20:21');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `application_no` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_no` varchar(255) NOT NULL,
  `father_name` varchar(255) NOT NULL,
  `enrollment_no` varchar(255) NOT NULL,
  `roll_no` varchar(255) NOT NULL,
  `session` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `role_id`, `school_id`, `class_id`, `name`, `dob`, `application_no`, `email`, `contact_no`, `father_name`, `enrollment_no`, `roll_no`, `session`, `gender`, `image`, `address`, `created_on`, `created_at`, `updated_at`, `user_id`) VALUES
(6, 6, 1, 1, 'Abbas', '2023-09-01', 'AP-49011', 'baga222@gail.com', '32234234', 'Zahid', 'EM-85463', 'B1-40611', '21', 'male', '1694152994.jpg', '32423423', '2023-09-08 06:03:14', '2023-09-08 01:03:14', '2023-09-08 01:03:14', 0),
(7, 6, 1, 5, 'Umair', '2023-09-01', 'AP-81548', 'umair@s.com', '234234234', 'Zahid', 'EM-92946', 'B1-37915', '23', 'male', '1694153021.png', '2323324', '2023-09-08 06:03:41', '2023-09-08 01:03:41', '2023-09-08 01:03:41', 0),
(9, 6, 1, 9, 'student1', '2023-09-01', 'AP-14097', 'student1@stu.oom', '11111111111', 'student1', 'EM-37100', 'B1-36889', 'student1', 'male', '1695031826.webp', 'student1', '2023-09-18 10:10:26', '2023-09-18 05:10:26', '2023-09-18 05:10:26', 7),
(10, 6, 1, 9, 'student2', '2023-09-01', 'AP-68589', 'student2@student.com', '2121312312', 'student2@student.com', 'EM-10116', 'B1-35107', 'student2@student.com', 'male', '1695031873.webp', 'student2@student.com', '2023-09-18 10:11:13', '2023-09-18 05:11:13', '2023-09-18 05:19:47', 8);

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `faculty_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `faculty_id`, `class_id`, `name`, `created_at`, `updated_at`) VALUES
(4, 3, 5, 'Islamiat 5', '2023-09-08 00:33:44', '2023-09-08 00:33:44'),
(5, 7, 7, 'Math 10', '2023-09-08 00:33:58', '2023-09-16 00:23:05'),
(6, 5, 5, 'Computer 5', '2023-09-08 00:34:10', '2023-09-08 00:34:10'),
(7, 6, 5, 'English 5', '2023-09-08 00:34:24', '2023-09-08 00:34:24'),
(8, 3, 1, 'Islamiat 5', '2023-09-15 06:50:57', '2023-09-15 06:50:57'),
(9, 4, 9, 'science', '2023-09-18 05:11:59', '2023-09-18 05:11:59'),
(10, 5, 9, 'computer', '2023-09-18 05:12:14', '2023-09-18 05:12:14'),
(11, 6, 9, 'english', '2023-09-18 05:12:52', '2023-09-18 05:12:52'),
(12, 7, 9, 'maths', '2023-09-18 05:13:01', '2023-09-18 05:13:01');

-- --------------------------------------------------------

--
-- Table structure for table `super_admins`
--

CREATE TABLE `super_admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `timetable_entries`
--

CREATE TABLE `timetable_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `faculty_id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `day` varchar(255) NOT NULL,
  `venue` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `time_tables`
--

CREATE TABLE `time_tables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `faculty_id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `day` varchar(255) NOT NULL,
  `venue` varchar(255) NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `time_tables`
--

INSERT INTO `time_tables` (`id`, `faculty_id`, `school_id`, `class_id`, `from_date`, `to_date`, `start_time`, `end_time`, `day`, `venue`, `subject_id`) VALUES
(21, 7, 1, 9, '2023-09-01', '2023-09-30', '08:20:00', '22:22:00', 'Monday', 'R1', 12),
(22, 5, 1, 9, '2023-09-19', '2023-09-13', '23:22:00', '12:22:00', 'Tuesday', 'R1', 10),
(23, 6, 1, 9, '2023-09-19', '2023-09-13', '13:22:00', '14:22:00', 'Tuesday', 'R1', 11),
(24, 3, 1, 9, '2023-09-19', '2023-09-19', '20:29:00', '18:30:00', 'Tuesday', 'R1', 4),
(25, 4, 1, 9, '2023-09-01', '2023-09-09', '16:38:00', '17:38:00', 'Wenzday', 'R1', 9),
(26, 8, 1, 9, '2023-09-22', '2023-09-30', '15:43:00', '05:43:00', 'Friday', 'R1', 11),
(27, 5, 1, 9, '2023-09-01', '2023-09-30', '10:41:00', '11:41:00', 'Tuesday', 'asd', 6);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`) VALUES
(1, 'technology', 'khalidbaga222@gmail.com', NULL, '$2y$10$c80nJgUXeRfK.xm/sqKVTuUfRltIf1yoele5I6FNnxYGrLEQVDsgq', NULL, '2023-09-16 01:14:32', '2023-09-16 01:14:32', 1),
(2, 'khalidbagha', 'hr_webnike@gmail.com', NULL, '$2y$10$YnodXgF.OFHafXUHVUZk.O84Kb7MCBIBN7RRxlMNANRegBbBVxQ7u', NULL, '2023-09-18 01:01:51', '2023-09-18 01:01:51', 2),
(4, 'khalidbagha', 'hr_webnikes@gmail.com', NULL, '$2y$10$q1zV.btIuQWmfngSb0c4huEa8h2u0jV.aS/im95y8kBTHioSIAst.', NULL, '2023-09-18 01:07:59', '2023-09-18 01:07:59', 2),
(5, 'Admin', 'admin@a.com', NULL, '$2y$10$5WVWRepzRcySvCXJoTMz7.T7qCkBCPaIC1X0kQ1HqVeB/h9vhjjZO', NULL, '2023-09-18 01:27:30', '2023-09-18 01:27:30', 6),
(6, 'asdfa', 'asdfa@gmail.com', NULL, '$2y$10$1u/WPtV2VzgyF6frih3dC.gJYEPF8bljUhJ7L1StAcx.OwX7gLMI2', NULL, '2023-09-18 01:31:33', '2023-09-18 01:31:33', 4),
(7, 'student1', 'student1@stu.oom', NULL, '$2y$10$MZEJXAVQ1LJmEnnwGtugg.u/PY/XWbDn0NpnH8ylrpPPvZrEAr5DK', NULL, '2023-09-18 05:10:26', '2023-09-18 05:10:26', 6),
(8, 'student2', 'student2@student.com', NULL, '$2y$10$uVWD9rHfQ/t1Vx3um1/lIuTxMWb8QUyX.0O8XLryc5CbRcXVlsatW', NULL, '2023-09-18 05:11:13', '2023-09-18 05:11:13', 6),
(9, 'mail_id', 's@s.com', NULL, '$2y$10$2ngj2U7iJARyGJTzLZATAeJtddfPGy.qUtEOgRjZ4ohlfpd/sYphO', NULL, '2023-09-22 23:50:02', '2023-09-22 23:50:02', 5),
(10, 'hr_webnikes@gmail.com', 'hr_webnikes@gmail.co', NULL, '$2y$10$U.LzmwSvrJ0hEqU.3L0nquOMlm6q0k/XoODdqekXsB3rLzv8fq3Qy', NULL, '2023-09-22 23:52:56', '2023-09-22 23:52:56', 5),
(11, 'asdf', 'abcd@a.coms', NULL, '$2y$10$jcfXf0IYUxhBaT3q/FCI.uHi6Yf8/BVjvRWf.F8muCC8yJzhPjNdK', NULL, '2023-09-23 04:55:33', '2023-09-23 04:55:33', 2),
(12, 'asdffg', 'saad@saad.comsss', NULL, '$2y$10$CdiXWiXHil2Iha3vk6tf1ukcUWOrGR52dP4EfESV7BYRUBawPxTHm', NULL, '2023-09-23 04:56:54', '2023-09-23 04:56:54', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`),
  ADD KEY `admins_school_id_foreign` (`school_id`),
  ADD KEY `admins_role_id_foreign` (`role_id`),
  ADD KEY `admins_user_id_foreign` (`user_id`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assignments_subject_id_foreign` (`subject_id`),
  ADD KEY `assignments_faculty_id_foreign` (`faculty_id`),
  ADD KEY `assignments_school_id_foreign` (`school_id`),
  ADD KEY `assignments_class_id_foreign` (`class_id`);

--
-- Indexes for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assignment_submissions_assign_id_foreign` (`assign_id`),
  ADD KEY `assignment_submissions_student_id_foreign` (`student_id`);

--
-- Indexes for table `attendences`
--
ALTER TABLE `attendences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendences_class_id_foreign` (`class_id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `books_subject_id_foreign` (`subject_id`);

--
-- Indexes for table `borrows`
--
ALTER TABLE `borrows`
  ADD PRIMARY KEY (`id`),
  ADD KEY `borrows_student_id_foreign` (`student_id`),
  ADD KEY `borrows_book_id_foreign` (`book_id`),
  ADD KEY `borrows_class_id_foreign` (`class_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `classes_school_id_foreign` (`school_id`);

--
-- Indexes for table `create__session_tables`
--
ALTER TABLE `create__session_tables`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dress_codes`
--
ALTER TABLE `dress_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dress_codes_role_id_foreign` (`role_id`),
  ADD KEY `dress_codes_school_id_foreign` (`school_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_mail_id_unique` (`mail_id`),
  ADD KEY `employees_role_id_foreign` (`role_id`),
  ADD KEY `employees_school_id_foreign` (`school_id`);

--
-- Indexes for table `employee_attendences`
--
ALTER TABLE `employee_attendences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_attendences_school_id_foreign` (`school_id`);

--
-- Indexes for table `exam_schedules`
--
ALTER TABLE `exam_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_schedules_school_id_foreign` (`school_id`),
  ADD KEY `exam_schedules_subject_id_foreign` (`subject_id`),
  ADD KEY `exam_schedules_class_id_foreign` (`class_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faculties`
--
ALTER TABLE `faculties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `faculties_mail_id_unique` (`mail_id`),
  ADD KEY `faculties_role_id_foreign` (`role_id`),
  ADD KEY `faculties_school_id_foreign` (`school_id`);

--
-- Indexes for table `faculty_attendences`
--
ALTER TABLE `faculty_attendences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faculty_attendencess`
--
ALTER TABLE `faculty_attendencess`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_attendencess_school_id_foreign` (`school_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fees_student_id_foreign` (`student_id`),
  ADD KEY `fees_class_id_foreign` (`class_id`);

--
-- Indexes for table `holiday_calendars`
--
ALTER TABLE `holiday_calendars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `libraries`
--
ALTER TABLE `libraries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `libraries_fee_id_foreign` (`fee_id`);

--
-- Indexes for table `marksheets`
--
ALTER TABLE `marksheets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `marksheets_class_id_foreign` (`class_id`),
  ADD KEY `marksheets_student_id_foreign` (`student_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notice_boards`
--
ALTER TABLE `notice_boards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notice_boards_role_id_foreign` (`role_id`),
  ADD KEY `notice_boards_school_id_foreign` (`school_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_fee_id_foreign` (`fee_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reports_role_id_foreign` (`role_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_email_unique` (`email`),
  ADD KEY `students_role_id_foreign` (`role_id`),
  ADD KEY `students_school_id_foreign` (`school_id`),
  ADD KEY `students_class_id_foreign` (`class_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subjects_faculty_id_foreign` (`faculty_id`),
  ADD KEY `subjects_class_id_foreign` (`class_id`);

--
-- Indexes for table `super_admins`
--
ALTER TABLE `super_admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `super_admins_email_unique` (`email`),
  ADD KEY `super_admins_role_id_foreign` (`role_id`);

--
-- Indexes for table `timetable_entries`
--
ALTER TABLE `timetable_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `timetable_entries_faculty_id_foreign` (`faculty_id`),
  ADD KEY `timetable_entries_school_id_foreign` (`school_id`),
  ADD KEY `timetable_entries_class_id_foreign` (`class_id`);

--
-- Indexes for table `time_tables`
--
ALTER TABLE `time_tables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `time_tables_faculty_id_foreign` (`faculty_id`),
  ADD KEY `time_tables_school_id_foreign` (`school_id`),
  ADD KEY `time_tables_class_id_foreign` (`class_id`),
  ADD KEY `time_tables_subject_id_foreign` (`subject_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `attendences`
--
ALTER TABLE `attendences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `borrows`
--
ALTER TABLE `borrows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `create__session_tables`
--
ALTER TABLE `create__session_tables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `dress_codes`
--
ALTER TABLE `dress_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `employee_attendences`
--
ALTER TABLE `employee_attendences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `exam_schedules`
--
ALTER TABLE `exam_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `faculties`
--
ALTER TABLE `faculties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `faculty_attendences`
--
ALTER TABLE `faculty_attendences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faculty_attendencess`
--
ALTER TABLE `faculty_attendencess`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `holiday_calendars`
--
ALTER TABLE `holiday_calendars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `libraries`
--
ALTER TABLE `libraries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `marksheets`
--
ALTER TABLE `marksheets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `notice_boards`
--
ALTER TABLE `notice_boards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `super_admins`
--
ALTER TABLE `super_admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `timetable_entries`
--
ALTER TABLE `timetable_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `time_tables`
--
ALTER TABLE `time_tables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `admins_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `admins_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `assignments_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`),
  ADD CONSTRAINT `assignments_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`),
  ADD CONSTRAINT `assignments_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`);

--
-- Constraints for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD CONSTRAINT `assignment_submissions_assign_id_foreign` FOREIGN KEY (`assign_id`) REFERENCES `assignments` (`id`),
  ADD CONSTRAINT `assignment_submissions_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `attendences`
--
ALTER TABLE `attendences`
  ADD CONSTRAINT `attendences_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`);

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`);

--
-- Constraints for table `borrows`
--
ALTER TABLE `borrows`
  ADD CONSTRAINT `borrows_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  ADD CONSTRAINT `borrows_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `borrows_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`);

--
-- Constraints for table `dress_codes`
--
ALTER TABLE `dress_codes`
  ADD CONSTRAINT `dress_codes_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `dress_codes_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`);

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `employees_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`);

--
-- Constraints for table `employee_attendences`
--
ALTER TABLE `employee_attendences`
  ADD CONSTRAINT `employee_attendences_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`);

--
-- Constraints for table `exam_schedules`
--
ALTER TABLE `exam_schedules`
  ADD CONSTRAINT `exam_schedules_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `exam_schedules_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`),
  ADD CONSTRAINT `exam_schedules_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`);

--
-- Constraints for table `faculties`
--
ALTER TABLE `faculties`
  ADD CONSTRAINT `faculties_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `faculties_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`);

--
-- Constraints for table `faculty_attendencess`
--
ALTER TABLE `faculty_attendencess`
  ADD CONSTRAINT `faculty_attendencess_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`);

--
-- Constraints for table `fees`
--
ALTER TABLE `fees`
  ADD CONSTRAINT `fees_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `fees_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `libraries`
--
ALTER TABLE `libraries`
  ADD CONSTRAINT `libraries_fee_id_foreign` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`);

--
-- Constraints for table `marksheets`
--
ALTER TABLE `marksheets`
  ADD CONSTRAINT `marksheets_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `marksheets_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `notice_boards`
--
ALTER TABLE `notice_boards`
  ADD CONSTRAINT `notice_boards_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `notice_boards_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_fee_id_foreign` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`);

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `students_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `students_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`);

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `subjects_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`);

--
-- Constraints for table `super_admins`
--
ALTER TABLE `super_admins`
  ADD CONSTRAINT `super_admins_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `timetable_entries`
--
ALTER TABLE `timetable_entries`
  ADD CONSTRAINT `timetable_entries_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `timetable_entries_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`),
  ADD CONSTRAINT `timetable_entries_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`);

--
-- Constraints for table `time_tables`
--
ALTER TABLE `time_tables`
  ADD CONSTRAINT `time_tables_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `time_tables_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`),
  ADD CONSTRAINT `time_tables_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`),
  ADD CONSTRAINT `time_tables_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
