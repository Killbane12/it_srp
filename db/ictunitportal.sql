-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 02, 2023 at 11:49 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ictunitportal`
--

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `emp_id` varchar(16) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `name_initials` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `emp_designation` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '*Designation undefined*',
  `emp_division` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`emp_id`, `name_initials`, `emp_designation`, `emp_division`) VALUES
('EMP001', 'ABC Rajapakse', 'Cleark', 'Accounts'),
('EMP002', 'DEF Wikramasinghe', 'Secretary', 'Additional Secretary Office'),
('EMP003', 'GHI Kumara', 'Director', 'Admin'),
('EMP004', 'JKL KARIYAWASAM', 'Manager', 'Air Resource Management and National Ozone Unit'),
('EMP005', 'MNO Perera', 'Manager', 'Bio Diversity'),
('EMP006', 'fgh', 'jkl', 'Climate Change');

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `request_item_id` int(11) NOT NULL,
  `item_desc` varchar(256) NOT NULL,
  `current_amount` int(6) NOT NULL,
  `required_amount` int(6) NOT NULL,
  `emp_id` varchar(16) NOT NULL,
  `approved_amount_by_director` int(6) DEFAULT NULL,
  `approved_amount_by_storeOfficer` int(6) DEFAULT NULL,
  `amount_released` int(6) DEFAULT NULL,
  `ledger_pageNo` int(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`request_item_id`, `item_desc`, `current_amount`, `required_amount`, `emp_id`, `approved_amount_by_director`, `approved_amount_by_storeOfficer`, `amount_released`, `ledger_pageNo`) VALUES
(2, 'asdf', 123, 5, 'EMP005', NULL, NULL, NULL, NULL),
(47, 'PC', 3, 4, 'EMP006', NULL, NULL, NULL, NULL),
(48, 'Laptop', 12, 15, 'EMP006', NULL, NULL, NULL, NULL),
(49, 'A4 paper sets', 30, 45, 'EMP006', NULL, NULL, NULL, NULL),
(50, 'Pencils', 22, 25, 'EMP006', NULL, NULL, NULL, NULL),
(51, 'usb sticks', 10, 12, 'EMP006', NULL, NULL, NULL, NULL),
(58, 'a', 1, 2, 'EMP005', NULL, NULL, NULL, NULL),
(59, 'b', 2, 3, 'EMP005', NULL, NULL, NULL, NULL),
(60, 'c', 3, 4, 'EMP005', NULL, NULL, NULL, NULL),
(61, 'd', 4, 5, 'EMP005', NULL, NULL, NULL, NULL),
(62, 'e', 5, 6, 'EMP005', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `repair`
--

CREATE TABLE `repair` (
  `record_id` int(4) UNSIGNED ZEROFILL NOT NULL,
  `device_type` varchar(32) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'Other',
  `serial_no` varchar(32) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `issue` varchar(4096) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `date` date NOT NULL,
  `emp_id` varchar(16) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `request_id` varchar(32) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `approval_div_dir` tinyint(1) DEFAULT NULL,
  `div_dir_approval_date` date DEFAULT NULL,
  `approval_ict_dir` tinyint(1) DEFAULT NULL,
  `ict_dir_approval_date` date DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `completed_date` date DEFAULT NULL,
  `remarks` varchar(1024) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `is_finished` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `repair`
--

INSERT INTO `repair` (`record_id`, `device_type`, `serial_no`, `issue`, `date`, `emp_id`, `request_id`, `approval_div_dir`, `div_dir_approval_date`, `approval_ict_dir`, `ict_dir_approval_date`, `status`, `completed_date`, `remarks`, `is_finished`) VALUES
(0001, 'Laptop', '123456', 'Battery Issue', '2023-09-19', 'EMP001', 'REP21092023-07419', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(0002, 'Printer', '789132', 'Toner not working', '2023-09-19', 'EMP003', 'REP21092023-04229', 1, '2023-10-11', 0, '2023-10-11', NULL, NULL, NULL, NULL),
(0003, 'Scanner', '885369841', 'Won\'t scan', '2023-09-20', 'EMP005', 'REP22092023-05059', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(0004, 'Desktop', '456789', 'Power supply<br/>\nfried', '2023-09-21', 'EMP002', 'REP21092023-05392', 1, '2023-09-22', 1, '2023-09-23', NULL, '2023-10-16', 'hello', 1),
(0005, 'Laptop', '6969420iio2', 'Display damage', '2023-09-22', 'EMP004', 'REP22092023-01612', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(0006, 'Laptop', '00214576523', 'Test issue', '2023-09-27', 'EMP003', 'REP27092023-01922', 1, '2023-10-02', NULL, NULL, NULL, NULL, NULL, NULL),
(0007, 'Scanner', '45678912', 'Test repair 2', '2023-10-02', 'EMP003', 'REP02102023-02262', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(0008, 'Desktop', '00214576523', 'hdjfhsflahs asuiodhg ilh af ahfasdflg kfzsglagsalgasd<br/>\ndfjdfjh<br/>\ndfhjdh<br/>\nasd\nasd', '2023-10-04', 'EMP001', 'REP04102023-01609', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(0009, 'Desktop', '456789', 'Hello<br />\r\nDarkness<br />\r\nMy old friend.<br />\r\nI have come to talk with you agian', '2023-10-05', 'EMP001', 'REP05102023-3785', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `record_id` int(4) UNSIGNED ZEROFILL NOT NULL,
  `service` varchar(4096) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `date` date NOT NULL,
  `emp_id` varchar(16) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `request_id` varchar(32) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `approval_div_dir` tinyint(1) DEFAULT NULL,
  `div_dir_approval_date` date DEFAULT NULL,
  `approval_ict_dir` tinyint(1) DEFAULT NULL,
  `ict_dir_approval_date` date DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `completed_date` date DEFAULT NULL,
  `remarks` varchar(1024) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `is_finished` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`record_id`, `service`, `date`, `emp_id`, `request_id`, `approval_div_dir`, `div_dir_approval_date`, `approval_ict_dir`, `ict_dir_approval_date`, `status`, `completed_date`, `remarks`, `is_finished`) VALUES
(0001, 'Meeting @ 1:30 \r\n2nd floor', '2023-09-21', 'EMP003', 'SVC21092023-03343', 1, '2023-09-22', 1, '2023-09-25', NULL, NULL, NULL, NULL),
(0002, 'Test Service 1', '2023-09-25', 'EMP003', 'SVC25092023-04570', 1, '2023-09-25', NULL, NULL, NULL, NULL, NULL, NULL),
(0003, 'Test service 2\nservice 2', '2023-09-27', 'EMP003', 'SVC27092023-04955', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(0004, 'When i get older, i will be stronger, they call me freedom<br />\nJust like a waving flag<br />\n<br />\nAnd then it goes back<br />\nAnd then it goes back<br />\nAnd then it goes back', '2023-10-05', 'EMP001', 'SVC05102023-00527', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(0005, 'When i get older, i will be stronger, they call me freedom<br>Just like a waving flag<br>And then it goes back<br>And then it goes back<br>And then it goes back', '2023-10-05', 'EMP002', 'SVC05102023-05363', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(0007, 'ගෙදර යමුද?<br />\nබෑ.', '2023-10-19', 'EMP005', 'SVC19102023-4190', NULL, '2023-10-19', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(8) NOT NULL,
  `username` varchar(32) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `role` varchar(32) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `division` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`, `role`, `division`) VALUES
(1, 'Admin1', 'pw', 'admin', ''),
(2, 'John', '0000', 'director', ''),
(3, 'Nikki', '123456', 'director', ''),
(4, 'Cage', 'cage', 'admin', ''),
(7, 'dir1', 'abc', 'director', 'Accounts'),
(8, 'dir2', 'abc', 'director', 'Additional Secretary Office'),
(9, 'dir3', 'abc', 'director', 'Admin'),
(10, 'dir4', 'abc', 'director', 'Air Resource Management and National Ozone Unit'),
(11, 'dir5', 'abc', 'director', 'Bio Diversity'),
(12, 'dir6', 'abc', 'director', 'Climate Change'),
(13, 'dir7', 'abc', 'director', 'Environment Education Training and Special Project'),
(14, 'dir8', 'abc', 'director', 'Environmental Pollution Control and Chemical Management'),
(15, 'dir9', 'abc', 'director', 'Environmental Planning and Economic'),
(16, 'dir10', 'abc', 'director', 'Human Resource Development'),
(17, 'dir11', 'abc', 'director', 'ICT'),
(18, 'dir12', 'abc', 'director', 'Internal Audit'),
(19, 'dir13', 'abc', 'director', 'International Relation'),
(20, 'dir14', 'abc', 'director', 'Investigation'),
(21, 'dir15', 'abc', 'director', 'Legal'),
(22, 'dir16', 'abc', 'director', 'Media'),
(23, 'dir17', 'abc', 'director', 'Ministry Office'),
(24, 'dir18', 'abc', 'director', 'Natural Resource'),
(25, 'dir19', 'abc', 'director', 'Policy Planning'),
(26, 'dir20', 'abc', 'director', 'Secretary Staff');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`emp_id`) USING BTREE;

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`request_item_id`),
  ADD KEY `item_FK_1` (`emp_id`);

--
-- Indexes for table `repair`
--
ALTER TABLE `repair`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `repair_FK_1` (`emp_id`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `service_FK_1` (`emp_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `item`
--
ALTER TABLE `item`
  MODIFY `request_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `repair`
--
ALTER TABLE `repair`
  MODIFY `record_id` int(4) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `record_id` int(4) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `item`
--
ALTER TABLE `item`
  ADD CONSTRAINT `item_FK_1` FOREIGN KEY (`emp_id`) REFERENCES `employee` (`emp_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
