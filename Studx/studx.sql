-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 02, 2025 at 04:58 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `studx`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `statut` enum('admin','employe') NOT NULL DEFAULT 'employe',
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `mdp` varchar(252) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `statut`, `nom`, `prenom`, `email`, `mdp`, `created_at`, `updated_at`) VALUES
(2, 'admin', 'Ndiaye', 'Mansour Djamil', 'mansourdjamil14@gmail.com', '$2y$10$vOKBfwBQlbs/IgGFG1clXOpNVcnRebwwuG.nEbsEApPSO7mrH8dbi', '2025-02-15 22:19:26', '2025-02-15 22:19:26');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `comment_id` int NOT NULL AUTO_INCREMENT,
  `media_id` int NOT NULL,
  `user_id` int NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`comment_id`),
  KEY `media_id` (`media_id`),
  KEY `user_id` (`user_id`),
  KEY `idx_media_id` (`media_id`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `episodes`
--

DROP TABLE IF EXISTS `episodes`;
CREATE TABLE IF NOT EXISTS `episodes` (
  `episode_id` int NOT NULL AUTO_INCREMENT,
  `season_id` int NOT NULL,
  `episode_number` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `duration` time NOT NULL,
  `release_date` date DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`episode_id`),
  KEY `season_id` (`season_id`),
  KEY `idx_season_id` (`season_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `episodes`
--

INSERT INTO `episodes` (`episode_id`, `season_id`, `episode_number`, `title`, `description`, `duration`, `release_date`, `video_url`) VALUES
(1, 1, 1, 'The test', 'uuuuuuuuu', '00:50:00', '2016-11-04', 'https://studx.fr/wp-content/uploads/2025/01/video-output-68B5D8C0-991E-41BA-B0D1-B1A6EAF29DC4.mp4'),
(2, 1, 2, 'The Coronation', 'The pressure of becoming Queen on Elizabeth and her new responsibilities.', '00:50:00', '2016-11-11', 'https://studx.fr/wp-content/uploads/2025/01/video-output-68B5D8C0-991E-41BA-B0D1-B1A6EAF29DC4.mp4'),
(3, 1, 3, 'The First Years', 'Elizabeth struggles with the growing pains of monarchy.', '00:50:00', '2016-11-18', 'https://studx.fr/wp-content/uploads/2025/01/video-output-68B5D8C0-991E-41BA-B0D1-B1A6EAF29DC4.mp4'),
(4, 1, 4, 'Crisis Point', 'The Queen must make hard decisions when the monarchy is questioned.', '00:50:00', '2016-11-25', 'https://studx.fr/wp-content/uploads/2025/01/video-output-22452024-CBC7-4370-BDC7-884274629358.mp4'),
(5, 1, 5, 'The Political Divide', 'Elizabeth deals with political crises threatening her reign.', '00:50:00', '2016-12-02', 'https://studx.fr/wp-content/uploads/2025/01/video-output-22452024-CBC7-4370-BDC7-884274629358.mp4'),
(6, 2, 1, 'New Challenges', 'Elizabeth faces new political challenges.', '00:50:00', '2017-12-08', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4'),
(7, 2, 2, 'Family Tensions', 'Internal family tensions affect the monarchy.', '00:50:00', '2017-12-15', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
CREATE TABLE IF NOT EXISTS `favorites` (
  `favorite_id` int NOT NULL AUTO_INCREMENT,
  `profile_id` int NOT NULL,
  `media_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`favorite_id`),
  KEY `profile_id` (`profile_id`),
  KEY `media_id` (`media_id`),
  KEY `idx_profile_id` (`profile_id`),
  KEY `idx_media_id` (`media_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

DROP TABLE IF EXISTS `genres`;
CREATE TABLE IF NOT EXISTS `genres` (
  `genre_id` int NOT NULL AUTO_INCREMENT,
  `genre_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`genre_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`genre_id`, `genre_name`, `created_at`) VALUES
(1, 'Action', '2024-12-30 10:11:51'),
(2, 'Drama', '2024-12-30 10:11:51'),
(3, 'Comedy', '2024-12-30 10:11:51'),
(4, 'Education', '2024-12-30 10:11:51'),
(5, 'Religious', '2024-12-30 10:11:51'),
(6, 'Horror', '2024-12-30 10:11:51'),
(7, 'Science Fiction', '2024-12-30 10:11:51'),
(8, 'Fantasy', '2024-12-30 10:11:51'),
(9, 'Documentary', '2024-12-30 10:11:51'),
(10, 'Anime', '2025-02-15 19:55:12');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

DROP TABLE IF EXISTS `likes`;
CREATE TABLE IF NOT EXISTS `likes` (
  `like_id` int NOT NULL AUTO_INCREMENT,
  `profile_id` int NOT NULL,
  `media_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`like_id`),
  KEY `profile_id` (`profile_id`),
  KEY `media_id` (`media_id`),
  KEY `idx_profile_id` (`profile_id`),
  KEY `idx_media_id` (`media_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`like_id`, `profile_id`, `media_id`, `created_at`) VALUES
(5, 158, 1, '2025-04-02 16:16:06');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
CREATE TABLE IF NOT EXISTS `media` (
  `media_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `production` varchar(255) NOT NULL,
  `director` varchar(255) NOT NULL,
  `release_date` date DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `age_limit` int DEFAULT NULL,
  `num_views` int DEFAULT '0',
  `category_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `movie_slider_tagline` varchar(255) DEFAULT NULL,
  `select_quality` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT '1080p',
  `imdb_score` decimal(3,1) DEFAULT NULL,
  `movie_range` int DEFAULT NULL,
  `language` varchar(50) DEFAULT 'English',
  `primary_image_url` varchar(255) DEFAULT NULL,
  `primary_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`media_id`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`media_id`, `title`, `description`, `subtitle`, `production`, `director`, `release_date`, `visible`, `age_limit`, `num_views`, `category_id`, `created_at`, `updated_at`, `movie_slider_tagline`, `select_quality`, `imdb_score`, `movie_range`, `language`, `primary_image_url`, `primary_url`) VALUES
(1, 'Inception', 'A mind-bending thriller about dreams within dreams.', NULL, 'Warner Bros.', 'Christopher Nolan', '2010-07-16', 1, 13, 0, 1, '2024-12-27 15:48:45', '2025-04-02 16:35:49', NULL, '1080p', NULL, NULL, 'English', 'https://posterspy.com/wp-content/uploads/2020/11/92756ED7-ABFF-4D1C-A627-05C517B343C8-1500x2250.jpeg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-22452024-CBC7-4370-BDC7-884274629358.mp4'),
(2, 'Stranger Things', 'A group of kids uncover supernatural secrets in a small town.', NULL, 'Netflix', 'The Duffer Brothers', '2016-07-15', 1, 16, 0, 2, '2024-12-27 15:48:45', '2025-04-02 16:40:03', NULL, '1080p', NULL, NULL, 'English', 'https://i.pinimg.com/736x/10/8c/27/108c27bd6c658f35abf3f0c4aea01387.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4'),
(3, 'The Joe Rogan Experience', 'A podcast where Joe Rogan interviews celebrities, experts, and more.', NULL, 'Spotify', 'Joe Rogan', '2009-12-24', 1, NULL, 0, 3, '2024-12-27 15:48:45', '2025-04-02 16:38:27', NULL, '1080p', NULL, NULL, 'English', 'https://tse1.mm.bing.net/th?id=OIP.PYIMS_ilcx5ROzMSJboubwHaHa&rs=1&pid=ImgDetMain', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4'),
(4, 'The Dark Knight', 'Batman faces his most dangerous adversary yet, the Joker.', NULL, 'Warner Bros.', 'Christopher Nolan', '2008-07-18', 1, 13, 0, 1, '2025-01-11 14:03:37', '2025-04-02 16:37:23', 'The Dark Knight Rises', '1080p', 9.0, NULL, 'English', 'https://image.tmdb.org/t/p/original/2Ka2nOtSlwuFlsHtrtfHKMIjldC.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-22452024-CBC7-4370-BDC7-884274629358.mp4'),
(5, 'Avengers: Endgame', 'The Avengers attempt to reverse the damage caused by Thanos in the previous movie.', '', 'Marvel Studios', 'Anthony Russo, Joe Russo', '2019-04-26', 1, 13, 0, 1, '2025-01-11 14:03:37', '2025-04-02 16:40:47', '', '', 8.4, 0, 'English', 'https://cdn.cdon.com/media-dynamic/images/product/movie/dvd/image1/avengers_endgame_sefi-47496385-.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4'),
(6, 'The Matrix', 'A hacker learns that the world is a simulated reality controlled by machines.', NULL, 'Warner Bros.', 'Lana Wachowski, Lilly Wachowski', '1999-03-31', 1, 16, 0, 1, '2025-01-11 14:03:37', '2025-04-02 16:43:14', 'The Truth Awaits', '1080p', 8.7, NULL, 'English', 'https://image.tmdb.org/t/p/original/sRaupdJawe6UTS0t77vwJoLjd7h.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-CB6F7C0E-6CA5-451C-BEE0-9E151EBF7C19.mp4'),
(7, 'Titanic', 'A love story unfolds aboard the doomed RMS Titanic.', NULL, 'Paramount Pictures', 'James Cameron', '1997-12-19', 1, 12, 0, 1, '2025-01-11 14:03:37', '2025-04-02 16:44:32', 'Love Knows No Boundaries', '1080p', 7.8, NULL, 'English', 'https://images2.alphacoders.com/616/616490.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4'),
(9, 'The Joe Rogan Experience', 'A podcast where Joe Rogan interviews celebrities, experts, and more.', NULL, 'Spotify', 'Joe Rogan', '2009-12-24', 1, NULL, 0, 3, '2025-01-11 14:04:07', '2025-01-11 16:40:42', NULL, '1080p', NULL, NULL, 'English', 'https://image.tmdb.org/t/p/original/kY2c7wKgOfQjvbqe7yVzLTYkxJO.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4'),
(10, 'Serial', 'A true crime podcast exploring real-life investigations in a documentary format.', NULL, 'This American Life', 'Sarah Koenig', '2014-10-03', 1, NULL, 0, 3, '2025-01-11 14:04:07', '2025-04-02 16:46:53', NULL, '1080p', NULL, NULL, 'English', 'https://i.pinimg.com/736x/88/11/50/881150462f1c9a53902d145274ed6462.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4'),
(11, 'TED Talks Daily', 'Inspiring and thought-provoking talks from leading thinkers around the world.', NULL, 'TED', 'Various', '2006-06-27', 1, NULL, 0, 3, '2025-01-11 14:04:07', '2025-04-02 16:48:03', NULL, '1080p', NULL, NULL, 'English', 'https://blog.ted.com/wp-content/uploads/sites/2/2020/04/ttd_social_elise-hu_1024x512_v1.png?resize=150', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4'),
(12, 'My Favorite Murder', 'A podcast where hosts discuss murder cases, both solved and unsolved.', NULL, 'Exactly Right', 'Karen Kilgariff, Georgia Hardstark', '2016-01-01', 1, NULL, 0, 3, '2025-01-11 14:04:07', '2025-04-02 16:49:16', NULL, '1080p', NULL, NULL, 'English', 'https://i.ytimg.com/vi/P0bU6pKrHg8/maxresdefault.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4'),
(13, 'The Daily', 'A daily news podcast by The New York Times covering current events and analysis.', NULL, 'The New York Times', 'Michael Barbaro', '2017-01-01', 1, NULL, 0, 3, '2025-01-11 14:04:07', '2025-04-02 16:51:07', NULL, '1080p', NULL, NULL, 'English', 'https://th.bing.com/th/id/R.2a32a611b0233a928c3702e97a8aa8bd?rik=tgH78xD4kx%2bLvg&pid=ImgRaw&r=0', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4'),
(15, 'Breaking Bad', 'A high school chemistry teacher turned meth manufacturer fights for survival.', '', 'AMC', 'Vince Gilligan', '2008-01-20', 1, 18, 0, 2, '2025-01-11 14:36:43', '2025-04-02 16:52:35', '', '', 0.0, 0, 'francais', 'https://wallpaperaccess.com/full/9224123.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-CB6F7C0E-6CA5-451C-BEE0-9E151EBF7C19.mp4'),
(16, 'The Witcher', 'A monster hunter struggles to find his place in a medieval-inspired world.', NULL, 'Netflix', 'Lauren Schmidt Hissrich', '2019-12-20', 1, 16, 0, 2, '2025-01-11 14:36:43', '2025-04-02 16:53:20', NULL, '1080p', NULL, 0, 'English', 'https://static1.colliderimages.com/wordpress/wp-content/uploads/2023/06/the-witcher-netflix-poster.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-68B5D8C0-991E-41BA-B0D1-B1A6EAF29DC4.mp4'),
(17, 'Friends', 'Six friends navigate life and love in New York City.', NULL, 'NBC', 'David Crane, Marta Kauffman', '1994-09-22', 1, 12, 0, 2, '2025-01-11 14:36:43', '2025-04-02 16:54:39', NULL, '1080p', NULL, NULL, 'English', 'https://shahiddrama.com/wp-content/uploads/2023/04/Friends.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4'),
(18, 'The Mandalorian', 'A lone bounty hunter embarks on a mission to protect a mysterious child.', NULL, 'Disney+', 'Jon Favreau', '2019-11-12', 1, 12, 0, 2, '2025-01-11 14:36:43', '2025-04-02 16:55:46', NULL, '1080p', NULL, NULL, 'English', 'https://image.tmdb.org/t/p/original/yZ7FW3k0npN1rqz7rSb1gq5AjtN.jpg', 'https://studx.fr/wp-content/uploads/2025/01/video-output-D6D5E037-593D-4262-B844-3B8876C4046C.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `media_categories`
--

DROP TABLE IF EXISTS `media_categories`;
CREATE TABLE IF NOT EXISTS `media_categories` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'film',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `media_categories`
--

INSERT INTO `media_categories` (`category_id`, `category_name`, `created_at`) VALUES
(1, 'film', '2024-12-27 15:48:44'),
(2, 'serie', '2024-12-27 15:48:44'),
(3, 'podcast', '2024-12-27 15:48:44');

-- --------------------------------------------------------

--
-- Table structure for table `media_genres`
--

DROP TABLE IF EXISTS `media_genres`;
CREATE TABLE IF NOT EXISTS `media_genres` (
  `media_id` int NOT NULL,
  `genre_id` int NOT NULL,
  PRIMARY KEY (`media_id`,`genre_id`),
  KEY `genre_id` (`genre_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `media_genres`
--

INSERT INTO `media_genres` (`media_id`, `genre_id`) VALUES
(1, 1),
(4, 1),
(2, 2),
(7, 2),
(4, 3),
(7, 3),
(3, 4),
(6, 4),
(7, 6),
(1, 7),
(4, 7),
(6, 7),
(2, 8),
(3, 9),
(6, 9);

-- --------------------------------------------------------

--
-- Table structure for table `media_logs`
--

DROP TABLE IF EXISTS `media_logs`;
CREATE TABLE IF NOT EXISTS `media_logs` (
  `log_id` int NOT NULL AUTO_INCREMENT,
  `media_id` int NOT NULL,
  `action` enum('create','update','delete') NOT NULL,
  `action_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `old_data` text,
  `new_data` text,
  `user_id` int DEFAULT NULL,
  PRIMARY KEY (`log_id`),
  KEY `media_id` (`media_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

DROP TABLE IF EXISTS `profiles`;
CREATE TABLE IF NOT EXISTS `profiles` (
  `profile_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `profile_name` varchar(50) NOT NULL,
  `kids` tinyint(1) DEFAULT '0',
  `connected` tinyint(1) DEFAULT '0',
  `profile_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'assets/images/profiles/profil_default.jpg',
  PRIMARY KEY (`profile_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=161 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`profile_id`, `user_id`, `profile_name`, `kids`, `connected`, `profile_image`) VALUES
(153, 13, 'Kids', 1, 0, 'assets/images/profiles/profil_default.jpg'),
(154, 13, 'Profile 1', 0, 0, 'assets/images/profiles/profil_default.jpg'),
(155, 13, 'Profile 2', 0, 0, 'assets/images/profiles/profil_default.jpg'),
(156, 13, 'Profile 3', 0, 0, 'assets/images/profiles/profil_default.jpg'),
(157, 14, 'Kids', 1, 0, 'assets/images/profiles/profil_default.jpg'),
(158, 14, 'Profile 1', 0, 0, 'assets/images/profiles/profil_default.jpg'),
(159, 14, 'Profile 2', 0, 0, 'assets/images/profiles/profil_default.jpg'),
(160, 14, 'Profile 3', 0, 0, 'assets/images/profiles/profil_default.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `seasons`
--

DROP TABLE IF EXISTS `seasons`;
CREATE TABLE IF NOT EXISTS `seasons` (
  `season_id` int NOT NULL AUTO_INCREMENT,
  `media_id` int NOT NULL,
  `season_number` int NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `release_date` date DEFAULT NULL,
  PRIMARY KEY (`season_id`),
  KEY `media_id` (`media_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `seasons`
--

INSERT INTO `seasons` (`season_id`, `media_id`, `season_number`, `title`, `description`, `release_date`) VALUES
(1, 14, 1, 'Season 1', 'The beginning of the Crown and Elizabeth II’s reign.', '2016-11-04'),
(2, 14, 2, 'Season 2', 'The continuation of Elizabeth’s reign and political challenges.', '2017-12-08');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','employee','client') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'test@gmail.com', '$2y$10$WgoSXxu7fLM78ilBht1dGOYSmSPH7w0E1/dgJxFzAJdZiz.0iPDai', 'client', '2025-01-05 14:00:29', '2025-01-11 14:51:28'),
(8, 'mansourdjamil14@gmail.com', '$2y$10$Y8oLcU.1HiK61lVmfOOIt.8aP/kkjzID.9FljWRKystwCCb3i9v6u', 'client', '2025-01-13 17:50:22', '2025-01-13 17:50:22'),
(9, 'mansourdjamil@gmail.com', '$2y$10$PdM2yGVHK2HUS3sgsBILWutd1cgY1pJe8K0sK1AH2cN7Cap06Q4cm', 'client', '2025-01-13 19:09:07', '2025-01-13 19:09:07'),
(10, 'admin@admin.ad', '$2y$10$wFgY8Hq7Tkr9GvStXxg0COuq1sCrf4hKMgA8GEkh1iXAOVXPfArSy', 'client', '2025-01-14 07:37:56', '2025-01-15 09:42:21'),
(11, 'mansourdjamil1@gmail.com', '$2y$10$3Zgjg9DtldqvI/0SLO1axOvqeuPr4IUEpx1klD/Poqy/daE5Zygni', 'client', '2025-01-14 12:03:50', '2025-01-14 12:03:50'),
(12, 'andreaorl@gmail.com', '$2y$10$/EGcKH9GlSl2YJ.9pXoBROKCu4q/20YbLW9V/oemDatQQvzG0/MhS', 'client', '2025-03-23 01:01:50', '2025-03-23 01:01:50'),
(13, 'jane@gmail.com', '$2y$10$7zBZ2pXYiOpfGUdmAiLcAOzSLec09BNp/u5y1ZyfDjGE8zyjyaQ2e', 'client', '2025-03-24 20:00:58', '2025-03-24 20:00:58'),
(14, 'eitchiri@gmail.com', '$2y$10$X9d41Pt26zVaulZi8CEoRuf5izXPtFvNGfEZm.BPMrgAnrR1kv0IC', 'client', '2025-04-02 16:10:34', '2025-04-02 16:10:34');

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles_choices`
--

DROP TABLE IF EXISTS `user_profiles_choices`;
CREATE TABLE IF NOT EXISTS `user_profiles_choices` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `profile_name` varchar(255) NOT NULL,
  `kids` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `fk_user_profiles_choices_users` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_profiles_choices`
--

INSERT INTO `user_profiles_choices` (`id`, `user_id`, `profile_name`, `kids`) VALUES
(1, 1, 'Mon Profil Perso', 0),
(2, 1, 'Profil Famille', 0),
(3, 1, 'Profil Enfant', 1);

-- --------------------------------------------------------

--
-- Table structure for table `watchlist`
--

DROP TABLE IF EXISTS `watchlist`;
CREATE TABLE IF NOT EXISTS `watchlist` (
  `watchlist_id` int NOT NULL AUTO_INCREMENT,
  `profile_id` int NOT NULL,
  `media_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`watchlist_id`),
  KEY `profile_id` (`profile_id`),
  KEY `media_id` (`media_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `watchlist`
--

INSERT INTO `watchlist` (`watchlist_id`, `profile_id`, `media_id`, `created_at`) VALUES
(14, 158, 1, '2025-04-02 16:16:04');

-- --------------------------------------------------------

--
-- Table structure for table `wp_users`
--

DROP TABLE IF EXISTS `wp_users`;
CREATE TABLE IF NOT EXISTS `wp_users` (
  `ID` bigint UNSIGNED NOT NULL,
  `user_login` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_pass` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_nicename` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_url` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_registered` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `user_activation_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `user_status` int NOT NULL DEFAULT '0',
  `display_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

--
-- Dumping data for table `wp_users`
--

INSERT INTO `wp_users` (`ID`, `user_login`, `user_pass`, `user_nicename`, `user_email`, `user_url`, `user_registered`, `user_activation_key`, `user_status`, `display_name`) VALUES
(1, 'Lesprofstudio@gmail.com', '$P$BkYYxKHFslVn4jX3eU7PexF7xJf6Nl0', 'lesprofstudiogmail-com', 'lesprofstudio@gmail.com', 'https://studx.fr', '2024-08-03 16:08:41', '', 10, 'Lesprofstudio@gmail.com'),
(2, 'Nibel', '$P$BdEz5qlvhK.Q8YplVeXC6L4ZJOH0tp/', 'nibel', 'nibel.madrassah@gmail.com', '', '2024-09-16 15:40:40', '', 0, 'Nibel'),
(3, 'JKIFOUCHE', '$P$BsAZw.9VxHNo7nLCyL9tw9z40SvUK20', 'jkifouche', 'kifouche_jam@live.fr', '', '2024-09-18 12:44:20', '', 0, 'JKIFOUCHE'),
(4, 'Sanaa', '$P$BopiE8fQ1QyLVgsskPCD7HwZqrYZvT0', 'sanaa', 'sanaa-amj@hotmail.fr', '', '2024-09-19 21:17:00', '', 0, 'Sanaa'),
(5, 'BilalFAE', '$P$B.XGYPZCbuPBh9jmyexot1zBXzP3TX.', 'bilalfae', 'serv2000pro@hotmail.com', '', '2024-09-22 20:47:46', '', 0, 'Bilal Adélaïde'),
(7, 'samia technique', '$P$BsYXbx92MqfbTeMww45cfzI0MDTTNo0', 'samia-technique', 'service.technique@studx.fr', '', '2024-09-26 05:44:12', '', 10, 'Samia technique'),
(8, 'GASMI', '$P$BP30waJV4VOC6mfV..Yc7S0F5wRZ8b.', 'gasmi', 'saf_gas@yahoo.fr', '', '2024-09-26 14:50:55', '', 0, 'GASMI'),
(9, 'firdawsnour', '$P$B04VtvYzelsSDF/7uJlIxl9XUI/1As/', 'firdawsnour', 'contact.firdawsnour@gmail.com', '', '2024-10-14 20:19:11', '1728937151:$P$Bt9KDEnQSjFI3tIOn9/jQniOTFiY6E/', 0, 'Firdaws Nour'),
(10, 'islammag', '$P$Bk.Ol4ZJxu6ujswbVNH6fCikgZlcPJ/', 'islammag', 'mehdifelixx@gmail.com', '', '2024-10-14 20:23:53', '1728937433:$P$Bn8m30z.H8cpMNEhAVdE4K5XdhcaPF0', 0, 'Mehdi Islammag'),
(11, 'dalilalassouaoui', '$P$B0ne/0Y4J2NXLP8VENyEj15DU8ldOI/', 'dalilalassouaoui', 'dlassouaoui83@gmail.com', '', '2024-10-14 20:27:07', '1728937627:$P$B6m0aFvGjl7GFEyfhRYB2f.GCKpIlN0', 0, 'Dalila Lassouaoui'),
(12, 'mehdiomra', '$P$BYohQvydCcTqXMw6BPZHecIvZEeAxb.', 'mehdiomra', 'mehdi.omraa@gmail.com', '', '2024-10-14 20:29:48', '1728937788:$P$B7.54YDA0tSEabuME9v8bypNAqDxOz1', 0, 'Mehdi Omra'),
(13, 'elprofesor', '$P$BMBv8Ay9M9JwtMf8qJKPGOsLrmoWZE1', 'elprofesor', 'muslimyacine@gmail.com', '', '2024-10-14 20:32:02', '1728937922:$P$BH/94ddxulJ7tzHHiBJyfROi83ISSA0', 0, 'Yacine El Profesor'),
(14, 'naderabouanas', '$P$BNDSSKaYWIABrtfeUxM2NdYqmTDy0U.', 'naderabouanas', 'abou.anas@dourous.net', '', '2024-10-14 20:33:36', '', 0, 'Nader Abou Anas'),
(26, 'Issmahane.D', '$P$BtnrIavw7SlJIpe7vz/kSMraBXnQJM1', 'issmahane-d', 'djaider.issmahane@gmail.com', '', '2024-12-03 20:38:49', '', 0, 'Issmahane'),
(27, 'Jibril.G', '$P$BcJFAE6fYC5KMAcmOwnMaNY8.J0HeE0', 'jibril-g', 'ghouljebril@gmail.com', '', '2024-12-03 20:40:47', '', 0, 'Jibril'),
(28, 'Sarah.A', '$P$BT7WeRV8e0cWA.ynhxw4R/bCfPAkVl.', 'sarah-a', 'Azdirsarah@gmail.com', '', '2024-12-03 20:42:14', '1733258534:$P$Bnr4FkuH7QKbmsAsabQkGLeGv1PZ3U/', 0, 'Sarah'),
(29, 'Adem.N', '$P$BUoW888jmfIka.Cffe1Sm.HFJwYaXY.', 'adem-n', 'adam.nouinou@gmail.com', '', '2024-12-03 20:46:20', '1733258780:$P$B5e.fWT1zqECgYq0xEVmuWaJ17/J1N/', 0, 'Adem'),
(31, 'Houssam.A', '$P$BROuAbnPiBCoEXKTKbLlILg.kdit.l1', 'houssam-a', 'abdoussihoussam@gmail.com', '', '2024-12-03 20:49:19', '', 0, 'Houssam'),
(32, 'Hassan.D', '$P$BOsQWkY8kJI7rtQ8UrjGI/6bYZ55fj0', 'hassan-d', 'elhassandiallo19@gmail.com', '', '2024-12-03 20:51:22', '1733259083:$P$B8WdFI80FJzRacSaGDzip7uw9uFn4U1', 0, 'Hassan'),
(33, 'Aicha.T', '$P$Bb7nZ3RWIyBu.Aulg2uhGWV99aEXHB1', 'aicha-t', 'tifrinek@hotmail.com', '', '2024-12-03 20:53:36', '1733259216:$P$BcMupcRYp5Cq1c5DzDPBGR0dVGvQUg0', 0, 'Aicha'),
(34, 'Baya.M', '$P$Bq9MlAPyekJ1FHLUeXEdO99/d6e6ml.', 'baya-m', 'bayamassamba@yahoo.fr', '', '2024-12-03 20:57:34', '', 0, 'Baya'),
(35, 'Omael93', '$P$BCt3HO2ENaj6wrkioXuikND/P8ob.//', 'omael93', 'h.oma78973@gmail.com', '', '2024-12-12 03:15:21', '', 0, 'Omael93'),
(36, 'Menel', '$P$BDsYaiRgUWdQ3FA7m1qrhCUxK5t6C81', 'menel', 'menel.bengaoua@gmail.com', '', '2024-12-16 05:27:02', '1734326823:$P$Bu3sRHI8S6kgVX1a71OIALjZGOSnRe0', 0, 'Menel Bengaoua'),
(37, 'Asma', '$P$BYxvAsfq0veXxbF33flNoizub59QS..', 'asma', 'asma290@hotmail.com', '', '2024-12-16 22:32:35', '', 0, 'Asma'),
(38, 'Sima', '$P$BXB6FlgM9gJvGk5fu7LXWI46aBK1UK.', 'sima', 'sanya06@outlook.be', '', '2024-12-16 22:46:09', '', 0, 'Sima'),
(39, 'Mima786', '$P$B/1/Iba0rOncsmnmVyM2z4ny7VIRzu0', 'mima786', 'naimah974@hotmail.com', '', '2024-12-18 07:17:21', '', 0, 'Mima786'),
(46, 'ouahlimasamia@gmail.com', '$P$BWX5RonuUACqORfGMNHx/FCxj/Fl0o0', 'ouahlimasamiagmail-com', 'ouahlimasamia@gmail.com', '', '2024-12-19 11:32:04', '', 0, 'ouahlimasamia@gmail.com'),
(47, 'ofaweb', '$P$Brd9vXcw2J1DFR1BWYi0gE83amHTcC/', 'ofaweb', 'contact@ofaweb.fr', '', '2024-12-19 19:03:43', '', 0, 'ofaweb'),
(51, 'kitcha', '$P$BJQ2Tr7zBBNJeHgeNuTWVJsGq42miP1', 'kitcha', 'imaneraoui1991@gmail.com', '', '2024-12-24 23:07:39', '', 0, 'kitcha'),
(52, 'TINUV2A', '$P$BQDkawtQOW6MHK1oJcuEH1nvDb7gPW1', 'tinuv2a', 'stromboni.pascal@gmail.com', '', '2024-12-25 21:19:25', '', 0, 'TINUV2A'),
(53, 'merabet.imen771@gmail.com', '$P$B3o8GEeh9RMy.S2CHRYvWNAMUdSTfz0', 'merabet-imen771gmail-com', 'merabet.imen771@gmail.com', '', '2024-12-26 01:17:12', '', 0, 'merabet.imen771@gmail.com'),
(54, 'drisse', '$P$BTYrtrE60kckU/jAHPD3hTmaw5OM311', 'drisse', 'dguerouache@gmail.com', '', '2024-12-26 13:02:39', '', 0, 'drisse'),
(55, 'imane', '$P$Bs382y9R9xM9vy1yRzaHVis4EfM73E0', 'imane', 'izis62@hotmail.com', '', '2024-12-28 07:58:14', '', 0, 'imane'),
(56, 'mansourdjamil', '$P$BsILLcAZ1j.UpfGUGFHbxZ8CJ0iwjQ0', 'mansourdjamil', 'mansourdjamil14@gmail.com', '', '2025-01-05 14:08:02', '', 0, 'mansourdjamil');

--
-- Triggers `wp_users`
--
DROP TRIGGER IF EXISTS `after_user_insert`;
DELIMITER $$
CREATE TRIGGER `after_user_insert` AFTER INSERT ON `wp_users` FOR EACH ROW BEGIN
    -- Insérer 3 profils standards
    INSERT INTO profiles (user_id, profile_name, kids, connected, profile_image) 
    VALUES 
        (NEW.ID, CONCAT(NEW.display_name, ' Profile 1'), 0, 0, 'assets/images/profiles/profil_default.jpg'),
        (NEW.ID, CONCAT(NEW.display_name, ' Profile 2'), 0, 0, 'assets/images/profiles/profil_default.jpg'),
        (NEW.ID, CONCAT(NEW.display_name, ' Profile 3'), 0, 0, 'assets/images/profiles/profil_default.jpg');

    -- Insérer le profil Kids
    INSERT INTO profiles (user_id, profile_name, kids, connected, profile_image) 
    VALUES 
        (NEW.ID, CONCAT(NEW.display_name, ' Kids'), 1, 0, 'assets/images/profiles/profil_default_kids.jpg');
END
$$
DELIMITER ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`profile_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`media_id`) REFERENCES `media` (`media_id`) ON DELETE CASCADE;

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`profile_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`media_id`) REFERENCES `media` (`media_id`) ON DELETE CASCADE;

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `media_categories` (`category_id`) ON DELETE SET NULL;

--
-- Constraints for table `media_genres`
--
ALTER TABLE `media_genres`
  ADD CONSTRAINT `media_genres_ibfk_1` FOREIGN KEY (`media_id`) REFERENCES `media` (`media_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `media_genres_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`genre_id`) ON DELETE CASCADE;

--
-- Constraints for table `media_logs`
--
ALTER TABLE `media_logs`
  ADD CONSTRAINT `media_logs_ibfk_1` FOREIGN KEY (`media_id`) REFERENCES `media` (`media_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `media_logs_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `fk_profiles_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD CONSTRAINT `watchlist_ibfk_1` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`profile_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `watchlist_ibfk_2` FOREIGN KEY (`media_id`) REFERENCES `media` (`media_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
