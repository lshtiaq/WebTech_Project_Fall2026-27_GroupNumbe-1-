-- ============================================================
-- AIUB Placement Hub - Final Project Database Schema
-- Web Technologies (Fall 2026-27) - Group 1
--
-- Database : placement_hub
-- Used by  : Final Term/student  (Student Portal)
--            Final Term/alumni   (Alumni Portal)
--
-- Import with phpMyAdmin or:
--   mysql -u root < "Final Term/database/placement_hub.sql"
-- ============================================================

CREATE DATABASE IF NOT EXISTS `placement_hub`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `placement_hub`;

-- ------------------------------------------------------------
-- Student accounts (Student Portal)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` varchar(12) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `department` varchar(20) DEFAULT NULL,
  `cgpa` decimal(3,2) DEFAULT NULL,
  `graduation_yr` smallint(5) DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `bio` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_student_id` (`student_id`),
  UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Alumni accounts (Alumni Portal)
-- Also shown in the Student Portal's "Alumni List".
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `alumni_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `birth_date` date NOT NULL,
  `alumni_id` varchar(20) NOT NULL,
  `department` varchar(50) NOT NULL,
  `degree` varchar(100) NOT NULL,
  `graduation_year` smallint(6) NOT NULL,
  `cgpa` decimal(3,2) DEFAULT NULL,
  `employment_status` varchar(40) NOT NULL,
  `job_title` varchar(100) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `industry` varchar(80) DEFAULT NULL,
  `location` varchar(120) DEFAULT NULL,
  `professional_bio` text DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_alumni_email` (`email`),
  UNIQUE KEY `uq_alumni_id` (`alumni_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Jobs posted by employed alumni.
-- Approved jobs are visible to students and alumni.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `posted_by_alumni_id` int(11) NOT NULL,
  `company_name` varchar(150) NOT NULL,
  `company_short_code` varchar(10) DEFAULT 'JOB',
  `company_logo_class` varchar(40) DEFAULT 'company-logo--abc',
  `company_logo_path` varchar(255) DEFAULT NULL,
  `company_website` varchar(255) DEFAULT NULL,
  `company_email` varchar(150) DEFAULT NULL,
  `company_address` varchar(200) DEFAULT NULL,
  `industry` varchar(80) DEFAULT NULL,
  `job_title` varchar(150) NOT NULL,
  `job_category` varchar(80) DEFAULT NULL,
  `job_type` varchar(50) NOT NULL,
  `work_location` varchar(120) NOT NULL,
  `work_mode` varchar(40) DEFAULT 'On-site',
  `vacancies` int(11) NOT NULL DEFAULT 1,
  `salary_range` varchar(100) DEFAULT NULL,
  `experience_level` varchar(60) DEFAULT NULL,
  `application_deadline` date NOT NULL,
  `job_description` text NOT NULL,
  `responsibilities` text DEFAULT NULL,
  `educational_requirements` text DEFAULT NULL,
  `required_skills` varchar(255) DEFAULT NULL,
  `additional_requirements` text DEFAULT NULL,
  `application_email` varchar(150) DEFAULT NULL,
  `cv_submission_option` varchar(50) DEFAULT 'Portal upload',
  `external_application_url` varchar(255) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Approved',
  `posted_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_jobs_alumni` (`posted_by_alumni_id`),
  CONSTRAINT `fk_jobs_alumni` FOREIGN KEY (`posted_by_alumni_id`) REFERENCES `alumni_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Job applications.
-- Student applications set student_user_id (alumni_user_id = NULL).
-- Alumni applications set alumni_user_id (student_user_id = NULL).
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `job_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `job_id` int(11) NOT NULL,
  `alumni_user_id` int(11) DEFAULT NULL,
  `student_user_id` int(11) DEFAULT NULL,
  `applicant_name` varchar(100) NOT NULL,
  `applied_position` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `cv_path` varchar(255) DEFAULT NULL,
  `cover_letter` text DEFAULT NULL,
  `portfolio_url` varchar(255) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Under Review',
  `applied_at` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_app_job` (`job_id`),
  KEY `idx_app_alumni` (`alumni_user_id`),
  KEY `idx_app_student` (`student_user_id`),
  CONSTRAINT `fk_app_alumni` FOREIGN KEY (`alumni_user_id`) REFERENCES `alumni_users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_app_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_app_student` FOREIGN KEY (`student_user_id`) REFERENCES `students` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Featured companies shown in the Alumni Portal (Companies page).
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `companies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `short_code` varchar(10) NOT NULL,
  `logo_class` varchar(40) DEFAULT 'company-logo--abc',
  `tagline` varchar(200) DEFAULT NULL,
  `industry` varchar(80) DEFAULT NULL,
  `location` varchar(120) DEFAULT NULL,
  `employee_count` varchar(50) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Per-alumni notifications shown on the dashboard and
-- Notifications page of the Alumni Portal.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `alumni_user_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `badge_label` varchar(50) DEFAULT 'Today',
  `badge_class` varchar(50) DEFAULT 'badge--approved',
  `time_label` varchar(50) DEFAULT 'Just now',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_notifications_alumni` (`alumni_user_id`),
  CONSTRAINT `fk_notifications_alumni` FOREIGN KEY (`alumni_user_id`) REFERENCES `alumni_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Default companies for the Companies page (safe to re-run).
-- ------------------------------------------------------------
INSERT IGNORE INTO `companies`
  (`id`, `name`, `short_code`, `logo_class`, `tagline`, `industry`, `location`, `employee_count`, `tags`, `website`, `email`)
VALUES
  (1, 'ABC Technologies', 'ABC', 'company-logo--abc', 'Software & Digital Solutions', 'Software & IT', 'Dhaka', '150+ employees', 'Software, Product, Cloud', NULL, NULL),
  (2, 'XYZ Solutions', 'XYZ', 'company-logo--xyz', 'Web & Application Development', 'Web & App Development', 'Remote', '90+ employees', 'Frontend, Backend, DevOps', NULL, NULL),
  (3, 'NextGen Software', 'NG', 'company-logo--nextgen', 'Design-led Product Studio', 'Design & Product', 'Chattogram', '70+ employees', 'UX, UI, Research', NULL, NULL),
  (4, 'TechNova Ltd.', 'TN', 'company-logo--technova', 'Technology & Innovation', 'Data & AI', 'Dhaka', '200+ employees', 'Data, AI, Analytics', NULL, NULL);
