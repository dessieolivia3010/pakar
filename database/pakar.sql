-- Database dump for SMP Negeri 1 Palmatak SPK IQ (MySQL)
CREATE DATABASE IF NOT EXISTS `smp1_palmatak` DEFAULT CHARACTER SET utf8mb4;
USE `smp1_palmatak`;

CREATE TABLE `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(200),
  `email` varchar(200),
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admins` (username,password,full_name,email,created_at) VALUES
('admin', MD5('admin123'), 'Administrator', 'admin@example.com', NOW());

CREATE TABLE `students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nisn` varchar(50) NOT NULL,
  `name` varchar(250) NOT NULL,
  `gender` varchar(5),
  `dob` date,
  `address` text,
  `school` varchar(250),
  `average` float DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `iq_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nisn` varchar(50) NOT NULL,
  `score` float DEFAULT 0,
  `test_date` date,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `ds_rules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `min_iq` float DEFAULT 0,
  `max_iq` float DEFAULT 999,
  `min_avg` float DEFAULT 0,
  `max_avg` float DEFAULT 100,
  `conclusion` varchar(50),
  `belief` float DEFAULT 0.5,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO ds_rules (min_iq,max_iq,min_avg,max_avg,conclusion,belief,created_at) VALUES
(120,999,85,100,'accepted',0.9,NOW()),
(100,119,75,100,'accepted',0.7,NOW()),
(0,99,0,74,'rejected',0.8,NOW());

CREATE TABLE `results` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nisn` varchar(50) NOT NULL,
  `belief` float DEFAULT 0,
  `accepted` tinyint(1) DEFAULT 0,
  `raw` text,
  `status` varchar(20),
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO students (nisn,name,gender,dob,address,school,average,created_at) VALUES
('1234567890','Budi Santoso','L','2010-05-10','Jl. Merpati','SD Negeri 1',88.5,NOW());
INSERT INTO iq_data (nisn,score,test_date,created_at) VALUES ('1234567890',125,'2025-09-01',NOW());
