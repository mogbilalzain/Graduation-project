-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2025 at 07:27 PM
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
-- Database: `alnasr_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `applicants`
--

CREATE TABLE `applicants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_template_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `university_email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `nationality` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `program_id` bigint(20) UNSIGNED NOT NULL,
  `term_id` bigint(20) UNSIGNED NOT NULL,
  `high_school_name` varchar(255) DEFAULT NULL,
  `high_school_gpa` decimal(3,2) DEFAULT NULL,
  `entrance_test_score` decimal(5,2) DEFAULT NULL,
  `ranking_score` decimal(5,2) DEFAULT NULL,
  `rank_position` int(11) DEFAULT NULL,
  `high_school_graduation_year` int(11) DEFAULT NULL,
  `previous_education` text DEFAULT NULL,
  `personal_statement` text DEFAULT NULL,
  `transcript_path` varchar(255) DEFAULT NULL,
  `id_document_path` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `certificate_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','under_review','accepted','rejected','waitlisted') NOT NULL DEFAULT 'pending',
  `reviewer_notes` text DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `applicants`
--

INSERT INTO `applicants` (`id`, `form_template_id`, `user_id`, `student_id`, `first_name`, `last_name`, `email`, `university_email`, `phone`, `date_of_birth`, `gender`, `nationality`, `address`, `program_id`, `term_id`, `high_school_name`, `high_school_gpa`, `entrance_test_score`, `ranking_score`, `rank_position`, `high_school_graduation_year`, `previous_education`, `personal_statement`, `transcript_path`, `id_document_path`, `photo_path`, `certificate_path`, `status`, `reviewer_notes`, `reviewed_by`, `reviewed_at`, `submitted_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 2, 48, 21, 'Mogbil', 'Alzain', 'mukbel.alzain@gmail.com', 's.mogbil.alzain@alnasr.edu', '0964422005', '2001-06-12', 'male', 'سوداني', 'business bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE\r\nbusiness bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE', 3, 2, 'سنجة الثانوية', 3.50, NULL, NULL, NULL, 2020, NULL, 'أتقدم للالتحاق بالجامعة إيمانًا مني بأن التعليم الجامعي هو الأساس الحقيقي لبناء مستقبلي العلمي والمهني. أطمح إلى تطوير مهاراتي الأكاديمية والعملية، واكتساب المعرفة التي تمكّنني من خدمة مجتمعي وتحقيق طموحاتي. أتميز بالالتزام، وحب التعلّم، والقدرة على العمل الجاد وتحمل المسؤولية، وأسعى لأن أكون طالبًا فاعلًا ومتميزًا يساهم إيجابيًا في البيئة الجامعية ويحقق التفوق العلمي', NULL, NULL, NULL, NULL, 'accepted', 'Test approval notes', 2, '2025-12-12 07:20:45', '2025-12-12 07:07:35', '2025-12-12 07:07:35', '2025-12-12 07:20:45', NULL),
(5, 2, 50, 23, 'Mogbil', 'Alzain', 'mogbil.alzain@gmail.com', 's.mogbil.alzain.5@alnasr.edu', '0964422005', '2001-06-12', 'male', 'سوداني', 'business bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE\r\nbusiness bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE', 3, 2, 'سنجة الثانوية', 3.50, NULL, NULL, NULL, 2020, NULL, 'البيان الشخصي * (100 حرف على الأقل)\r\nالبيان الشخصي * (100 حرف على الأقل)business bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE\r\nbusiness bay, tamanni arts tower offices tower, tower no.1112 dubai, UAEbusiness bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE\r\nbusiness bay, tamanni arts tower offices tower, tower no.1112 dubai, UAEbusiness bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE\r\nbusiness bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE', NULL, NULL, NULL, NULL, 'accepted', NULL, 23, '2025-12-12 09:57:24', '2025-12-12 09:56:33', '2025-12-12 09:56:33', '2025-12-12 09:57:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `application_drafts`
--

CREATE TABLE `application_drafts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `form_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`form_data`)),
  `current_step` int(11) NOT NULL DEFAULT 1,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `auditable_type` varchar(255) NOT NULL,
  `auditable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` text DEFAULT NULL,
  `new_values` text DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-student_announcements', 'a:3:{i:0;a:4:{s:5:\"title\";s:64:\"بداية التسجيل للفصل الدراسي القادم\";s:7:\"excerpt\";s:96:\"يبدأ التسجيل يوم الأحد القادم في تمام الساعة 8 صباحاً\";s:10:\"created_at\";O:25:\"Illuminate\\Support\\Carbon\":3:{s:4:\"date\";s:26:\"2025-12-10 14:44:19.659109\";s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:3:\"UTC\";}s:4:\"type\";s:12:\"registration\";}i:1;a:4:{s:5:\"title\";s:62:\"تحديث: مواعيد الاختبارات النهائية\";s:7:\"excerpt\";s:82:\"تم نشر جدول الاختبارات النهائية للفصل الحالي\";s:10:\"created_at\";O:25:\"Illuminate\\Support\\Carbon\":3:{s:4:\"date\";s:26:\"2025-12-07 14:44:19.659257\";s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:3:\"UTC\";}s:4:\"type\";s:5:\"exams\";}i:2;a:4:{s:5:\"title\";s:54:\"ورشة عمل: المهارات الأكاديمية\";s:7:\"excerpt\";s:80:\"ندعوكم لحضور ورشة العمل يوم الأربعاء القادم\";s:10:\"created_at\";O:25:\"Illuminate\\Support\\Carbon\":3:{s:4:\"date\";s:26:\"2025-12-05 14:44:19.659308\";s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:3:\"UTC\";}s:4:\"type\";s:5:\"event\";}}', 1765554259);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `credits` int(11) NOT NULL DEFAULT 3,
  `level` enum('100','200','300','400','500','600') NOT NULL,
  `is_elective` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_prerequisites`
--

CREATE TABLE `course_prerequisites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `prerequisite_course_id` bigint(20) UNSIGNED NOT NULL,
  `min_grade` decimal(3,2) NOT NULL DEFAULT 2.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_sections`
--

CREATE TABLE `course_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `term_id` bigint(20) UNSIGNED NOT NULL,
  `faculty_id` bigint(20) UNSIGNED DEFAULT NULL,
  `section_number` varchar(255) NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT 30,
  `enrolled_count` int(11) NOT NULL DEFAULT 0,
  `room` varchar(255) DEFAULT NULL,
  `schedule` varchar(255) DEFAULT NULL,
  `delivery_mode` enum('in_person','online','hybrid') NOT NULL DEFAULT 'in_person',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `grades_locked` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `head_of_department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `code`, `description`, `head_of_department_id`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Economics', 'HXK', 'Nobis nisi est vitae numquam consectetur repudiandae. Quia natus maxime earum magnam consectetur.', NULL, 1, '2025-11-09 18:21:51', '2025-11-09 18:21:51', NULL),
(2, 'Physics', 'IQA', 'Debitis commodi dicta blanditiis dolores nemo. Fugit velit voluptates quos aut libero ut. Non incidunt quis molestiae ut quam et quaerat.', NULL, 1, '2025-11-09 18:21:51', '2025-11-09 18:21:51', NULL),
(3, 'Business Administration', 'OST', 'Voluptas ab incidunt ex tempora temporibus. Corporis alias nostrum saepe incidunt rerum dicta. Quia rem in cumque tempora ut velit et ea. Beatae maxime sapiente aut.', NULL, 1, '2025-11-09 18:21:51', '2025-11-09 18:21:51', NULL),
(4, 'علوم الحاسب', 'CS', 'قسم علوم الحاسب والبرمجة', NULL, 1, '2025-11-14 08:07:17', '2025-11-14 08:07:17', NULL),
(5, 'الهندسة', 'ENG', 'قسم الهندسة', NULL, 1, '2025-11-14 08:07:17', '2025-11-14 08:07:17', NULL),
(6, 'إدارة الأعمال', 'BUS', 'قسم إدارة الأعمال', NULL, 1, '2025-11-14 08:07:17', '2025-11-14 08:07:17', NULL),
(7, 'الرياضيات', 'MATH', 'قسم الرياضيات', NULL, 1, '2025-11-14 08:07:17', '2025-11-14 08:07:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `applicant_id` bigint(20) UNSIGNED NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `mime_type` varchar(255) NOT NULL,
  `file_size` int(11) NOT NULL,
  `verification_status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `verification_notes` text DEFAULT NULL,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `course_section_id` bigint(20) UNSIGNED NOT NULL,
  `term_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('enrolled','dropped','withdrawn','completed') NOT NULL DEFAULT 'enrolled',
  `dropped_reason` text DEFAULT NULL,
  `dropped_at` timestamp NULL DEFAULT NULL,
  `override_by` bigint(20) UNSIGNED DEFAULT NULL,
  `override_reason` text DEFAULT NULL,
  `override_at` timestamp NULL DEFAULT NULL,
  `waitlist_id` bigint(20) UNSIGNED DEFAULT NULL,
  `grade` decimal(5,2) DEFAULT NULL,
  `letter_grade` varchar(2) DEFAULT NULL,
  `grade_points` decimal(3,2) DEFAULT NULL,
  `enrollment_date` date NOT NULL,
  `drop_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(255) NOT NULL,
  `rank` enum('instructor','assistant_professor','associate_professor','professor') NOT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `hire_date` date NOT NULL,
  `office_location` varchar(255) DEFAULT NULL,
  `office_hours` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`id`, `user_id`, `department_id`, `employee_id`, `rank`, `specialization`, `hire_date`, `office_location`, `office_hours`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 28, 4, 'FAC2020001', 'professor', 'الذكاء الاصطناعي', '2015-09-01', 'مبنى علوم الحاسب - 201', 'الأحد والثلاثاء 10:00-12:00', 1, '2025-11-14 08:07:20', '2025-11-14 08:07:20', NULL),
(2, 30, 4, 'FAC2020002', 'associate_professor', 'أمن المعلومات', '2017-09-01', 'مبنى علوم الحاسب - 203', 'الاثنين والأربعاء 11:00-13:00', 1, '2025-11-14 08:07:21', '2025-11-14 08:07:21', NULL),
(3, 31, 4, 'FAC2021001', 'assistant_professor', 'هندسة البرمجيات', '2019-09-01', 'مبنى علوم الحاسب - 205', 'الأحد والثلاثاء 14:00-16:00', 1, '2025-11-14 08:07:21', '2025-11-14 08:07:21', NULL),
(4, 32, 5, 'FAC2020003', 'professor', 'الهندسة الكهربائية', '2014-09-01', 'مبنى الهندسة - 101', 'الاثنين والأربعاء 09:00-11:00', 1, '2025-11-14 08:07:21', '2025-11-14 08:07:21', NULL),
(5, 33, 5, 'FAC2021002', 'associate_professor', 'الهندسة الميكانيكية', '2018-09-01', 'مبنى الهندسة - 103', 'الأحد والثلاثاء 13:00-15:00', 1, '2025-11-14 08:07:22', '2025-11-14 08:07:22', NULL),
(6, 34, 6, 'FAC2020004', 'associate_professor', 'إدارة الأعمال الدولية', '2016-09-01', 'مبنى إدارة الأعمال - 301', 'الاثنين والأربعاء 10:00-12:00', 1, '2025-11-14 08:07:22', '2025-11-14 08:07:22', NULL),
(7, 35, 6, 'FAC2021003', 'assistant_professor', 'التسويق', '2020-09-01', 'مبنى إدارة الأعمال - 303', 'الأحد والثلاثاء 11:00-13:00', 1, '2025-11-14 08:07:23', '2025-11-14 08:07:23', NULL),
(8, 36, 7, 'FAC2020005', 'professor', 'الرياضيات التطبيقية', '2013-09-01', 'مبنى الرياضيات - 401', 'الاثنين والأربعاء 14:00-16:00', 1, '2025-11-14 08:07:23', '2025-11-14 08:07:23', NULL),
(9, 37, 7, 'FAC2021004', 'assistant_professor', 'الإحصاء', '2019-09-01', 'مبنى الرياضيات - 403', 'الأحد والثلاثاء 09:00-11:00', 1, '2025-11-14 08:07:23', '2025-11-14 08:07:23', NULL),
(10, 38, 4, 'FAC2022001', 'instructor', 'قواعد البيانات', '2021-09-01', 'مبنى علوم الحاسب - 207', 'الاثنين والأربعاء 15:00-17:00', 1, '2025-11-14 08:07:24', '2025-11-14 08:07:24', NULL),
(11, 39, 5, 'FAC2022002', 'instructor', 'الهندسة المدنية', '2022-09-01', 'مبنى الهندسة - 105', 'الأحد والثلاثاء 10:00-12:00', 1, '2025-11-14 08:07:24', '2025-11-14 08:07:24', NULL);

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
-- Table structure for table `form_templates`
--

CREATE TABLE `form_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `config` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`config`)),
  `description` text DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `max_submissions` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `form_templates`
--

INSERT INTO `form_templates` (`id`, `title`, `slug`, `is_active`, `config`, `description`, `instructions`, `start_date`, `end_date`, `max_submissions`, `created_at`, `updated_at`) VALUES
(1, 'استمارة', 'add-application', 1, '{\"fields\":[{\"name\":\"first_name\",\"type\":\"text\",\"required\":true,\"label\":\"\\u0627\\u0644\\u0627\\u0633\\u0645 \\u0627\\u0644\\u0623\\u0648\\u0644\"},{\"name\":\"last_name\",\"type\":\"text\",\"required\":true,\"label\":\"\\u0627\\u0633\\u0645 \\u0627\\u0644\\u0639\\u0627\\u0626\\u0644\\u0629\"},{\"name\":\"email\",\"type\":\"email\",\"required\":true,\"label\":\"\\u0627\\u0644\\u0628\\u0631\\u064a\\u062f \\u0627\\u0644\\u0625\\u0644\\u0643\\u062a\\u0631\\u0648\\u0646\\u064a\"},{\"name\":\"phone\",\"type\":\"tel\",\"required\":true,\"label\":\"\\u0631\\u0642\\u0645 \\u0627\\u0644\\u0647\\u0627\\u062a\\u0641\"},{\"name\":\"date_of_birth\",\"type\":\"date\",\"required\":true,\"label\":\"\\u062a\\u0627\\u0631\\u064a\\u062e \\u0627\\u0644\\u0645\\u064a\\u0644\\u0627\\u062f\"},{\"name\":\"gender\",\"type\":\"select\",\"required\":true,\"label\":\"\\u0627\\u0644\\u062c\\u0646\\u0633\",\"options\":{\"male\":\"\\u0630\\u0643\\u0631\",\"female\":\"\\u0623\\u0646\\u062b\\u0649\"}},{\"name\":\"nationality\",\"type\":\"text\",\"required\":true,\"label\":\"\\u0627\\u0644\\u062c\\u0646\\u0633\\u064a\\u0629\"},{\"name\":\"address\",\"type\":\"textarea\",\"required\":true,\"label\":\"\\u0627\\u0644\\u0639\\u0646\\u0648\\u0627\\u0646\"},{\"name\":\"high_school_name\",\"type\":\"text\",\"required\":true,\"label\":\"\\u0627\\u0633\\u0645 \\u0627\\u0644\\u062b\\u0627\\u0646\\u0648\\u064a\\u0629\"},{\"name\":\"high_school_gpa\",\"type\":\"number\",\"required\":true,\"label\":\"\\u0627\\u0644\\u0645\\u0639\\u062f\\u0644\",\"min\":0,\"max\":4,\"step\":0.01},{\"name\":\"high_school_graduation_year\",\"type\":\"number\",\"required\":true,\"label\":\"\\u0633\\u0646\\u0629 \\u0627\\u0644\\u062a\\u062e\\u0631\\u062c\",\"min\":1950},{\"name\":\"personal_statement\",\"type\":\"textarea\",\"required\":true,\"label\":\"\\u0627\\u0644\\u0628\\u064a\\u0627\\u0646 \\u0627\\u0644\\u0634\\u062e\\u0635\\u064a\",\"min_length\":100}]}', 'الوصف مختصر للاستمارة', 'التعليمات\r\nالتعليمات', NULL, NULL, 10, '2025-11-15 17:32:55', '2025-11-15 18:44:13'),
(2, 'إنشاء استمارة جديدة لسنة 2020', 'form-2020', 1, '{\"fields\":[{\"name\":\"first_name\",\"type\":\"text\",\"required\":true,\"label\":\"\\u0627\\u0644\\u0627\\u0633\\u0645 \\u0627\\u0644\\u0623\\u0648\\u0644\"},{\"name\":\"last_name\",\"type\":\"text\",\"required\":true,\"label\":\"\\u0627\\u0633\\u0645 \\u0627\\u0644\\u0639\\u0627\\u0626\\u0644\\u0629\"},{\"name\":\"email\",\"type\":\"email\",\"required\":true,\"label\":\"\\u0627\\u0644\\u0628\\u0631\\u064a\\u062f \\u0627\\u0644\\u0625\\u0644\\u0643\\u062a\\u0631\\u0648\\u0646\\u064a\"},{\"name\":\"phone\",\"type\":\"tel\",\"required\":true,\"label\":\"\\u0631\\u0642\\u0645 \\u0627\\u0644\\u0647\\u0627\\u062a\\u0641\"},{\"name\":\"date_of_birth\",\"type\":\"date\",\"required\":true,\"label\":\"\\u062a\\u0627\\u0631\\u064a\\u062e \\u0627\\u0644\\u0645\\u064a\\u0644\\u0627\\u062f\"},{\"name\":\"gender\",\"type\":\"select\",\"required\":true,\"label\":\"\\u0627\\u0644\\u062c\\u0646\\u0633\",\"options\":{\"male\":\"\\u0630\\u0643\\u0631\",\"female\":\"\\u0623\\u0646\\u062b\\u0649\"}},{\"name\":\"nationality\",\"type\":\"text\",\"required\":true,\"label\":\"\\u0627\\u0644\\u062c\\u0646\\u0633\\u064a\\u0629\"},{\"name\":\"address\",\"type\":\"textarea\",\"required\":true,\"label\":\"\\u0627\\u0644\\u0639\\u0646\\u0648\\u0627\\u0646\"},{\"name\":\"high_school_name\",\"type\":\"text\",\"required\":true,\"label\":\"\\u0627\\u0633\\u0645 \\u0627\\u0644\\u062b\\u0627\\u0646\\u0648\\u064a\\u0629\"},{\"name\":\"high_school_gpa\",\"type\":\"number\",\"required\":true,\"label\":\"\\u0627\\u0644\\u0645\\u0639\\u062f\\u0644\",\"min\":0,\"max\":4,\"step\":0.01},{\"name\":\"high_school_graduation_year\",\"type\":\"number\",\"required\":true,\"label\":\"\\u0633\\u0646\\u0629 \\u0627\\u0644\\u062a\\u062e\\u0631\\u062c\",\"min\":1950},{\"name\":\"personal_statement\",\"type\":\"textarea\",\"required\":true,\"label\":\"\\u0627\\u0644\\u0628\\u064a\\u0627\\u0646 \\u0627\\u0644\\u0634\\u062e\\u0635\\u064a\",\"min_length\":100}]}', 'إنشاء استمارة جديدة لسنة 2020 إنشاء استمارة جديدة لسنة 2020', 'افتح الصفحة\r\nاضغط الرابط\r\nاملئ الاستمارة\r\nارسل البيانات', '2025-12-12', '2025-12-31', 10, '2025-12-12 05:45:45', '2025-12-12 05:45:45');

-- --------------------------------------------------------

--
-- Table structure for table `grade_history`
--

CREATE TABLE `grade_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `enrollment_id` bigint(20) UNSIGNED NOT NULL,
  `grade` decimal(5,2) DEFAULT NULL,
  `letter_grade` varchar(2) DEFAULT NULL,
  `grade_points` decimal(3,2) DEFAULT NULL,
  `entered_by` bigint(20) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `graduation_applications`
--

CREATE TABLE `graduation_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `application_number` varchar(255) NOT NULL,
  `application_date` date NOT NULL,
  `expected_graduation_date` date DEFAULT NULL,
  `ceremony_attendance` enum('yes','no','undecided') NOT NULL DEFAULT 'undecided',
  `number_of_guests` int(11) NOT NULL DEFAULT 0,
  `cap_gown_size` varchar(255) DEFAULT NULL,
  `special_accommodations` text DEFAULT NULL,
  `photography_package` tinyint(1) NOT NULL DEFAULT 0,
  `employment_status` enum('employed','seeking','continuing_education','other') DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `employment_start_date` date DEFAULT NULL,
  `continuing_institution` varchar(255) DEFAULT NULL,
  `continuing_program` varchar(255) DEFAULT NULL,
  `preferred_email` varchar(255) DEFAULT NULL,
  `preferred_phone` varchar(255) DEFAULT NULL,
  `linkedin_profile` varchar(255) DEFAULT NULL,
  `join_alumni_association` tinyint(1) NOT NULL DEFAULT 0,
  `volunteer_mentorship` tinyint(1) NOT NULL DEFAULT 0,
  `exit_survey_responses` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`exit_survey_responses`)),
  `status` enum('draft','submitted','under_review','approved','rejected') NOT NULL DEFAULT 'draft',
  `rejection_reason` text DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `total_fees` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fees_paid` tinyint(1) NOT NULL DEFAULT 0,
  `fees_paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_01_01_000003_create_permission_tables', 1),
(5, '2024_01_01_000004_add_role_to_users_table', 1),
(6, '2024_01_01_000005_create_departments_table', 1),
(7, '2024_01_01_000006_create_programs_table', 1),
(8, '2024_01_01_000007_create_terms_table', 1),
(9, '2024_01_01_000008_create_courses_table', 1),
(10, '2024_01_01_000009_create_faculty_table', 1),
(11, '2024_01_01_000010_create_students_table', 1),
(12, '2024_01_01_000011_create_course_sections_table', 1),
(13, '2024_01_01_000012_create_enrollments_table', 1),
(14, '2024_01_01_000013_create_applicants_table', 1),
(15, '2024_01_01_000014_create_documents_table', 1),
(16, '2024_01_01_000015_create_grade_history_table', 1),
(17, '2024_01_01_000016_create_student_term_records_table', 1),
(18, '2024_01_01_000017_create_audit_logs_table', 1),
(19, '2024_01_01_000018_create_settings_table', 1),
(20, '2024_01_01_000019_create_waitlists_table', 1),
(21, '2024_01_01_000020_add_ranking_to_applicants', 1),
(22, '2025_11_05_205309_add_grades_locked_to_course_sections_table', 1),
(23, '2025_11_08_230031_create_application_drafts_table', 2),
(24, '2025_11_08_230034_create_graduation_applications_table', 2),
(25, '2025_11_08_230039_add_additional_fields_to_students_table', 3),
(26, '2025_11_08_230236_add_waitlist_and_drop_fields_to_enrollments_table', 3),
(27, '2025_11_08_230347_add_fields_to_student_term_records_table', 3),
(29, '2025_11_15_184547_add_must_change_password_to_users_table', 4),
(30, '2025_11_15_184603_create_form_templates_table', 4),
(31, '2025_11_15_184621_add_form_template_id_to_applicants_table', 4),
(32, '2025_11_15_224849_add_file_paths_to_applicants_table', 5),
(33, '2025_12_12_000001_add_user_id_and_university_email_to_applicants_table', 6),
(34, '2025_12_12_000002_make_national_id_nullable_in_students_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 23),
(2, 'App\\Models\\User', 24),
(2, 'App\\Models\\User', 25),
(3, 'App\\Models\\User', 28),
(3, 'App\\Models\\User', 30),
(3, 'App\\Models\\User', 31),
(3, 'App\\Models\\User', 32),
(3, 'App\\Models\\User', 33),
(3, 'App\\Models\\User', 34),
(3, 'App\\Models\\User', 35),
(3, 'App\\Models\\User', 36),
(3, 'App\\Models\\User', 37),
(3, 'App\\Models\\User', 38),
(3, 'App\\Models\\User', 39),
(4, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 4),
(4, 'App\\Models\\User', 5),
(4, 'App\\Models\\User', 6),
(4, 'App\\Models\\User', 7),
(4, 'App\\Models\\User', 8),
(4, 'App\\Models\\User', 9),
(4, 'App\\Models\\User', 10),
(4, 'App\\Models\\User', 11),
(4, 'App\\Models\\User', 12),
(4, 'App\\Models\\User', 13),
(4, 'App\\Models\\User', 14),
(4, 'App\\Models\\User', 15),
(4, 'App\\Models\\User', 16),
(4, 'App\\Models\\User', 18),
(4, 'App\\Models\\User', 19),
(4, 'App\\Models\\User', 20),
(4, 'App\\Models\\User', 21),
(4, 'App\\Models\\User', 22),
(4, 'App\\Models\\User', 40),
(4, 'App\\Models\\User', 41),
(4, 'App\\Models\\User', 48),
(4, 'App\\Models\\User', 49),
(4, 'App\\Models\\User', 50),
(5, 'App\\Models\\User', 26),
(5, 'App\\Models\\User', 27);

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
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view users', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(2, 'create users', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(3, 'edit users', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(4, 'delete users', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(5, 'view students', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(6, 'create students', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(7, 'edit students', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(8, 'delete students', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(9, 'view faculty', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(10, 'create faculty', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(11, 'edit faculty', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(12, 'delete faculty', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(13, 'view departments', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(14, 'create departments', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(15, 'edit departments', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(16, 'delete departments', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(17, 'view programs', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(18, 'create programs', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(19, 'edit programs', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(20, 'delete programs', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(21, 'view courses', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(22, 'create courses', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(23, 'edit courses', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(24, 'delete courses', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(25, 'view terms', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(26, 'create terms', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(27, 'edit terms', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(28, 'delete terms', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(29, 'view enrollments', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(30, 'create enrollments', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(31, 'edit enrollments', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(32, 'delete enrollments', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(33, 'view applicants', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(34, 'review applicants', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(35, 'accept applicants', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(36, 'reject applicants', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(37, 'view documents', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(38, 'upload documents', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(39, 'verify documents', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(40, 'delete documents', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(41, 'view grades', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(42, 'enter grades', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(43, 'edit grades', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(44, 'view reports', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(45, 'export reports', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `degree_type` enum('bachelor','master','phd','diploma') NOT NULL,
  `duration_years` int(11) NOT NULL DEFAULT 4,
  `total_credits_required` int(11) NOT NULL,
  `min_gpa` decimal(3,2) NOT NULL DEFAULT 2.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `name`, `code`, `department_id`, `description`, `degree_type`, `duration_years`, `total_credits_required`, `min_gpa`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Bachelor of Science in Computer Science', 'SJU-4815', 1, 'Sint officia illo ea. Molestias sapiente illum temporibus enim animi praesentium aut. Omnis sed sequi iusto magnam consequatur.', 'bachelor', 6, 147, 2.00, 1, '2025-11-09 18:21:51', '2025-11-09 18:21:51', NULL),
(2, 'Doctor of Philosophy in Chemistry', 'YZA-0086', 2, 'Voluptas sed officiis omnis illum exercitationem magnam alias. Omnis aut nisi accusamus vitae consequatur voluptatem eum dolores. Fugiat exercitationem perferendis dolor dicta quasi.', 'diploma', 5, 142, 2.00, 1, '2025-11-09 18:21:51', '2025-11-09 18:21:51', NULL),
(3, 'Bachelor of Arts in Mathematics', 'UPQ-2227', 3, 'Laborum qui ea deserunt vero sed qui necessitatibus. Et corporis dolorum ut eveniet. Ipsum blanditiis minus occaecati rerum reiciendis. Magni soluta fugiat sint asperiores et provident.', 'phd', 3, 124, 2.00, 1, '2025-11-09 18:21:51', '2025-11-09 18:21:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(2, 'admin', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(3, 'faculty', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(4, 'student', 'web', '2025-11-05 17:16:14', '2025-11-05 17:16:14'),
(5, 'registrar', 'web', '2025-11-14 08:05:08', '2025-11-14 08:05:08');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(5, 2),
(5, 3),
(6, 1),
(6, 2),
(7, 1),
(7, 2),
(8, 1),
(8, 2),
(9, 1),
(9, 2),
(10, 1),
(10, 2),
(11, 1),
(11, 2),
(12, 1),
(12, 2),
(13, 1),
(13, 2),
(14, 1),
(15, 1),
(15, 2),
(16, 1),
(17, 1),
(17, 2),
(18, 1),
(19, 1),
(19, 2),
(20, 1),
(21, 1),
(21, 2),
(21, 3),
(21, 4),
(22, 1),
(23, 1),
(23, 2),
(24, 1),
(25, 1),
(25, 2),
(26, 1),
(26, 2),
(27, 1),
(27, 2),
(28, 1),
(29, 1),
(29, 2),
(29, 3),
(29, 4),
(30, 1),
(30, 2),
(30, 4),
(31, 1),
(31, 2),
(32, 1),
(32, 2),
(33, 1),
(33, 2),
(34, 1),
(34, 2),
(35, 1),
(35, 2),
(36, 1),
(36, 2),
(37, 1),
(37, 2),
(38, 1),
(39, 1),
(39, 2),
(40, 1),
(41, 1),
(41, 2),
(41, 3),
(41, 4),
(42, 1),
(42, 3),
(43, 1),
(44, 1),
(44, 2),
(45, 1),
(45, 2);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('dGHV2hBj9lSiM8h5phbGP8fFbC83juEUkif6u4U3', 50, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:146.0) Gecko/20100101 Firefox/146.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiS3pvRVp2TGVuckthc2p6bHZjUmt2TlQ3Q2hJMHFjaWdHdUU2b0ZzZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9zdHVkZW50L2dyYWRlcz90ZXJtX2lkPTEiO3M6NToicm91dGUiO3M6MjA6InN0dWRlbnQuZ3JhZGVzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NTA7fQ==', 1765550774),
('Xw3qNnZ879MorHb4Ad2a4niT3FmBfWJ41lfsh8Cr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVWhwb1k3c29BU2treUx2SXF6N0FsSUh5dUZXMUhRM0ZzU09rUjFRSCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL3N0dWRlbnQvcHJvZmlsZSI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM1OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvc3R1ZGVudC9sb2dpbiI7czo1OiJyb3V0ZSI7czoxMzoic3R1ZGVudC5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765550140),
('ZZU6jPwtzQsJwOWv4T5DCA21dYTIvBdbixogBagN', 23, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNGtFWEhGRTFVcjNxclZBWTA4aW9pNkNZRGh6cjU4Z0RTNDVrbFpvViI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9jb3Vyc2VzL2NyZWF0ZSI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4uY291cnNlcy5jcmVhdGUiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyMzt9', 1765557442);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'string',
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `description`, `created_at`, `updated_at`) VALUES
(1, 'max_credits_per_term', '18', 'integer', 'registration', 'Maximum credit hours a student can register per term', '2025-11-05 17:16:12', '2025-11-05 17:16:12'),
(2, 'min_gpa_for_registration', '2.0', 'float', 'registration', 'Minimum GPA required for course registration', '2025-11-05 17:16:12', '2025-11-05 17:16:12'),
(3, 'admission_gpa_weight', '0.7', 'float', 'admissions', 'Weight of high school GPA in admission ranking (0-1)', '2025-11-05 17:16:12', '2025-11-05 17:16:12'),
(4, 'admission_test_weight', '0.3', 'float', 'admissions', 'Weight of entrance test in admission ranking (0-1)', '2025-11-05 17:16:12', '2025-11-05 17:16:12'),
(5, 'enable_waitlist', 'true', 'boolean', 'registration', 'Enable waitlist feature for full courses', '2025-11-05 17:16:12', '2025-11-05 17:16:12'),
(6, 'max_document_size_mb', '5', 'integer', 'admissions', 'Maximum document upload size in MB', '2025-11-05 17:16:12', '2025-11-05 17:16:12');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `program_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `national_id` varchar(255) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `id_document_path` varchar(255) DEFAULT NULL,
  `emergency_contact_name` varchar(255) DEFAULT NULL,
  `emergency_contact_relationship` varchar(255) DEFAULT NULL,
  `emergency_contact_phone` varchar(255) DEFAULT NULL,
  `emergency_contact_email` varchar(255) DEFAULT NULL,
  `notification_preferences` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`notification_preferences`)),
  `preferred_language` enum('ar','en') NOT NULL DEFAULT 'ar',
  `profile_completed` tinyint(1) NOT NULL DEFAULT 0,
  `profile_completed_at` timestamp NULL DEFAULT NULL,
  `enrollment_date` date NOT NULL,
  `graduation_date` date DEFAULT NULL,
  `expected_graduation_date` date DEFAULT NULL,
  `admission_year` int(11) NOT NULL,
  `current_semester` int(11) NOT NULL DEFAULT 1,
  `admission_term_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('active','graduated','suspended','withdrawn') NOT NULL DEFAULT 'active',
  `academic_standing` enum('deans_list','good_standing','acceptable','probation','suspension') NOT NULL DEFAULT 'good_standing',
  `cumulative_gpa` decimal(3,2) NOT NULL DEFAULT 0.00,
  `total_credits_earned` int(11) NOT NULL DEFAULT 0,
  `total_credits_attempted` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `program_id`, `student_id`, `national_id`, `full_name`, `photo_path`, `id_document_path`, `emergency_contact_name`, `emergency_contact_relationship`, `emergency_contact_phone`, `emergency_contact_email`, `notification_preferences`, `preferred_language`, `profile_completed`, `profile_completed_at`, `enrollment_date`, `graduation_date`, `expected_graduation_date`, `admission_year`, `current_semester`, `admission_term_id`, `status`, `academic_standing`, `cumulative_gpa`, `total_credits_earned`, `total_credits_attempted`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, 1, '20250001', '23411151764', 'Ahmed Osman', 'student-photos/CzBRz6hAM6J82oVPSGCh4GQXssq15kl6ADTv0thI.png', NULL, 'Jedediah Terry DVM', 'friend', '+249963537344', 'mrs.shakira.mccullough01@students.test', '{\"email\":true,\"sms\":false,\"push\":true}', 'en', 0, NULL, '2026-01-14', NULL, '2030-01-31', 2024, 8, 1, 'suspended', 'suspension', 1.90, 58, 67, '2025-11-09 18:23:19', '2025-12-06 18:31:10', NULL),
(2, 4, 2, '20250002', '27379647903', 'Fatima Khalid', NULL, NULL, 'Annalise Greenfelder Sr.', 'sister', '+249928386039', 'ernest.hoppe02@students.test', '{\"email\":true,\"sms\":false,\"push\":false}', 'ar', 1, '2025-10-18 18:23:20', '2026-01-15', NULL, '2030-01-31', 2024, 1, 1, 'active', 'good_standing', 3.69, 24, 42, '2025-11-09 18:23:20', '2025-11-09 18:23:20', NULL),
(3, 5, 2, '20250003', '76208796315', 'Hassan Abdalla', NULL, NULL, 'Ms. Linnie Upton', 'brother', '+249904144554', 'edwina.rowe03@students.test', '{\"email\":true,\"sms\":true,\"push\":true}', 'en', 1, '2025-11-08 18:23:20', '2026-01-11', NULL, '2030-01-31', 2024, 1, 1, 'active', 'deans_list', 3.73, 0, 8, '2025-11-09 18:23:20', '2025-11-09 18:23:20', NULL),
(4, 6, 2, '20250004', '61255194601', 'Mona Ibrahim', NULL, NULL, 'Alexandre Schowalter', 'brother', '+249948201162', 'dr.junius.conn.phd04@students.test', '{\"email\":true,\"sms\":false,\"push\":false}', 'ar', 1, '2025-10-15 18:23:20', '2026-01-18', NULL, '2030-01-31', 2025, 6, 2, 'active', 'good_standing', 3.02, 50, 55, '2025-11-09 18:23:20', '2025-11-09 18:23:20', NULL),
(5, 7, 2, '20250005', '48755633388', 'Osman Elhadi', NULL, NULL, 'Jazmyn Heidenreich', 'brother', '+249994585728', 'laury.klocko.ii05@students.test', '{\"email\":true,\"sms\":false,\"push\":false}', 'ar', 1, '2025-09-24 18:23:20', '2026-01-16', NULL, '2030-01-31', 2024, 2, 3, 'active', 'good_standing', 3.55, 99, 112, '2025-11-09 18:23:20', '2025-11-09 18:23:20', NULL),
(6, 8, 2, '20250006', '64008337576', 'Sara Mohamed', NULL, NULL, 'Dr. Eladio Bins III', 'father', '+249991142549', 'pauline.goldner06@students.test', '{\"email\":true,\"sms\":false,\"push\":false}', 'en', 1, '2025-09-08 18:23:21', '2026-01-17', NULL, '2030-01-31', 2024, 8, 3, 'active', 'probation', 2.19, 42, 54, '2025-11-09 18:23:21', '2025-11-09 18:23:21', NULL),
(7, 9, 1, '20250007', '23660996887', 'Yasir Ali', NULL, NULL, 'Elmer Dickens', 'friend', '+249941856236', 'mack.jerde07@students.test', '{\"email\":true,\"sms\":false,\"push\":false}', 'en', 1, '2025-11-05 18:23:21', '2026-01-12', NULL, '2030-01-31', 2024, 4, 3, 'active', 'acceptable', 2.56, 96, 97, '2025-11-09 18:23:21', '2025-11-09 18:23:21', NULL),
(8, 10, 1, '20250008', '16942646456', 'Rania Hussein', NULL, NULL, 'Wilfred Dibbert', 'father', '+249964780917', 'odie.steuber.v08@students.test', '{\"email\":true,\"sms\":false,\"push\":true}', 'en', 0, NULL, '2026-01-13', NULL, '2030-01-31', 2024, 8, 1, 'active', 'good_standing', 3.57, 68, 84, '2025-11-09 18:23:21', '2025-11-09 18:23:21', NULL),
(9, 11, 1, '20250009', '67975369840', 'Mohamed Taha', NULL, NULL, 'Bertram Rogahn PhD', 'sister', '+249963199665', 'dr.tracy.altenwerth09@students.test', '{\"email\":true,\"sms\":true,\"push\":false}', 'ar', 1, '2025-09-08 18:23:21', '2026-01-09', NULL, '2030-01-31', 2024, 2, 1, 'active', 'good_standing', 3.40, 55, 61, '2025-11-09 18:23:21', '2025-11-09 18:23:21', NULL),
(10, 12, 1, '20250010', '34497963149', 'Alaa Elzubair', NULL, NULL, 'Rebekah Hill', 'friend', '+249931403442', 'iva.wehner10@students.test', '{\"email\":true,\"sms\":false,\"push\":true}', 'ar', 0, NULL, '2026-01-09', NULL, '2030-01-31', 2024, 8, 1, 'active', 'acceptable', 2.52, 87, 103, '2025-11-09 18:23:21', '2025-11-09 18:23:21', NULL),
(11, 13, 3, '20250011', '72766724910', 'Khalid Ahmed', NULL, NULL, 'Robyn Bergnaum', 'brother', '+249921184593', 'dennis.rosenbaum11@students.test', '{\"email\":true,\"sms\":true,\"push\":false}', 'ar', 1, '2025-09-10 18:23:22', '2026-01-16', NULL, '2030-01-31', 2024, 4, 1, 'active', 'acceptable', 2.57, 0, 8, '2025-11-09 18:23:22', '2025-11-09 18:23:22', NULL),
(12, 14, 1, '20250012', '10630054778', 'Laila Hassan', NULL, NULL, 'Ellsworth Robel', 'friend', '+249951141052', 'nels.cormier12@students.test', '{\"email\":true,\"sms\":true,\"push\":false}', 'en', 1, '2025-07-24 18:23:22', '2026-01-10', NULL, '2030-01-31', 2025, 4, 2, 'active', 'suspension', 1.93, 11, 12, '2025-11-09 18:23:22', '2025-11-09 18:23:22', NULL),
(13, 15, 3, '20250013', '71737496694', 'Tariq Mahmoud', NULL, NULL, 'Ursula Cummings', 'sister', '+249981183349', 'ari.howell13@students.test', '{\"email\":true,\"sms\":false,\"push\":true}', 'ar', 1, '2025-07-22 18:23:22', '2026-01-10', NULL, '2030-01-31', 2025, 5, 2, 'active', 'deans_list', 3.86, 100, 114, '2025-11-09 18:23:22', '2025-11-09 18:23:22', NULL),
(14, 16, 1, '20250014', '58931966487', 'Samah Youssef', NULL, NULL, 'Enid Wyman', 'mother', '+249975648805', 'crawford.cummings14@students.test', '{\"email\":true,\"sms\":false,\"push\":false}', 'en', 1, '2025-10-23 18:23:22', '2026-01-13', NULL, '2030-01-31', 2025, 5, 2, 'active', 'acceptable', 2.85, 64, 67, '2025-11-09 18:23:22', '2025-11-09 18:23:22', NULL),
(16, 18, 2, '20250016', '18924658159', 'Dina Elamin', NULL, NULL, 'Alessandro Hoeger Sr.', 'sister', '+249963864956', 'trenton.nader16@students.test', '{\"email\":true,\"sms\":true,\"push\":false}', 'ar', 1, '2025-11-05 18:23:23', '2026-01-14', NULL, '2030-01-31', 2025, 2, 2, 'active', 'good_standing', 3.47, 71, 83, '2025-11-09 18:23:23', '2025-11-09 18:23:23', NULL),
(17, 19, 2, '20250017', '93849691722', 'Yassin Abdelrahman', NULL, NULL, 'Citlalli Steuber III', 'father', '+249919826024', 'sunny.goldner17@students.test', '{\"email\":true,\"sms\":true,\"push\":true}', 'en', 0, NULL, '2026-01-11', NULL, '2030-01-31', 2025, 3, 2, 'active', 'good_standing', 3.00, 119, 124, '2025-11-09 18:23:23', '2025-11-09 18:23:23', NULL),
(18, 20, 2, '20250018', '87843144385', 'Nada Abdelrahim', NULL, NULL, 'Kyla Toy', 'father', '+249914710621', 'prof.donny.lockman.i18@students.test', '{\"email\":true,\"sms\":true,\"push\":false}', 'en', 0, NULL, '2026-01-13', NULL, '2030-01-31', 2024, 5, 1, 'active', 'probation', 2.41, 26, 37, '2025-11-09 18:23:23', '2025-11-09 18:23:23', NULL),
(19, 21, 1, '20250019', '82246044383', 'Ismail Abdelsalam', NULL, NULL, 'Anais Fadel', 'father', '+249918972864', 'laurel.bechtelar.ii19@students.test', '{\"email\":true,\"sms\":false,\"push\":false}', 'ar', 1, '2025-09-30 18:23:23', '2026-01-11', NULL, '2030-01-31', 2024, 5, 1, 'active', 'acceptable', 2.65, 39, 49, '2025-11-09 18:23:23', '2025-11-09 18:23:23', NULL),
(20, 22, 1, '20250020', '71301033162', 'Hiba Adam', NULL, NULL, 'Ms. Ashlee Sanford DDS', 'mother', '+249912115130', 'marlen.auer20@students.test', '{\"email\":true,\"sms\":false,\"push\":false}', 'ar', 1, '2025-10-28 18:23:24', '2026-01-18', NULL, '2030-01-31', 2025, 8, 2, 'active', 'good_standing', 3.46, 82, 98, '2025-11-09 18:23:24', '2025-11-09 18:23:24', NULL),
(21, 48, 3, '2025UP0001', NULL, 'Mogbil Alzain', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ar', 0, NULL, '2025-12-12', NULL, '2028-12-12', 2025, 1, 2, 'active', 'good_standing', 0.00, 0, 0, '2025-12-12 07:20:45', '2025-12-12 07:20:45', NULL),
(22, 49, 3, '2025UP0002', NULL, 'Mogbil Alzain', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ar', 0, NULL, '2025-12-12', NULL, '2028-12-12', 2025, 1, 2, 'active', 'good_standing', 0.00, 0, 0, '2025-12-12 09:24:11', '2025-12-12 09:24:11', NULL),
(23, 50, 3, '2025UP0003', NULL, 'Mogbil Alzain', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'ar', 0, NULL, '2025-12-12', NULL, '2028-12-12', 2025, 1, 2, 'active', 'good_standing', 0.00, 0, 0, '2025-12-12 09:57:24', '2025-12-12 09:57:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_term_records`
--

CREATE TABLE `student_term_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `term_id` bigint(20) UNSIGNED NOT NULL,
  `term_gpa` decimal(3,2) NOT NULL DEFAULT 0.00,
  `cumulative_gpa` decimal(4,2) NOT NULL DEFAULT 0.00,
  `academic_standing` enum('deans_list','good_standing','acceptable','probation','suspension') NOT NULL DEFAULT 'good_standing',
  `enrollment_status` enum('active','withdrawn','completed') NOT NULL DEFAULT 'active',
  `enrollment_date` date DEFAULT NULL,
  `completion_date` date DEFAULT NULL,
  `credits_earned` int(11) NOT NULL DEFAULT 0,
  `credits_attempted` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `terms`
--

CREATE TABLE `terms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` enum('fall','spring','summer') NOT NULL,
  `year` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `registration_start_date` date NOT NULL,
  `registration_end_date` date NOT NULL,
  `add_drop_deadline` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `terms`
--

INSERT INTO `terms` (`id`, `name`, `code`, `type`, `year`, `start_date`, `end_date`, `registration_start_date`, `registration_end_date`, `add_drop_deadline`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Spring 2024', '2024S', 'spring', 2024, '2026-01-09', '2026-05-09', '2025-11-04', '2025-11-24', '2025-11-29', 1, '2025-11-09 18:21:51', '2025-11-09 18:21:51'),
(2, 'Fall 2025', '2025F', 'fall', 2025, '2026-01-09', '2026-05-09', '2025-11-04', '2025-11-24', '2025-11-29', 0, '2025-11-09 18:21:51', '2025-11-09 18:21:51'),
(3, 'Fall 2024', '2024F', 'fall', 2024, '2026-01-09', '2026-04-09', '2025-11-04', '2025-11-24', '2025-11-29', 0, '2025-11-09 18:21:51', '2025-11-09 18:21:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `password_changed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `must_change_password`, `password_changed_at`, `remember_token`, `created_at`, `updated_at`, `address`, `date_of_birth`, `gender`) VALUES
(1, 'Super Admin', 'admin@admission.edu', NULL, '2025-11-05 17:16:15', '$2y$12$SPpZM5I8FfxQzkd2y5h9AudRq1Tx6sgQokLgu3y6KGoeAl2sBkPPO', 0, NULL, NULL, '2025-11-05 17:16:15', '2025-11-05 17:16:15', NULL, NULL, NULL),
(2, 'Administrator', 'admin@example.com', NULL, NULL, '$2y$12$FWaXYp.2vpkzohieBk5T6OcUeHawqVxI2MCeQ6KfekL.utUq1ACpa', 0, NULL, NULL, '2025-11-09 16:51:58', '2025-11-09 16:51:58', NULL, NULL, NULL),
(3, 'Ahmed Osman', 'ahmed.osman01@students.test', '+249904111716', NULL, '$2y$12$Z9bPFa0k0LY9eG2R.MeZTetysXlTHX10uqiafcoGI8QC5.18/YwGG', 0, NULL, NULL, '2025-11-09 18:23:19', '2025-11-09 18:23:19', '8985 Hahn Run Suite 974\nPurdyhaven, CA 66319-9556', '2001-05-26', 'male'),
(4, 'Fatima Khalid', 'fatima.khalid02@students.test', '+249941085503', NULL, '$2y$12$Q99l.L1/VTMyCfFo/UPd9OonTPgyZ14qs7FFP1qesAF7F25FX29Xi', 0, NULL, NULL, '2025-11-09 18:23:20', '2025-11-09 18:23:20', '631 Ayla Meadows\nErnestberg, CT 24601-0199', '2001-10-10', 'female'),
(5, 'Hassan Abdalla', 'hassan.abdalla03@students.test', '+249940119332', NULL, '$2y$12$exZrbM0uYdgV2lyShEJZ.OJAkxuqSaNSj/M22N3dyW7pkMHOs8gHq', 0, NULL, NULL, '2025-11-09 18:23:20', '2025-11-09 18:23:20', '6659 Morton Turnpike Apt. 910\nNorth Mariefurt, HI 85015-2759', '2001-03-21', 'male'),
(6, 'Mona Ibrahim', 'mona.ibrahim04@students.test', '+249951198312', NULL, '$2y$12$ky2c.pVwBNrtOCguj1Es/OHAhrZwPUiOcP2na3dntjvgL/UEDqCMW', 0, NULL, NULL, '2025-11-09 18:23:20', '2025-11-09 18:23:20', '984 Renner Forge\nWaelchifort, SD 28081-0803', '2002-07-31', 'female'),
(7, 'Osman Elhadi', 'osman.elhadi05@students.test', '+249973324475', NULL, '$2y$12$8K..T1HPFGhXOFPVPOywjeh./vcHOl7t/dUTPn3gvvfT3JMesCkYi', 0, NULL, NULL, '2025-11-09 18:23:20', '2025-11-09 18:23:20', '44271 Crist Ridge Suite 201\nGuadalupefort, NM 38772-7706', '2001-08-03', 'male'),
(8, 'Sara Mohamed', 'sara.mohamed06@students.test', '+249938568860', NULL, '$2y$12$T/xP1pdittTbxiJiZtxFbOBkk3KdQRJOwu.RKbd2igYuK39rGYqCC', 0, NULL, NULL, '2025-11-09 18:23:21', '2025-11-09 18:23:21', '96352 Veum Ways\nEast Samanta, HI 49432', '2000-12-20', 'female'),
(9, 'Yasir Ali', 'yasir.ali07@students.test', '+249966767439', NULL, '$2y$12$ByEVfbM/7bqR7MHrViKx4ud3FhxZ.fQCuQW5iJFGCbEZ3BxYyL/re', 0, NULL, NULL, '2025-11-09 18:23:21', '2025-11-09 18:23:21', '7959 Kirlin Rue\nPurdyport, GA 81295-8309', '1998-07-25', 'male'),
(10, 'Rania Hussein', 'rania.hussein08@students.test', '+249948934953', NULL, '$2y$12$fRBv2oD2QzXCIw7XOCHNouponWRCbwuXEOhNn3xWwfd4O9D1CrgCS', 0, NULL, NULL, '2025-11-09 18:23:21', '2025-11-09 18:23:21', '9126 Feeney Isle\nWest August, RI 72266-9913', '2002-06-16', 'female'),
(11, 'Mohamed Taha', 'mohamed.taha09@students.test', '+249907744020', NULL, '$2y$12$br/g84amOqhMnjdAujOTLOTA9EwZ4wZAeE6OIWoUZDmFLdBnh7Syq', 0, NULL, NULL, '2025-11-09 18:23:21', '2025-11-09 18:23:21', '221 Rachel Turnpike\nEast Sheahaven, IN 95135-6980', '2003-08-31', 'male'),
(12, 'Alaa Elzubair', 'alaa.elzubair10@students.test', '+249966815361', NULL, '$2y$12$Ej/OX55CQfIzH/0L.Ha1fudRBrDmaRY9n/2mw8QcVINpyoeGVyk9m', 0, NULL, NULL, '2025-11-09 18:23:21', '2025-11-09 18:23:21', '518 Della Vista Apt. 106\nNolanland, NC 16865', '1999-07-31', 'female'),
(13, 'Khalid Ahmed', 'khalid.ahmed11@students.test', '+249965817667', NULL, '$2y$12$b1iSo.JKxIjzKBxNJlSA1et.ZNx9VjQYAFbvrKBEz6IltcOvfn/9i', 0, NULL, NULL, '2025-11-09 18:23:22', '2025-11-09 18:23:22', '5084 Tyree Gateway Suite 774\nSouth Ross, AL 71326-0319', '2001-02-01', 'male'),
(14, 'Laila Hassan', 'laila.hassan12@students.test', '+249940505320', NULL, '$2y$12$C31M71lz0IohnOOHxQTb9ueh9NC3QZbympiGwQtKe8m6ULWnuCy.K', 0, NULL, NULL, '2025-11-09 18:23:22', '2025-11-09 18:23:22', '5150 Werner Pass Suite 878\nWillmsville, AL 06138', '2001-01-16', 'female'),
(15, 'Tariq Mahmoud', 'tariq.mahmoud13@students.test', '+249961319164', NULL, '$2y$12$GByXVCAzdsKMRmQzLMt6Se6UwU.qXSV8LShqRTITPAiD/rL/8MXve', 0, NULL, NULL, '2025-11-09 18:23:22', '2025-11-09 18:23:22', '972 Armand Well\nJanchester, DC 79446-3082', '2000-02-22', 'male'),
(16, 'Samah Youssef', 'samah.youssef14@students.test', '+249992483697', NULL, '$2y$12$mjftdMbcD3f0YyQHtSP0au./zF2IQCefV146SXc0xvI0UalQYyO66', 0, NULL, NULL, '2025-11-09 18:23:22', '2025-11-09 18:23:22', '799 Wade Crossing Apt. 772\nReesehaven, WV 90902', '1998-01-05', 'female'),
(18, 'Dina Elamin', 'dina.elamin16@students.test', '+249971304945', NULL, '$2y$12$7A2LCHSzgS/UssCbvL1iDe6SP0VhAjxeIB5yGiMWWhMIFgFvyAXFe', 0, NULL, NULL, '2025-11-09 18:23:23', '2025-11-09 18:23:23', '874 Mona Mews Suite 088\nWest Ashly, SC 59271-0301', '2002-01-23', 'female'),
(19, 'Yassin Abdelrahman', 'yassin.abdelrahman17@students.test', '+249900160107', NULL, '$2y$12$8jPEZf46aMVynUEOWZl2hua.le3JPUhXdXaf.U6u23ARoN1d7NR1C', 0, NULL, NULL, '2025-11-09 18:23:23', '2025-11-09 18:23:23', '6402 Kub Rapid Suite 573\nMistymouth, OR 77366', '2003-04-30', 'male'),
(20, 'Nada Abdelrahim', 'nada.abdelrahim18@students.test', '+249947735613', NULL, '$2y$12$tzpE9K3cz3LiTs/.xN2POOgEao9.Hzg29g3LvYFCQOfMj8bQbbHu.', 0, NULL, NULL, '2025-11-09 18:23:23', '2025-11-09 18:23:23', '861 Mertz Centers Suite 020\nEast Westonmouth, CA 79985', '2002-02-08', 'female'),
(21, 'Ismail Abdelsalam', 'ismail.abdelsalam19@students.test', '+249970482305', NULL, '$2y$12$/18Y4fJW.uTpWDLJkaCnOeL48Nn50bebIyWfVaP3uiA7BAA.dboxe', 0, NULL, NULL, '2025-11-09 18:23:23', '2025-11-09 18:23:23', '608 Ara Springs\nLake Christelle, WA 39605-8302', '1998-02-22', 'male'),
(22, 'Hiba Adam', 'hiba.adam20@students.test', '+249976346862', NULL, '$2y$12$kYqgeG1do536.BEpD8V/k.LmSQw0gdr0ZQMqyQ15BAI04gDcUXB32', 0, NULL, NULL, '2025-11-09 18:23:24', '2025-11-09 18:23:24', '128 Will Cliff Suite 761\nNew Buford, SD 04822', '1999-05-12', 'female'),
(23, 'أحمد محمد الإداري', 'admin@alnasr.edu', '+249912345001', NULL, '$2y$12$yRcPB3uC7W4iksajolR9Dey3AI9ZJJlMjyh1f7ETetQfAA5wyIiby', 0, NULL, NULL, '2025-11-14 08:05:11', '2025-11-14 08:05:11', 'الخرطوم، السودان', '1980-05-15', 'male'),
(24, 'فاطمة عبدالله', 'fatima.admin@alnasr.edu', '+249912345002', NULL, '$2y$12$xWvU1QJpu7wfsj1yu3gUdOFBNYPOykcPCrVjmh4ddGU3b3620c4Ji', 0, NULL, NULL, '2025-11-14 08:05:12', '2025-11-14 08:05:12', 'الخرطوم، السودان', '1982-08-20', 'female'),
(25, 'عمر حسن', 'omar.admin@alnasr.edu', '+249912345003', NULL, '$2y$12$M4vYUiznvy/su4h5IYqFk.RANdMZcdCyBQkNJloLDFVhkFZ5oBSJa', 0, NULL, NULL, '2025-11-14 08:05:12', '2025-11-14 08:05:12', 'الخرطوم، السودان', '1978-12-10', 'male'),
(26, 'محمد أحمد المسجل', 'registrar@alnasr.edu', '+249912345010', NULL, '$2y$12$CSDMwMC5GQ3.gs856V2fge4ZbEC/S6E2qrxAvPGOfezbpFbixxeZe', 0, NULL, NULL, '2025-11-14 08:05:13', '2025-11-14 08:05:13', 'الخرطوم، السودان', '1985-03-25', 'male'),
(27, 'سارة إبراهيم', 'sara.registrar@alnasr.edu', '+249912345011', NULL, '$2y$12$DeAEXF7SHmCW9.CAXqaqcuV6H1KDvbQw8OsEsdKxrro5t9YIgj4i6', 0, NULL, NULL, '2025-11-14 08:05:13', '2025-11-14 08:05:13', 'الخرطوم، السودان', '1987-07-18', 'female'),
(28, 'د. خالد عبدالرحمن', 'khalid.faculty@alnasr.edu', '+249912345020', NULL, '$2y$12$8fq6XMcutRqr0CzJlLmcnezEFa9ZPFc.szm0BfnHcPo83QQ8b21Ie', 0, NULL, NULL, '2025-11-14 08:05:13', '2025-11-14 08:05:13', 'الخرطوم، السودان', '1975-06-12', 'male'),
(30, 'د. نورة محمد', 'noura.faculty@alnasr.edu', '+249912345021', NULL, '$2y$12$w8jnPoPLUef.vpOqX9NbluACADp0HPZlqku99Jd1OnhYOmEIPh3I2', 0, NULL, NULL, '2025-11-14 08:06:18', '2025-11-14 08:06:18', 'الخرطوم، السودان', '1980-09-22', 'female'),
(31, 'د. عبدالله حسن', 'abdullah.faculty@alnasr.edu', '+249912345022', NULL, '$2y$12$C8Rif4KazokvtluJv1BzO.W8JwAEj538ExuS05uun75PR/4gXqq2K', 0, NULL, NULL, '2025-11-14 08:06:19', '2025-11-14 08:06:19', 'الخرطوم، السودان', '1983-04-15', 'male'),
(32, 'د. ياسر أحمد', 'yasser.faculty@alnasr.edu', '+249912345023', NULL, '$2y$12$ZH.AwJhzb1mYQeYelXLQaegk8idFXPzYCp0vABbQ2JuQVfv.IfdNy', 0, NULL, NULL, '2025-11-14 08:06:19', '2025-11-14 08:06:19', 'الخرطوم، السودان', '1977-11-08', 'male'),
(33, 'د. ليلى إبراهيم', 'layla.faculty@alnasr.edu', '+249912345024', NULL, '$2y$12$VRK0B40vVI2gs5fPohiLReOelYYYOJnG3uGCKteFD1KQlZ1mRc91q', 0, NULL, NULL, '2025-11-14 08:06:19', '2025-11-14 08:06:19', 'الخرطوم، السودان', '1982-02-28', 'female'),
(34, 'د. طارق محمود', 'tariq.faculty@alnasr.edu', '+249912345025', NULL, '$2y$12$XFLD14D3NCBBrT1pYAxe7.fSydu8BAc1vHvntijZhemAtYPX43vja', 0, NULL, NULL, '2025-11-14 08:06:20', '2025-11-14 08:06:20', 'الخرطوم، السودان', '1979-07-19', 'male'),
(35, 'د. منى عثمان', 'mona.faculty@alnasr.edu', '+249912345026', NULL, '$2y$12$.XHExv20LS7WYfYYY/RBm.YUR.ya9FqesKO2Jt4h9ztz5tLhQPrkS', 0, NULL, NULL, '2025-11-14 08:06:20', '2025-11-14 08:06:20', 'الخرطوم، السودان', '1984-12-05', 'female'),
(36, 'د. حسن علي', 'hassan.faculty@alnasr.edu', '+249912345027', NULL, '$2y$12$agqmXs2wfD8UkwvMrMeGv.zL7CgL1mxgewQX6xT/XlsYopuVYCAPy', 0, NULL, NULL, '2025-11-14 08:06:21', '2025-11-14 08:06:21', 'الخرطوم، السودان', '1976-03-30', 'male'),
(37, 'د. هدى محمد', 'huda.faculty@alnasr.edu', '+249912345028', NULL, '$2y$12$ovD3SEvPoXKD6YAg9/4xpuWQTGY0K3gB6yePr/dFSbof78QeIM.z6', 0, NULL, NULL, '2025-11-14 08:06:21', '2025-11-14 08:06:21', 'الخرطوم، السودان', '1985-08-14', 'female'),
(38, 'أ. سامي عبدالله', 'sami.faculty@alnasr.edu', '+249912345029', NULL, '$2y$12$izbXQ98/kCz8qERo9zr4seDD4iV/Ed7e0d688wvDfgggGRyJTjJHa', 0, NULL, NULL, '2025-11-14 08:06:21', '2025-11-14 08:06:21', 'الخرطوم، السودان', '1988-05-20', 'male'),
(39, 'أ. رنا حسين', 'rana.faculty@alnasr.edu', '+249912345030', NULL, '$2y$12$4v8jwh86.4uG.nMUmCnwAeJV/BwNjEmNBoUqgWN2kZGLzfNLj3aui', 0, NULL, NULL, '2025-11-14 08:06:22', '2025-11-14 08:06:22', 'الخرطوم، السودان', '1990-10-11', 'female'),
(48, 'Mogbil Alzain', 's.mogbil.alzain@alnasr.edu', '0964422005', NULL, '$2y$12$5ZJQSHU1z/.uFTu6YvTISux8loDfu4hqbVVHkSf6fYiApBKn4nKdi', 0, '2025-12-12 08:28:07', NULL, '2025-12-12 07:20:45', '2025-12-12 08:28:07', 'business bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE\r\nbusiness bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE', '2001-06-12', 'male'),
(49, 'Mogbil Alzain', 's.mogbil.alzain.4@alnasr.edu', '0964422005', NULL, '$2y$12$6yEjL3nd1uyURP/jNtdpjuNG71D0XJsB.NyetlO8dAg06h9Sk/OnG', 1, NULL, NULL, '2025-12-12 09:24:11', '2025-12-12 09:24:11', 'business bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE\r\nbusiness bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE', '2001-06-12', 'male'),
(50, 'Mogbil Alzain', 's.mogbil.alzain.5@alnasr.edu', '0964422005', NULL, '$2y$12$LkG9vZvthr7pwpr0m6hhtOVlWrBnHdoRSYyHbbxSYJyvqx1Jzfw7e', 0, '2025-12-12 09:59:20', NULL, '2025-12-12 09:57:24', '2025-12-12 09:59:21', 'business bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE\r\nbusiness bay, tamanni arts tower offices tower, tower no.1112 dubai, UAE', '2001-06-12', 'male');

-- --------------------------------------------------------

--
-- Table structure for table `waitlists`
--

CREATE TABLE `waitlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `course_section_id` bigint(20) UNSIGNED NOT NULL,
  `term_id` bigint(20) UNSIGNED NOT NULL,
  `position` int(11) NOT NULL,
  `status` enum('waiting','enrolled','expired','removed') NOT NULL DEFAULT 'waiting',
  `notified_at` timestamp NULL DEFAULT NULL,
  `enrolled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applicants`
--
ALTER TABLE `applicants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `applicants_email_unique` (`email`),
  ADD UNIQUE KEY `applicants_university_email_unique` (`university_email`),
  ADD KEY `applicants_program_id_foreign` (`program_id`),
  ADD KEY `applicants_term_id_foreign` (`term_id`),
  ADD KEY `applicants_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `applicants_form_template_id_foreign` (`form_template_id`),
  ADD KEY `applicants_user_id_foreign` (`user_id`),
  ADD KEY `applicants_student_id_foreign` (`student_id`),
  ADD KEY `applicants_status_submitted_at_index` (`status`,`submitted_at`);

--
-- Indexes for table `application_drafts`
--
ALTER TABLE `application_drafts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `application_drafts_email_expires_at_index` (`email`,`expires_at`),
  ADD KEY `application_drafts_email_index` (`email`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  ADD KEY `audit_logs_user_id_index` (`user_id`),
  ADD KEY `audit_logs_created_at_index` (`created_at`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_code_unique` (`code`),
  ADD KEY `courses_department_id_foreign` (`department_id`);

--
-- Indexes for table `course_prerequisites`
--
ALTER TABLE `course_prerequisites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_prerequisites_course_id_prerequisite_course_id_unique` (`course_id`,`prerequisite_course_id`),
  ADD KEY `course_prerequisites_prerequisite_course_id_foreign` (`prerequisite_course_id`);

--
-- Indexes for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_sections_course_id_term_id_section_number_unique` (`course_id`,`term_id`,`section_number`),
  ADD KEY `course_sections_term_id_foreign` (`term_id`),
  ADD KEY `course_sections_faculty_id_foreign` (`faculty_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_code_unique` (`code`),
  ADD KEY `departments_head_of_department_id_foreign` (`head_of_department_id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documents_applicant_id_foreign` (`applicant_id`),
  ADD KEY `documents_verified_by_foreign` (`verified_by`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `enrollments_student_id_course_section_id_unique` (`student_id`,`course_section_id`),
  ADD KEY `enrollments_course_section_id_foreign` (`course_section_id`),
  ADD KEY `enrollments_term_id_foreign` (`term_id`),
  ADD KEY `enrollments_override_by_foreign` (`override_by`),
  ADD KEY `enrollments_waitlist_id_foreign` (`waitlist_id`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `faculty_employee_id_unique` (`employee_id`),
  ADD KEY `faculty_user_id_foreign` (`user_id`),
  ADD KEY `faculty_department_id_foreign` (`department_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `form_templates`
--
ALTER TABLE `form_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `form_templates_slug_unique` (`slug`);

--
-- Indexes for table `grade_history`
--
ALTER TABLE `grade_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grade_history_enrollment_id_foreign` (`enrollment_id`),
  ADD KEY `grade_history_entered_by_foreign` (`entered_by`);

--
-- Indexes for table `graduation_applications`
--
ALTER TABLE `graduation_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `graduation_applications_application_number_unique` (`application_number`),
  ADD KEY `graduation_applications_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `graduation_applications_student_id_status_index` (`student_id`,`status`),
  ADD KEY `graduation_applications_application_number_index` (`application_number`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `programs_code_unique` (`code`),
  ADD KEY `programs_department_id_foreign` (`department_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_student_id_unique` (`student_id`),
  ADD UNIQUE KEY `students_national_id_unique` (`national_id`),
  ADD KEY `students_user_id_foreign` (`user_id`),
  ADD KEY `students_program_id_foreign` (`program_id`),
  ADD KEY `students_admission_term_id_foreign` (`admission_term_id`);

--
-- Indexes for table `student_term_records`
--
ALTER TABLE `student_term_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_term_records_student_id_term_id_unique` (`student_id`,`term_id`),
  ADD KEY `student_term_records_term_id_foreign` (`term_id`);

--
-- Indexes for table `terms`
--
ALTER TABLE `terms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `terms_code_unique` (`code`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `waitlists`
--
ALTER TABLE `waitlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `waitlists_student_id_course_section_id_unique` (`student_id`,`course_section_id`),
  ADD KEY `waitlists_term_id_foreign` (`term_id`),
  ADD KEY `waitlists_course_section_id_status_position_index` (`course_section_id`,`status`,`position`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applicants`
--
ALTER TABLE `applicants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `application_drafts`
--
ALTER TABLE `application_drafts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_prerequisites`
--
ALTER TABLE `course_prerequisites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_sections`
--
ALTER TABLE `course_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `form_templates`
--
ALTER TABLE `form_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `grade_history`
--
ALTER TABLE `grade_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `graduation_applications`
--
ALTER TABLE `graduation_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `student_term_records`
--
ALTER TABLE `student_term_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `terms`
--
ALTER TABLE `terms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `waitlists`
--
ALTER TABLE `waitlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applicants`
--
ALTER TABLE `applicants`
  ADD CONSTRAINT `applicants_form_template_id_foreign` FOREIGN KEY (`form_template_id`) REFERENCES `form_templates` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `applicants_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applicants_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `applicants_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `applicants_term_id_foreign` FOREIGN KEY (`term_id`) REFERENCES `terms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applicants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_prerequisites`
--
ALTER TABLE `course_prerequisites`
  ADD CONSTRAINT `course_prerequisites_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_prerequisites_prerequisite_course_id_foreign` FOREIGN KEY (`prerequisite_course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD CONSTRAINT `course_sections_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_sections_faculty_id_foreign` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `course_sections_term_id_foreign` FOREIGN KEY (`term_id`) REFERENCES `terms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_head_of_department_id_foreign` FOREIGN KEY (`head_of_department_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_applicant_id_foreign` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documents_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_course_section_id_foreign` FOREIGN KEY (`course_section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_override_by_foreign` FOREIGN KEY (`override_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `enrollments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_term_id_foreign` FOREIGN KEY (`term_id`) REFERENCES `terms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_waitlist_id_foreign` FOREIGN KEY (`waitlist_id`) REFERENCES `waitlists` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `faculty`
--
ALTER TABLE `faculty`
  ADD CONSTRAINT `faculty_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `faculty_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `grade_history`
--
ALTER TABLE `grade_history`
  ADD CONSTRAINT `grade_history_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grade_history_entered_by_foreign` FOREIGN KEY (`entered_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `graduation_applications`
--
ALTER TABLE `graduation_applications`
  ADD CONSTRAINT `graduation_applications_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `graduation_applications_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programs`
--
ALTER TABLE `programs`
  ADD CONSTRAINT `programs_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_admission_term_id_foreign` FOREIGN KEY (`admission_term_id`) REFERENCES `terms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `students_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_term_records`
--
ALTER TABLE `student_term_records`
  ADD CONSTRAINT `student_term_records_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_term_records_term_id_foreign` FOREIGN KEY (`term_id`) REFERENCES `terms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `waitlists`
--
ALTER TABLE `waitlists`
  ADD CONSTRAINT `waitlists_course_section_id_foreign` FOREIGN KEY (`course_section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `waitlists_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `waitlists_term_id_foreign` FOREIGN KEY (`term_id`) REFERENCES `terms` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
