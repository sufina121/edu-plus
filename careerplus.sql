-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Sep 07, 2024 at 05:01 AM
-- Server version: 5.1.36
-- PHP Version: 5.3.0

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `careerplus`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE IF NOT EXISTS `contact` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `senderid` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(60) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `message` varchar(200) NOT NULL,
  `status` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=11 ;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `senderid`, `name`, `email`, `subject`, `message`, `status`) VALUES
(10, 10, 'neraj', 'neraj@gmail.com', 'test', 'nthella', 1),
(9, 11, 'anandhu', 'anandhu@gmail.com', 'reply', 'test', 0),
(8, 11, 'anandhu', 'anandhu@gmail.com', ' nil', 'pop', 1),
(7, 10, 'neraj', 'neraj@gmail.com', ' nil', 'Hai ', 0);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE IF NOT EXISTS `customer` (
  `cid` int(10) NOT NULL AUTO_INCREMENT,
  `loginid` int(10) NOT NULL,
  `name` varchar(80) NOT NULL,
  `email` varchar(25) NOT NULL,
  `address` varchar(300) NOT NULL,
  `phno` bigint(50) NOT NULL,
  `qualification` varchar(20) NOT NULL,
  `proof` varchar(50) NOT NULL,
  PRIMARY KEY (`cid`),
  UNIQUE KEY `loginid` (`loginid`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=18 ;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`cid`, `loginid`, `name`, `email`, `address`, `phno`, `qualification`, `proof`) VALUES
(9, 10, 'Neraj Lal', 'neraj@gmail.com', 'lal bhavan mukkoodu p.o mulavana', 8547470675, '', ''),
(10, 11, 'anandhu', 'anandhu@gmail.com', 'anandhu bhavan kundara p.o Mulavana', 8547470555, 'B.Ed', 'certificate/zz Benefits of GFC-Advanced PRP.png'),
(11, 0, 'Neraj Lal S', 'neraj12@gmail.com', 'lal bhavan Mukkoodu p.o Mulavana', 8547470675, '', ''),
(12, 13, 'Neraj Lal S', 'nerajqww@gmail.com', 'lal bhavan Mukkoodu p.o Mulavana', 8547470675, '', ''),
(13, 14, 'Neraj Lal S', 'ner5654ghaj@gmail.com', 'lal bhavan Mukkoodu p.o Mulavana', 8547470675, '', ''),
(15, 16, 'Jack', 'jack@gmail.com', 'Jack Nivas', 5478965899, 'MCA', 'certificate/zz Benefits of GFC-Advanced PRP.png');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE IF NOT EXISTS `login` (
  `lid` int(10) NOT NULL AUTO_INCREMENT,
  `email` varchar(30) NOT NULL,
  `password` varchar(80) NOT NULL,
  `status` enum('0','1','2','3') NOT NULL,
  `user` varchar(30) NOT NULL,
  `plan_status` int(5) NOT NULL,
  `las_dat` date NOT NULL,
  PRIMARY KEY (`lid`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=19 ;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`lid`, `email`, `password`, `status`, `user`, `plan_status`, `las_dat`) VALUES
(11, 'anandhu@gmail.com', 'Anandhu123@', '1', 'tutor', 0, '0000-00-00'),
(2, 'admin@gmail.com', 'Admin123@', '3', 'admin', 0, '0000-00-00'),
(10, 'neraj@gmail.com', 'Neraj123@', '1', 'user', 1, '2024-08-03'),
(16, 'jack@gmail.com', 'Jack@123', '0', 'tutor', 0, '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `mainpage`
--

CREATE TABLE IF NOT EXISTS `mainpage` (
  `testid` int(10) NOT NULL AUTO_INCREMENT,
  `testname` varchar(20) NOT NULL,
  `dated` varchar(15) NOT NULL,
  `qnno` int(10) NOT NULL,
  PRIMARY KEY (`testid`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=55 ;

--
-- Dumping data for table `mainpage`
--

INSERT INTO `mainpage` (`testid`, `testname`, `dated`, `qnno`) VALUES
(40, 'java', '2023-06-02', 5),
(39, 'python', '2023-06-06', 3),
(38, 'PHP', '2023-06-13', 2);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `senderid` varchar(50) NOT NULL,
  `receiverid` varchar(50) NOT NULL,
  `message` text,
  `time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=104 ;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `senderid`, `receiverid`, `message`, `time`) VALUES
(103, 'neraj@gmail.com', 'anandhu@gmail.com', 'helo', '2024-08-30 06:41:14'),
(102, 'neraj@gmail.com', 'anandhu@gmail.com', 'hii', '2024-08-30 06:41:09'),
(101, 'athul@gmail.com', 'anandhu@gmail.com', 'good', '2024-07-22 15:45:01'),
(97, 'athul@gmail.com', 'anandhu@gmail.com', 'nil', '2024-07-22 15:44:30'),
(100, 'anandhu@gmail.com', 'athul@gmail.com', 'nice', '2024-07-22 15:44:58'),
(99, 'athul@gmail.com', 'anandhu@gmail.com', 'hello', '2024-07-22 15:44:55'),
(98, 'anandhu@gmail.com', 'athul@gmail.com', 'oo', '2024-07-22 15:44:52');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE IF NOT EXISTS `questions` (
  `qid` int(10) NOT NULL AUTO_INCREMENT,
  `testid` int(5) NOT NULL,
  `testname` varchar(25) NOT NULL,
  `q_no` int(5) NOT NULL,
  `question` varchar(75) NOT NULL,
  `optiona` varchar(50) NOT NULL,
  `optionb` varchar(50) NOT NULL,
  `optionc` varchar(50) NOT NULL,
  `optiond` varchar(50) NOT NULL,
  `correctans` varchar(15) NOT NULL,
  PRIMARY KEY (`qid`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=73 ;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`qid`, `testid`, `testname`, `q_no`, `question`, `optiona`, `optionb`, `optionc`, `optiond`, `correctans`) VALUES
(51, 39, 'python', 2, 'for loop in python', 'for(i=0;i=n;i++)', 'for(i=0,i=n,i++)', 'for i in range(0,n)', 'for i in range(0:n)', 'C'),
(50, 39, 'python', 1, 'Father of python', 'jack farnandas', 'Guido van rossu', 'Rasmus Lerdorf', 'Dennis mac alis', 'B'),
(49, 38, 'PHP', 2, 'Father of PHP', 'Dennis Ritche', 'Rasmus Lerdorf', 'Bjarne Stroustr', 'Gosling', 'B'),
(48, 38, 'PHP', 1, 'Full form of php', 'Preprocessor Hyper PHP', 'Programming  Hypertext Preprocessor', 'programming hypertext', 'PHP Hypertext Preprocessor', 'D'),
(52, 39, 'python', 3, 'Is python case sensitive when deal with identifiers', 'yes ', 'No', 'machine depende', 'none of above', 'A'),
(53, 40, 'java', 1, 'Father of java', 'Bjarne', 'Guido Van', 'Gosling', 'Dennis', 'C'),
(54, 40, 'java', 2, 'Number of primitive datatype in java', '7', '5', '10', '8', 'D'),
(55, 40, 'java', 3, 'Arrays in java are', 'object reference', 'object', 'primitive data type', 'none', 'B'),
(56, 40, 'java', 4, 'which is object created with new keyword', 'at run time', 'at compile time', 'depend on code', 'none', 'A'),
(57, 40, 'java', 5, 'compareTo() returns', 'True', 'False', 'integer value', 'none', 'C');

-- --------------------------------------------------------

--
-- Table structure for table `reply`
--

CREATE TABLE IF NOT EXISTS `reply` (
  `author` varchar(10) NOT NULL DEFAULT 'Admin',
  `senderid` varchar(50) NOT NULL,
  `subject` varchar(15) NOT NULL,
  `message` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `reply`
--

INSERT INTO `reply` (`author`, `senderid`, `subject`, `message`) VALUES
('Admin', 'neraj@gmail.com', ' nil', 'pics');

-- --------------------------------------------------------

--
-- Table structure for table `tutor`
--

CREATE TABLE IF NOT EXISTS `tutor` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `tutor_id` int(5) NOT NULL,
  `type` varchar(10) NOT NULL,
  `topic` varchar(40) NOT NULL,
  `file` varchar(40) NOT NULL,
  `view_count` int(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=19 ;

--
-- Dumping data for table `tutor`
--

INSERT INTO `tutor` (`id`, `tutor_id`, `type`, `topic`, `file`, `view_count`) VALUES
(15, 11, 'vedio', 'python', 'vedio/big_buck_bunny_720p_2mb.mp4', 11),
(16, 11, 'pdf', 'Java', 'notes/careerplus_report.pdf', 0),
(17, 11, 'pdf', '.Net', 'notes/careerplus_report.pdf', 0),
(18, 11, 'vedio', 'php', 'vedio/SampleVideo_1280x720_1mb.mp4', 7);

-- --------------------------------------------------------

--
-- Table structure for table `video_views`
--

CREATE TABLE IF NOT EXISTS `video_views` (
  `view_id` int(11) NOT NULL AUTO_INCREMENT,
  `video_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `view_timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`view_id`),
  KEY `video_id` (`video_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `video_views`
--

