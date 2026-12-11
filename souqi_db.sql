-- filename: souqi_db.sql
-- author:  Manahil Baig
-- created: 06/12/2026
-- last modified: 11/12/2026
-- description: The database: about, eoi, jobs and user tables with their data.
--              Import this into souqi_db.

-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 03:06 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- Acknowledgement
-- Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
-- and testing of this file. The data was checked by Manahil.
--
-- Database: `souqi_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

DROP TABLE IF EXISTS `about`;
CREATE TABLE `about` (
  `member_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `part1_contribution` text NOT NULL,
  `part2_contribution` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`member_id`, `name`, `student_id`, `part1_contribution`, `part2_contribution`) VALUES
(1, 'Manahil Baig', '106223913', 'Overall branding, website CSS, About page and Jira setup', 'MySQL database setup, PHP database connection, shared header and footer, SQL export, database coordination, dynamic About page and group presentation.'),
(2, 'Hussien Nafee', '106210290', 'Apply page and form', 'Dynamic Jobs page, database search, team filter and salary sorting, homepage conversion and styling, CSS background graphics, and website integration testing.'),
(3, 'Mubashir Khan', '106194640', 'Home page and overall design', 'PHP application form, EOI processing, server-side validation, database insertion, job reference check and shared header and footer integration.'),
(4, 'Minna Albadri', '106195562', 'Jobs page', 'Manager login, authentication, PHP sessions, management dashboard, database queries, CSRF protection and About page styling.'),
(5, 'Abdulrahman Al Shammari', '106240653', 'No confirmed Part 1 contribution.', 'No confirmed Part 2 contribution.');

-- --------------------------------------------------------

--
-- Table structure for table `eoi`
--

DROP TABLE IF EXISTS `eoi`;
CREATE TABLE `eoi` (
  `EOInumber` int(11) NOT NULL,
  `ref` char(5) NOT NULL,
  `firstname` varchar(20) NOT NULL,
  `lastname` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `street` varchar(40) NOT NULL,
  `suburb` varchar(40) NOT NULL,
  `state` varchar(30) NOT NULL,
  `postcode` char(4) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `skills` varchar(255) NOT NULL,
  `otherskills` text DEFAULT NULL,
  `status` enum('New','Current','Final') DEFAULT 'New'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `ref` char(5) NOT NULL,
  `title` varchar(100) NOT NULL,
  `team` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `salary_min` int(11) NOT NULL,
  `salary_max` int(11) NOT NULL,
  `salary_details` varchar(255) NOT NULL,
  `reports_to` varchar(100) NOT NULL,
  `location_type` varchar(100) NOT NULL,
  `responsibilities` text NOT NULL,
  `essential` text NOT NULL,
  `preferable` text NOT NULL,
  `closing_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`ref`, `title`, `team`, `description`, `salary_min`, `salary_max`, `salary_details`, `reports_to`, `location_type`, `responsibilities`, `essential`, `preferable`, `closing_date`) VALUES
('SQF01', 'Front-End Web Developer', 'Engineering', 'Build and improve the pages our customers use every day, from product listings to checkout, with a focus on speed, accessibility and clean code.', 15000, 22000, 'QAR 15,000 to QAR 22,000 per month (tax-free) plus allowances', 'Head of Digital Engineering', 'Doha, Qatar, full-time, hybrid', 'Build and maintain product listing, product detail and checkout pages using semantic HTML5 and CSS3\r\nTurn designers wireframes into responsive pages for mobile, tablet and desktop\r\nMake sure every page meets web accessibility standards (WCAG)\r\nImprove page load speed for product listings and checkout\r\nManage code changes with Git and GitHub and review teammates code\r\nWork with the security team to protect customer details entered in forms', 'Degree in IT or computer science, or equivalent work experience\r\nAt least 2 years of front-end development experience\r\nStrong skills in HTML5, CSS3 and responsive design\r\nExperience using Git for version control in a team', 'Experience working on an e-commerce or online retail website\r\nExperience using Jira in an agile team\r\nAn online portfolio or GitHub profile showing your work', '2027-01-31'),
('SQU02', 'UX/UI Designer', 'Design & UX', 'Shape how customers browse, search and buy on Souqi by researching their needs and designing clear, inclusive shopping journeys.', 14000, 20000, 'QAR 14,000 to QAR 20,000 per month (tax-free) plus allowances', 'Product Design Lead', 'Doha, Qatar, full-time, hybrid', 'Research customer needs through interviews, surveys and usability testing\r\nDesign wireframes and prototypes for browsing, search, cart and checkout\r\nKeep the colours, fonts and components of Souqi design system consistent\r\nCheck that designs meet accessibility standards, including colour contrast\r\nWork with developers so designs are built accurately', 'Degree in design or a related field, or equivalent experience\r\nAt least 2 years designing websites or apps\r\nStrong skills in Figma or a similar design tool\r\nA portfolio showing your design process, not only finished screens', 'Experience designing for e-commerce or online retail\r\nBasic knowledge of HTML and CSS\r\nExperience designing for culturally and linguistically diverse customers', '2027-01-31');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$AaoOWFgp1eacDx1vmhy1cOcJ2WWjQa4z91Q8uvIH6k5emINgE.FYe');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `eoi`
--
ALTER TABLE `eoi`
  ADD PRIMARY KEY (`EOInumber`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`ref`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `eoi`
--
ALTER TABLE `eoi`
  MODIFY `EOInumber` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
