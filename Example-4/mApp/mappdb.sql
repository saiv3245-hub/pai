-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 15, 2026 at 07:20 AM
-- Server version: 8.0.17
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mappdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `member_std`
--

CREATE TABLE `member_std` (
  `member_cid` varchar(13) NOT NULL COMMENT 'หมายเลขบัตรประชาชน',
  `member_fname` varchar(30) DEFAULT NULL COMMENT 'ชื่อ',
  `member_lname` varchar(30) DEFAULT NULL COMMENT 'นามสกุล',
  `member_birthday` varchar(15) DEFAULT NULL COMMENT 'วันเดือนปีเกิด',
  `member_age` int(11) DEFAULT NULL COMMENT 'อายุ',
  `member_sex` varchar(1) DEFAULT NULL COMMENT 'เพศ',
  `member_address` varchar(250) DEFAULT NULL COMMENT 'ที่อยู่',
  `member_subdistric` varchar(5) DEFAULT NULL COMMENT 'ตำบล',
  `member_distric` varchar(4) DEFAULT NULL COMMENT 'อำเภอ',
  `member_province` varchar(4) DEFAULT NULL COMMENT 'จังหวัด',
  `member_postcode` varchar(4) DEFAULT NULL COMMENT 'รหัสไปรษณีย์',
  `member_mobile` varchar(20) DEFAULT NULL COMMENT 'เบอร์โทร',
  `member_status` varchar(1) DEFAULT NULL COMMENT 'สถานะ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `member_std`
--

INSERT INTO `member_std` (`member_cid`, `member_fname`, `member_lname`, `member_birthday`, `member_age`, `member_sex`, `member_address`, `member_subdistric`, `member_distric`, `member_province`, `member_postcode`, `member_mobile`, `member_status`) VALUES
('1234567890123', 'ไพศาล', 'สิมาเลาเต่า', '2026-07-07', 1, 'M', 'guygfu', 'sdt2', 'dt1', 'pv2', '7300', '0123456789', 'S'),
('1', '1', '1', '2026-07-07', 1, 'M', '1', 'sdt1', 'dt1', 'pv1', '1', '1', 'S');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
