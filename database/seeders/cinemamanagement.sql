-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20260225.3766910a80
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 06, 2026 at 08:48 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cinemamanagement`
--

-- --------------------------------------------------------

--
-- Table structure for table `actors`
--

CREATE TABLE `actors` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `portrait_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `actors`
--

INSERT INTO `actors` (`id`, `name`, `portrait_url`) VALUES
(1, 'Võ Tấn Phát', '/assets/images/actors/vo-tan-phat.jpg'),
(2, 'Thanh Thủy', '/assets/images/actors/thanh-thuy.jpg'),
(3, 'Ốc Thanh Vân', '/assets/images/actors/oc-thanh-van.jpg'),
(4, 'Trần Ngọc Vàng', '/assets/images/actors/tran-ngoc-vang.jpg'),
(5, 'Huỳnh Kiến An', '/assets/images/actors/huynh-kien-an.jpg'),
(6, 'Timothée Chalamet', '/assets/images/actors/timothee-chalamet.jpg'),
(7, 'Olivia Colman', '/assets/images/actors/olivia-colman.jpg'),
(8, 'Hugh Grant', '/assets/images/actors/hugh-grant.jpg'),
(9, 'Emma Stone', '/assets/images/actors/emma-stone.jpg'),
(10, 'Mark Ruffalo', '/assets/images/actors/mark-ruffalo.jpg'),
(11, 'Willem Dafoe', '/assets/images/actors/willem-dafoe.jpg'),
(12, 'Leonardo DiCaprio', '/assets/images/actors/leonardo-dicaprio.jpg'),
(13, 'Robert De Niro', '/assets/images/actors/robert-de-niro.jpg'),
(14, 'Lily Gladstone', '/assets/images/actors/lily-gladstone.jpg'),
(15, 'Sam Worthington', '/assets/images/actors/sam-worthington.jpg'),
(16, 'Zoe Saldana', '/assets/images/actors/zoe-saldana.jpg'),
(17, 'Sigourney Weaver', '/assets/images/actors/sigourney-weaver.jpg'),
(18, 'Keanu Reeves', '/assets/images/actors/keanu-reeves.jpg'),
(19, 'Donnie Yen', '/assets/images/actors/donnie-yen.jpg'),
(20, 'Bill Skarsgård', '/assets/images/actors/bill-skarsgard.jpg'),
(21, 'Margot Robbie', '/assets/images/actors/margot-robbie.jpg'),
(22, 'Ryan Gosling', '/assets/images/actors/ryan-gosling.jpg'),
(23, 'America Ferrera', '/assets/images/actors/america-ferrera.jpg'),
(24, 'Robert Pattinson', '/assets/images/actors/robert-pattinson.jpg'),
(25, 'Zoë Kravitz', '/assets/images/actors/zoe-kravitz.jpg'),
(26, 'Paul Dano', '/assets/images/actors/paul-dano.jpg'),
(27, 'Ralph Fiennes', '/assets/images/actors/ralph-fiennes.jpg'),
(28, 'Anya Taylor-Joy', '/assets/images/actors/anya-taylor-joy.jpg'),
(29, 'Nicholas Hoult', '/assets/images/actors/nicholas-hoult.jpg'),
(30, 'Jack Black', '/assets/images/actors/jack-black.jpg'),
(31, 'Jason Momoa', '/assets/images/actors/jason-momoa.jpg'),
(32, 'Emma Myers', '/assets/images/actors/emma-myers.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `branch_id` bigint UNSIGNED NOT NULL,
  `clock_in` datetime NOT NULL,
  `clock_out` datetime DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cinema_branches`
--

CREATE TABLE `cinema_branches` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_revenue` bigint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cinema_branches`
--

INSERT INTO `cinema_branches` (`id`, `name`, `slug`, `address`, `total_revenue`, `created_at`, `updated_at`) VALUES
(1, 'Lycoria Landmark 81', 'landmark-81', '720A Điện Biên Phủ, P.22, Bình Thạnh, TP.HCM', 0, '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(2, 'Lycoria Vincom Center', 'vincom-center', '72 Lê Thánh Tôn, Bến Nghé, Quận 1, TP.HCM', 0, '2026-05-01 20:32:34', '2026-05-01 20:32:34');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `category_id` tinyint UNSIGNED NOT NULL,
  `branch_id` bigint UNSIGNED DEFAULT NULL,
  `sender_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('unread','read','resolved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unread',
  `handled_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_categories`
--

CREATE TABLE `contact_categories` (
  `id` tinyint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `daily_revenue`
--

CREATE TABLE `daily_revenue` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` bigint UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `total_revenue` bigint UNSIGNED NOT NULL DEFAULT '0',
  `invoice_count` int UNSIGNED NOT NULL DEFAULT '0',
  `ticket_count` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `id` tinyint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name`, `slug`) VALUES
(1, 'Hành động', 'hanh-dong'),
(2, 'Kinh dị', 'kinh-di'),
(3, 'Hài hước', 'hai-huoc'),
(4, 'Tâm lý', 'tam-ly'),
(5, 'Lãng mạn', 'lang-man'),
(6, 'Khoa học viễn tưởng', 'khoa-hoc-vien-tuong'),
(7, 'Phiêu lưu', 'phieu-luu'),
(8, 'Hoạt hình', 'hoat-hinh'),
(9, 'Tội phạm', 'toi-pham'),
(10, 'Kinh điển', 'kinh-dien'),
(11, 'Tâm linh', 'tam-linh'),
(12, 'Gia đình', 'gia-dinh');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `staff_id` bigint UNSIGNED DEFAULT NULL,
  `voucher_id` bigint UNSIGNED DEFAULT NULL,
  `branch_id` bigint UNSIGNED DEFAULT NULL,
  `sub_total` int UNSIGNED NOT NULL,
  `voucher_discount` int UNSIGNED NOT NULL DEFAULT '0',
  `grand_total` int UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_details`
--

CREATE TABLE `invoice_details` (
  `id` bigint UNSIGNED NOT NULL,
  `invoice_id` bigint UNSIGNED NOT NULL,
  `ticket_seat_id` bigint UNSIGNED DEFAULT NULL,
  `service_id` bigint UNSIGNED DEFAULT NULL,
  `quantity` smallint UNSIGNED NOT NULL DEFAULT '1',
  `unit_price` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_galleries`
--

CREATE TABLE `media_galleries` (
  `id` bigint UNSIGNED NOT NULL,
  `movie_id` bigint UNSIGNED NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `memberships`
--

CREATE TABLE `memberships` (
  `id` tinyint UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `min_points` int UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `memberships`
--

INSERT INTO `memberships` (`id`, `name`, `min_points`) VALUES
(1, 'Bronze', 0),
(2, 'Silver', 500),
(3, 'Gold', 2000);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_04_23_105136_create_roles_table', 1),
(2, '2026_04_23_105146_create_memberships_table', 1),
(3, '2026_04_23_105200_create_genres_table', 1),
(4, '2026_04_23_105207_create_actors_table', 1),
(5, '2026_04_23_105214_create_seat_types_table', 1),
(6, '2026_04_23_105219_create_seat_tiers_table', 1),
(7, '2026_04_23_105225_create_services_table', 1),
(8, '2026_04_23_105231_create_vouchers_table', 1),
(9, '2026_04_23_105237_create_contact_categories_table', 1),
(10, '2026_04_23_105318_create_cinema_branches_table', 1),
(11, '2026_04_23_105327_create_moviess_table', 1),
(12, '2026_04_23_105333_create_users_table', 1),
(13, '2026_04_23_105340_create_screening_rooms_table', 1),
(14, '2026_04_23_105346_create_movie_genre_table', 1),
(15, '2026_04_23_105353_create_movie_actor_table', 1),
(16, '2026_04_23_105403_create_media_galleries_table', 1),
(17, '2026_04_23_105410_create_seats_table', 1),
(18, '2026_04_23_105417_create_showtimes_table', 1),
(19, '2026_04_23_105424_create_surcharges_table', 1),
(20, '2026_04_23_105430_create_work_schedules_table', 1),
(21, '2026_04_23_105438_create_contacts_table', 1),
(22, '2026_04_23_105444_create_daily_revenue_table', 1),
(23, '2026_04_23_105452_create_attendances_table', 1),
(24, '2026_04_23_105501_create_ticket_seats_table', 1),
(25, '2026_04_23_105508_create_work_shifts_table', 1),
(26, '2026_04_23_105515_create_invoices_table', 1),
(27, '2026_04_23_105520_create_invoice_details_table', 1),
(28, '2026_04_23_105527_create_transactions_table', 1),
(29, '2026_04_23_105534_create_voucher_usage_history_table', 1),
(30, '2026_04_23_105543_create_sessions_table', 1),
(31, '2026_04_23_105549_create_cache_table', 1),
(32, '2026_04_23_105554_create_cache_locks_table', 1),
(33, '2026_04_25_000000_migrate_to_ticket_seats', 1),
(34, '2026_04_25_120000_add_service_columns', 1);

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `release_date` date DEFAULT NULL,
  `status` enum('coming_soon','now_showing','ended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'coming_soon',
  `duration` smallint UNSIGNED DEFAULT NULL,
  `rating_age` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `score` decimal(3,1) DEFAULT NULL,
  `vote_count` int UNSIGNED NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `language` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `director` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `poster_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trailer_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `backdrop_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `original_title`, `slug`, `release_date`, `status`, `duration`, `rating_age`, `score`, `vote_count`, `description`, `language`, `country`, `director`, `poster_url`, `trailer_url`, `backdrop_url`, `created_at`, `updated_at`) VALUES
(1, 'Dune: Part Two', 'Dune: Part Two', 'dune-part-two', '2024-03-01', 'now_showing', 166, 'T13', 8.5, 284000, 'Paul Atreides liên minh với người Fremen để tiến hành cuộc chiến trả thù chống lại những kẻ đã tiêu diệt gia đình anh.', 'Tiếng Anh', 'Mỹ', 'Denis Villeneuve', '/assets/images/movies/posters/dune-part-two-poster.jpg', 'https://www.youtube.com/embed/Way9nt4_4SE', '/assets/images/movies/backdrops/dune-part-two-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(2, 'Oppenheimer', 'Oppenheimer', 'oppenheimer', '2023-07-21', 'now_showing', 180, 'T16', 8.9, 512000, 'Câu chuyện về J. Robert Oppenheimer — cha đẻ của bom nguyên tử và Dự án Manhattan.', 'Tiếng Anh', 'Mỹ', 'Christopher Nolan', '/assets/images/movies/posters/oppenheimer-poster.jpg', 'https://www.youtube.com/watch?v=uYPbbksJxIg', '/assets/images/movies/backdrops/oppenheimer-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(3, 'Deadpool & Wolverine', 'Deadpool & Wolverine', 'deadpool-wolverine', '2024-07-26', 'now_showing', 127, 'T16', 7.8, 198000, 'Deadpool và Wolverine hợp tác trong một nhiệm vụ bất khả thi để cứu vũ trụ Marvel.', 'Tiếng Anh', 'Mỹ', 'Shawn Levy', '/assets/images/movies/posters/deadpool-wolverine-poster.jpg', 'https://www.youtube.com/watch?v=kNYALIuFMhg', '/assets/images/movies/backdrops/deadpool-wolverine-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(4, 'Inside Out 2', 'Inside Out 2', 'inside-out-2', '2024-06-14', 'now_showing', 100, 'P', 7.9, 321000, 'Riley bước vào tuổi thiếu niên với những cảm xúc hoàn toàn mới.', 'Tiếng Anh', 'Mỹ', 'Kelsey Mann', '/assets/images/movies/posters/inside-out-2-poster.jpg', 'https://www.youtube.com/watch?v=LEjhY15eCx0', '/assets/images/movies/backdrops/inside-out-2-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(5, 'Alien: Romulus', 'Alien: Romulus', 'alien-romulus', '2024-08-16', 'now_showing', 119, 'T18', 7.3, 156000, 'Nhóm thực dân trẻ đối mặt với sinh vật ngoài hành tinh nguy hiểm trên một trạm không gian bỏ hoang.', 'Tiếng Anh', 'Mỹ', 'Fede Álvarez', '/assets/images/movies/posters/alien-romulus-poster.jpg', 'https://www.youtube.com/watch?v=YohjJjIWRlM', '/assets/images/movies/backdrops/alien-romulus-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(6, 'Interstellar', 'Interstellar', 'interstellar', '2014-11-07', 'now_showing', 169, 'P', 8.6, 2100000, 'Một nhóm phi hành gia du hành qua lỗ sâu đục để tìm hành tinh mới có thể cứu nhân loại.', 'Tiếng Anh', 'Mỹ', 'Christopher Nolan', '/assets/images/movies/posters/interstellar-poster.jpg', 'https://www.youtube.com/watch?v=zSWdZVtXT7E', '/assets/images/movies/backdrops/interstellar-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(7, 'The Dark Knight', 'The Dark Knight', 'the-dark-knight', '2008-07-18', 'now_showing', 152, 'T13', 9.0, 2700000, 'Batman đối đầu với Joker — tên tội phạm hỗn loạn đang đẩy Gotham vào bờ vực diệt vong.', 'Tiếng Anh', 'Mỹ', 'Christopher Nolan', '/assets/images/movies/posters/the-dark-knight-poster.jpg', 'https://www.youtube.com/watch?v=EXeTwQWrcwY', '/assets/images/movies/backdrops/the-dark-knight-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(8, 'Inception', 'Inception', 'inception', '2010-07-16', 'now_showing', 148, 'T13', 8.8, 2300000, 'Một tên trộm chuyên đánh cắp bí mật từ tâm trí người khác trong giấc mơ nhận nhiệm vụ nguy hiểm nhất cuộc đời.', 'Tiếng Anh', 'Mỹ', 'Christopher Nolan', '/assets/images/movies/posters/inception-poster.jpg', 'https://www.youtube.com/watch?v=YoHD9XEInc0', '/assets/images/movies/backdrops/inception-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(9, 'Avengers: Endgame', 'Avengers: Endgame', 'avengers-endgame', '2019-04-26', 'now_showing', 181, 'T13', 8.4, 1200000, 'Các Avengers còn sống tập hợp để đảo ngược hành động của Thanos và khôi phục vũ trụ.', 'Tiếng Anh', 'Mỹ', 'Anthony & Joe Russo', '/assets/images/movies/posters/avengers-endgame-poster.jpg', 'https://www.youtube.com/watch?v=TcMBFSGVi1c', '/assets/images/movies/backdrops/avengers-endgame-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(10, 'Parasite', '기생충', 'parasite', '2019-05-30', 'now_showing', 132, 'T18', 8.5, 850000, 'Kế hoạch của gia đình nhà Kim thâm nhập vào gia đình giàu có Park dần trở nên phức tạp theo những cách không ngờ tới.', 'Tiếng Hàn', 'Hàn Quốc', 'Bong Joon-ho', '/assets/images/movies/posters/parasite-poster.jpg', 'https://www.youtube.com/watch?v=5xH0HfJHsaY', '/assets/images/movies/backdrops/parasite-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(11, 'Joker', 'Joker', 'joker', '2019-10-04', 'now_showing', 122, 'T18', 8.4, 1100000, 'Arthur Fleck — một người hề thất bại ở Gotham — từ từ hóa điên và trở thành Joker huyền thoại.', 'Tiếng Anh', 'Mỹ', 'Todd Phillips', '/assets/images/movies/posters/joker-poster.jpg', 'https://www.youtube.com/watch?v=zAGVQLHvwOY', '/assets/images/movies/backdrops/joker-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(12, 'Spider-Man: No Way Home', 'Spider-Man: No Way Home', 'spider-man-no-way-home', '2021-12-17', 'now_showing', 148, 'T13', 8.2, 950000, 'Peter Parker nhờ Doctor Strange thực hiện phép thuật làm mọi người quên danh tính Spider-Man, dẫn đến hậu quả ngoài tưởng tượng.', 'Tiếng Anh', 'Mỹ', 'Jon Watts', '/assets/images/movies/posters/spider-man-nwh-poster.jpg', 'https://www.youtube.com/watch?v=JfVOs4VSpmA', '/assets/images/movies/backdrops/spider-man-nwh-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(13, 'Top Gun: Maverick', 'Top Gun: Maverick', 'top-gun-maverick', '2022-05-27', 'now_showing', 131, 'T13', 8.3, 720000, 'Pete \"Maverick\" Mitchell trở lại huấn luyện các phi công tiêm kích cho một nhiệm vụ đặc biệt nguy hiểm.', 'Tiếng Anh', 'Mỹ', 'Joseph Kosinski', '/assets/images/movies/posters/top-gun-maverick-poster.jpg', 'https://www.youtube.com/watch?v=qSqVVswa420', '/assets/images/movies/backdrops/top-gun-maverick-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(14, 'La La Land', 'La La Land', 'la-la-land', '2016-12-09', 'now_showing', 128, 'P', 8.0, 690000, 'Mia — diễn viên đang tranh đấu — và Sebastian — nhạc sĩ jazz — yêu nhau giữa thành phố Los Angeles đầy mộng mơ.', 'Tiếng Anh', 'Mỹ', 'Damien Chazelle', '/assets/images/movies/posters/la-la-land-poster.jpg', 'https://www.youtube.com/watch?v=0pdqf4P9MB8', '/assets/images/movies/backdrops/la-la-land-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(15, 'The Batman', 'The Batman', 'the-batman', '2022-03-04', 'now_showing', 176, 'T16', 7.8, 640000, 'Năm thứ hai của Batman ở Gotham — thám tử bóng tối phải đối phó với kẻ phản diện The Riddler đang để lại hàng loạt thông điệp bí ẩn.', 'Tiếng Anh', 'Mỹ', 'Matt Reeves', '/assets/images/movies/posters/the-batman-poster.jpg', 'https://www.youtube.com/watch?v=mqqft2x_Aa4', '/assets/images/movies/backdrops/the-batman-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(16, 'Barbie', 'Barbie', 'barbie', '2023-07-21', 'now_showing', 114, 'P', 6.9, 840000, 'Barbie và Ken rời Barbieland để khám phá thế giới thực sau khi Barbie trải qua một cuộc khủng hoảng hiện sinh.', 'Tiếng Anh', 'Mỹ', 'Greta Gerwig', '/assets/images/movies/posters/barbie-poster.jpg', 'https://www.youtube.com/watch?v=pBk4NYhWNMM', '/assets/images/movies/backdrops/barbie-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(17, 'John Wick: Chapter 4', 'John Wick: Chapter 4', 'john-wick-chapter-4', '2023-03-24', 'now_showing', 169, 'T18', 7.7, 580000, 'John Wick tìm ra con đường đánh bại Hội Đồng Tối Cao. Nhưng trước khi giành lại tự do, ông phải đối mặt với kẻ thù mới.', 'Tiếng Anh', 'Mỹ', 'Chad Stahelski', '/assets/images/movies/posters/john-wick-4-poster.jpg', 'https://www.youtube.com/watch?v=qEVUtrk8_B4', '/assets/images/movies/backdrops/john-wick-4-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(18, 'Avatar: The Way of Water', 'Avatar: The Way of Water', 'avatar-the-way-of-water', '2022-12-16', 'now_showing', 192, 'T13', 7.6, 760000, 'Jake Sully và Neytiri phải chạy trốn cùng gia đình và khám phá các vùng đất của người Metkayina trên Pandora.', 'Tiếng Anh', 'Mỹ', 'James Cameron', '/assets/images/movies/posters/avatar-2-poster.jpg', 'https://www.youtube.com/watch?v=a8Gx8wiNbs8', '/assets/images/movies/backdrops/avatar-2-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(19, 'Killers of the Flower Moon', 'Killers of the Flower Moon', 'killers-of-the-flower-moon', '2023-10-20', 'now_showing', 206, 'T16', 7.6, 330000, 'Những vụ giết người bí ẩn xảy ra trong cộng đồng người Osage giàu dầu mỏ ở Oklahoma trong thập niên 1920.', 'Tiếng Anh', 'Mỹ', 'Martin Scorsese', '/assets/images/movies/posters/killers-flower-moon-poster.jpg', 'https://www.youtube.com/watch?v=EP34Yoxs3FQ', '/assets/images/movies/backdrops/killers-flower-moon-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(20, 'Poor Things', 'Poor Things', 'poor-things', '2023-09-01', 'now_showing', 141, 'T18', 7.8, 380000, 'Bella Baxter — người phụ nữ được phục sinh với bộ não của một đứa trẻ — chạy trốn cùng một luật sư phóng túng để khám phá thế giới.', 'Tiếng Anh', 'Anh', 'Yorgos Lanthimos', '/assets/images/movies/posters/poor-things-poster.jpg', 'https://www.youtube.com/watch?v=RlbR5N6veqw', '/assets/images/movies/backdrops/poor-things-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(21, 'Wonka', 'Wonka', 'wonka', '2023-12-15', 'now_showing', 116, 'P', 7.2, 410000, 'Câu chuyện về thời thanh niên của Willy Wonka — nhà làm sô-cô-la tài năng nhất thế giới — trước khi ông mở nhà máy kẹo nổi tiếng.', 'Tiếng Anh', 'Anh', 'Paul King', '/assets/images/movies/posters/wonka-poster.jpg', 'https://www.youtube.com/watch?v=otNh9bTjXWg', '/assets/images/movies/backdrops/wonka-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(22, 'Heo Năm Móng', 'Hell Trotter', 'heo-nam-mong', '2026-04-24', 'now_showing', 103, 'T18', 8.5, 3245, 'Lấy cảm hứng từ truyền thuyết về Cô Năm Hợi trong cộng đồng người Khmer Tây Nam Bộ, Sa – nhân vật nữ chính – xuất hiện như một linh hồn lạc lõng giữa thực và hư, buộc phải truy tìm gốc rễ oán nghiệp của chính mình giữa ranh giới âm dương đan xen.', 'Tiếng Việt', 'Việt Nam', 'Lưu Thành Luân', '/assets/images/movies/posters/heo-nam-mong-poster.jpg', 'https://www.youtube.com/watch?v=_placeholder_', '/assets/images/movies/backdrops/heo-nam-mong-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-06 06:54:15'),
(23, 'The Menu', 'The Menu', 'the-menu', '2022-11-18', 'now_showing', 106, 'T16', 7.2, 480000, 'Một cặp đôi du hành đến đảo để ăn tại nhà hàng độc quyền của đầu bếp nổi tiếng, chỉ để phát hiện thực đơn bí ẩn đầy kinh dị.', 'Tiếng Anh', 'Mỹ', 'Mark Mylod', '/assets/images/movies/posters/the-menu-poster.jpg', 'https://www.youtube.com/watch?v=GXIo12EOPEM', '/assets/images/movies/backdrops/the-menu-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(24, 'Guardians of the Galaxy Vol. 3', 'Guardians of the Galaxy Vol. 3', 'guardians-of-the-galaxy-vol-3', '2023-05-05', 'now_showing', 150, 'T13', 7.9, 690000, 'Rocket phải đối mặt với quá khứ đau thương khi nhóm Guardians lên đường giải cứu anh khỏi tay High Evolutionary.', 'Tiếng Anh', 'Mỹ', 'James Gunn', '/assets/images/movies/posters/guardians-3-poster.jpg', 'https://www.youtube.com/watch?v=JtzO6I2UDrg', '/assets/images/movies/backdrops/guardians-3-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(25, 'The Last of Us', 'The Last of Us', 'the-last-of-us', '2024-01-15', 'now_showing', 138, 'T18', 8.8, 390000, 'Joel — một tay buôn lậu chai lỳ — được giao nhiệm vụ đưa cô bé Ellie qua lãnh thổ tàn bạo của nước Mỹ hậu tận thế.', 'Tiếng Anh', 'Mỹ', 'Craig Mazin', '/assets/images/movies/posters/the-last-of-us-poster.jpg', 'https://www.youtube.com/watch?v=uLtkt8BonwM', '/assets/images/movies/backdrops/the-last-of-us-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(26, 'Thunderbolts*', 'Thunderbolts*', 'thunderbolts', '2025-05-02', 'coming_soon', 127, 'T13', NULL, 0, 'Một nhóm siêu anh hùng phản diện và lính đánh thuê của chính phủ tập hợp để thực hiện một nhiệm vụ tưởng như không thể.', 'Tiếng Anh', 'Mỹ', 'Jake Schreier', '/assets/images/movies/posters/thunderbolts-poster.jpg', 'https://www.youtube.com/watch?v=_e_4LqTiqB8', '/assets/images/movies/backdrops/thunderbolts-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(27, 'Mission: Impossible – The Final Reckoning', 'Mission: Impossible – The Final Reckoning', 'mission-impossible-final-reckoning', '2025-05-23', 'coming_soon', NULL, 'T13', NULL, 0, 'Phần cuối của loạt phim Mission: Impossible — Ethan Hunt đối mặt với mối đe dọa lớn nhất từ trước đến nay.', 'Tiếng Anh', 'Mỹ', 'Christopher McQuarrie', '/assets/images/movies/posters/mission-impossible-poster.jpg', 'https://www.youtube.com/watch?v=bZ7UMaHJDnk', '/assets/images/movies/backdrops/mission-impossible-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(28, 'Superman', 'Superman', 'superman-2025', '2025-07-11', 'coming_soon', NULL, 'T13', NULL, 0, 'Phiên bản khởi đầu lại của vũ trụ DC dưới tay James Gunn — Clark Kent cân bằng giữa di sản Kryptonian và sứ mệnh anh hùng.', 'Tiếng Anh', 'Mỹ', 'James Gunn', '/assets/images/movies/posters/superman.jpg', 'https://www.youtube.com/watch?v=oB_9FNz5kyM', 'https://image.tmdb.org/t/p/original/dCFkpDFfOlSgqT8QBL2e2z0MHNM.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(29, 'Jurassic World Rebirth', 'Jurassic World Rebirth', 'jurassic-world-rebirth', '2025-07-02', 'coming_soon', NULL, 'T13', NULL, 0, 'Năm năm sau thảm họa Jurassic World, nhân loại học cách sống chung với loài khủng long — cho đến khi mọi thứ một lần nữa mất kiểm soát.', 'Tiếng Anh', 'Mỹ', 'Gareth Edwards', '/assets/images/movies/posters/jurassic-world-rebirth-poster.jpg', 'https://www.youtube.com/watch?v=qKdpKY-mBLE', '/assets/images/movies/backdrops/jurassic-world-rebirth-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(30, 'The Fantastic Four: First Steps', 'The Fantastic Four: First Steps', 'fantastic-four-first-steps', '2025-07-25', 'coming_soon', NULL, 'T13', NULL, 0, 'Reed Richards, Sue Storm, Johnny Storm và Ben Grimm ra mắt trong vũ trụ MCU — Fantastic Four chính thức gia nhập đại gia đình Marvel.', 'Tiếng Anh', 'Mỹ', 'Matt Shakman', '/assets/images/movies/posters/fantastic-four-poster.jpg', 'https://www.youtube.com/watch?v=lCJKEXCGk9s', '/assets/images/movies/backdrops/fantastic-four-backdrop.jpg', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(37, 'Minecraft: Hành Trình Đến Thế Giới Overworld', 'A Minecraft Movie', 'a-minecraft-movie', '2025-04-04', 'now_showing', 101, 'T13', 5.6, 0, 'Bốn người lạc lõng bỗng dưng bị hút vào một cánh cổng bí ẩn, xuất hiện trong một thế giới kỳ lạ hình khối nơi trí tưởng tượng là sức mạnh tối thượng. Để tìm đường về nhà, họ phải chinh phục thế giới Overworld cùng một người thợ thủ công bí ẩn tên Steve.', 'Tiếng Anh', 'Mỹ', 'Jared Hess', '/assets/images/movies/posters/minecraft-poster.jpg', 'https://www.youtube.com/watch?v=wJO_vIDZn-I', '/assets/images/movies/backdrops/minecraft-backdrop.jpg', '2026-05-06 05:33:20', '2026-05-06 05:33:20');

-- --------------------------------------------------------

--
-- Table structure for table `movie_actor`
--

CREATE TABLE `movie_actor` (
  `movie_id` bigint UNSIGNED NOT NULL,
  `actor_id` bigint UNSIGNED NOT NULL,
  `role_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `display_order` tinyint UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movie_actor`
--

INSERT INTO `movie_actor` (`movie_id`, `actor_id`, `role_name`, `display_order`) VALUES
(15, 24, 'Bruce Wayne / Batman', 1),
(15, 25, 'Selina Kyle', 2),
(15, 26, 'The Riddler', 3),
(16, 21, 'Barbie', 1),
(16, 22, 'Ken', 2),
(16, 23, 'Gloria', 3),
(17, 18, 'John Wick', 1),
(17, 19, 'Caine', 2),
(17, 20, 'Marquis Vincent Bisset de Gramont', 3),
(18, 15, 'Jake Sully', 1),
(18, 16, 'Neytiri', 2),
(18, 17, 'Dr. Grace Augustine', 3),
(19, 12, 'Ernest Burkhart', 1),
(19, 13, 'William Hale', 2),
(19, 14, 'Mollie Burkhart', 3),
(20, 9, 'Bella Baxter', 1),
(20, 10, 'Duncan Wedderburn', 2),
(20, 11, 'Dr. Godwin Baxter', 3),
(21, 6, 'Willy Wonka', 1),
(21, 7, 'Mrs. Scrubitt', 2),
(21, 8, 'Lofty', 3),
(22, 1, 'Nhân vật chính', 1),
(22, 2, 'Thanh Thủy', 2),
(22, 3, 'Jennifer', 3),
(22, 4, 'Sa', 4),
(22, 5, 'Vai phụ', 5),
(23, 27, 'Chef Slowik', 1),
(23, 28, 'Margot', 2),
(23, 29, 'Tyler', 3),
(37, 30, 'Steve', 1),
(37, 31, 'Garrett', 2),
(37, 32, 'Natalie', 3);

-- --------------------------------------------------------

--
-- Table structure for table `movie_genre`
--

CREATE TABLE `movie_genre` (
  `movie_id` bigint UNSIGNED NOT NULL,
  `genre_id` tinyint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movie_genre`
--

INSERT INTO `movie_genre` (`movie_id`, `genre_id`) VALUES
(15, 1),
(17, 1),
(18, 1),
(22, 2),
(23, 2),
(16, 3),
(21, 3),
(37, 3),
(15, 4),
(19, 4),
(20, 4),
(23, 4),
(20, 5),
(18, 6),
(16, 7),
(18, 7),
(21, 7),
(37, 7),
(15, 9),
(17, 9),
(19, 9),
(19, 10),
(22, 11),
(21, 12),
(37, 12);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` tinyint UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(4, 'customer'),
(2, 'manager'),
(1, 'owner'),
(3, 'staff');

-- --------------------------------------------------------

--
-- Table structure for table `screening_rooms`
--

CREATE TABLE `screening_rooms` (
  `id` bigint UNSIGNED NOT NULL,
  `branch_id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `room_type` enum('2D','3D','IMAX') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '2D',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `screening_rooms`
--

INSERT INTO `screening_rooms` (`id`, `branch_id`, `name`, `room_type`, `created_at`, `updated_at`) VALUES
(1, 1, 'Phòng 1', '2D', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(2, 1, 'IMAX', 'IMAX', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(3, 2, 'Phòng 1', '3D', '2026-05-01 20:32:34', '2026-05-01 20:32:34');

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `id` bigint UNSIGNED NOT NULL,
  `room_id` bigint UNSIGNED NOT NULL,
  `seat_tier_id` tinyint UNSIGNED NOT NULL,
  `seat_type_id` tinyint UNSIGNED NOT NULL,
  `row_label` char(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `col_number` smallint UNSIGNED NOT NULL,
  `status` enum('available','broken','aisle') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `seat_tiers`
--

CREATE TABLE `seat_tiers` (
  `id` tinyint UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_multiplier` decimal(4,2) NOT NULL DEFAULT '1.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seat_tiers`
--

INSERT INTO `seat_tiers` (`id`, `name`, `price_multiplier`) VALUES
(1, 'Standard', 1.00),
(2, 'VIP', 1.20),
(3, 'Premium', 1.50),
(4, 'Sweetbox', 2.00);

-- --------------------------------------------------------

--
-- Table structure for table `seat_types`
--

CREATE TABLE `seat_types` (
  `id` tinyint UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seat_types`
--

INSERT INTO `seat_types` (`id`, `name`) VALUES
(1, 'aisle'),
(3, 'double'),
(2, 'single');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `current_price` int UNSIGNED NOT NULL,
  `unit` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'item',
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'popcorn, beverage, 3d, combo, other',
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('available','out_of_stock') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `current_price`, `unit`, `category`, `description`, `image_url`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Bắp rang mặn', 45000, 'khay', 'popcorn', 'Bắp rang vàng giòn, vị mặn chuẩn', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(2, 'Bắp rang bơ', 50000, 'khay', 'popcorn', 'Bắp phủ lớp bơ thơm ngon', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(3, 'Bắp rang caramel', 55000, 'khay', 'popcorn', 'Bắp trang caramel ngọt vừa', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(4, 'Khoai tây chiên', 40000, 'túi', 'popcorn', 'Khoai tây chiên vàng giòn', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(5, 'Lạc rang', 35000, 'túi', 'popcorn', 'Lạc rang muối tự nhiên', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(6, 'Nước ngọt có gas', 30000, 'li', 'beverage', 'Coca, Pepsi, Sprite... lạnh mát', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(7, 'Nước ngọt không gas', 25000, 'li', 'beverage', 'Nước cam, táo, quất... tươi mát', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(8, 'Nước lọc', 15000, 'li', 'beverage', 'Nước lọc sạch, uống mát', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(9, 'Trà iced latte', 35000, 'cốc', 'beverage', 'Trà đen, sữa, đá mát lạnh', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(10, 'Cà phê iced', 40000, 'cốc', 'beverage', 'Cà phê đen hoặc sữa, mát lạnh', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(11, 'Kính 3D', 20000, 'cái', '3d', 'Kính xem phim 3D, có tính năng chống chói', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(12, 'Combo Standard', 85000, 'combo', 'combo', 'Bắp + Nước + Snack (2 người)', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(13, 'Combo Premium', 120000, 'combo', 'combo', 'Bắp + Nước Premium + Snack + Kẹo (2 người)', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(14, 'Combo Family', 200000, 'combo', 'combo', 'Bắp 2 khay + Nước 3 li + Snack + Kẹo (4 người)', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(15, 'Kẹo nhai', 25000, 'túi', 'other', 'Kẹo nhai mềm, nhiều vị', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(16, 'Socola', 30000, 'thanh', 'other', 'Socola đen, sữa hoặc hỗn hợp', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(17, 'Kem', 35000, 'cái', 'other', 'Kem vanilla, chocolate, strawberry', NULL, 'available', '2026-05-01 20:32:34', '2026-05-01 20:32:34');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `showtimes`
--

CREATE TABLE `showtimes` (
  `id` bigint UNSIGNED NOT NULL,
  `movie_id` bigint UNSIGNED NOT NULL,
  `room_id` bigint UNSIGNED NOT NULL,
  `start_time` datetime NOT NULL,
  `base_price` int UNSIGNED NOT NULL DEFAULT '85000',
  `available_seats` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `surcharges`
--

CREATE TABLE `surcharges` (
  `id` bigint UNSIGNED NOT NULL,
  `event_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date DEFAULT NULL,
  `date_from` date DEFAULT NULL,
  `date_to` date DEFAULT NULL,
  `seat_tier_id` tinyint UNSIGNED DEFAULT NULL,
  `branch_id` bigint UNSIGNED DEFAULT NULL,
  `rate` decimal(4,2) NOT NULL DEFAULT '0.00',
  `created_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ticket_seats`
--

CREATE TABLE `ticket_seats` (
  `id` bigint UNSIGNED NOT NULL,
  `showtime_id` bigint UNSIGNED NOT NULL,
  `seat_id` bigint UNSIGNED NOT NULL,
  `room_id` bigint UNSIGNED NOT NULL,
  `status` enum('holding','sold') COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_at_booking` int UNSIGNED NOT NULL,
  `holding_until` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `invoice_id` bigint UNSIGNED NOT NULL,
  `payment_method` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gateway_txn_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','success','failed','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `role_id` tinyint UNSIGNED NOT NULL DEFAULT '4',
  `membership_id` tinyint UNSIGNED DEFAULT NULL,
  `branch_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `points` int UNSIGNED NOT NULL DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `membership_id`, `branch_id`, `name`, `email`, `password`, `avatar_url`, `points`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, 'Lycoria Owner', 'admin@lycoria.com', '$2y$12$PgotCyhSQW66HE5cotlHfOGIfYEq3hXBSJ8ryvPoSm1zTtIo2A1Cu', NULL, 9999, NULL, '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(2, 4, 1, NULL, 'Customer-1', 'customer@gmail.com', '$2y$12$twdGEyqn5J9hAqlyVg8HK.XumvM10IPp6vbywltHg6TJW9kZgdTe6', NULL, 620, NULL, '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(3, 3, NULL, 1, 'Staff-1', 'staff@gmail.com', '$2y$12$yMjvIWW50M9MSOECl4bYRu/IvxGdWLxLuHT2lDmk.zbe0B.mtnVze', NULL, 120, NULL, '2026-05-01 20:32:34', '2026-05-01 20:32:34'),
(4, 4, 1, NULL, 'Nha Trang', 'giabaor89@gmail.com', '$2y$12$MIdrrjeBuhZjomyDAvI/ruPCESzZyqUnOzKL8mz07K3dmXMZbmfRS', NULL, 0, NULL, '2026-05-04 00:25:44', '2026-05-05 22:38:22');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` enum('percent','fixed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_value` int UNSIGNED NOT NULL,
  `min_order_value` int UNSIGNED NOT NULL DEFAULT '0',
  `max_discount` int UNSIGNED DEFAULT NULL,
  `usage_limit` smallint UNSIGNED DEFAULT NULL,
  `used_count` smallint UNSIGNED NOT NULL DEFAULT '0',
  `expires_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `voucher_usage_history`
--

CREATE TABLE `voucher_usage_history` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `voucher_id` bigint UNSIGNED NOT NULL,
  `invoice_id` bigint UNSIGNED NOT NULL,
  `used_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `work_schedules`
--

CREATE TABLE `work_schedules` (
  `id` bigint UNSIGNED NOT NULL,
  `staff_id` bigint UNSIGNED NOT NULL,
  `branch_id` bigint UNSIGNED NOT NULL,
  `work_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `shift_type` enum('morning','afternoon','evening','full') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'morning',
  `assigned_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `work_shifts`
--

CREATE TABLE `work_shifts` (
  `id` bigint UNSIGNED NOT NULL,
  `schedule_id` bigint UNSIGNED DEFAULT NULL,
  `staff_id` bigint UNSIGNED NOT NULL,
  `branch_id` bigint UNSIGNED NOT NULL,
  `work_date` date NOT NULL,
  `clock_in` datetime NOT NULL,
  `clock_out` datetime DEFAULT NULL,
  `base_salary` int UNSIGNED NOT NULL DEFAULT '0',
  `actual_salary` int UNSIGNED NOT NULL DEFAULT '0',
  `status` enum('active','completed','absent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `note` text COLLATE utf8mb4_unicode_ci,
  `confirmed_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `actors`
--
ALTER TABLE `actors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendances_user_id_foreign` (`user_id`),
  ADD KEY `attendances_branch_id_foreign` (`branch_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `cinema_branches`
--
ALTER TABLE `cinema_branches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cinema_branches_slug_unique` (`slug`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contacts_user_id_foreign` (`user_id`),
  ADD KEY `contacts_category_id_foreign` (`category_id`),
  ADD KEY `contacts_branch_id_foreign` (`branch_id`),
  ADD KEY `contacts_handled_by_foreign` (`handled_by`);

--
-- Indexes for table `contact_categories`
--
ALTER TABLE `contact_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daily_revenue`
--
ALTER TABLE `daily_revenue`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `daily_revenue_branch_id_date_unique` (`branch_id`,`date`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `genres_name_unique` (`name`),
  ADD UNIQUE KEY `genres_slug_unique` (`slug`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoices_user_id_foreign` (`user_id`),
  ADD KEY `invoices_staff_id_foreign` (`staff_id`),
  ADD KEY `invoices_voucher_id_foreign` (`voucher_id`),
  ADD KEY `invoices_branch_id_foreign` (`branch_id`);

--
-- Indexes for table `invoice_details`
--
ALTER TABLE `invoice_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_details_invoice_id_foreign` (`invoice_id`),
  ADD KEY `invoice_details_ticket_seat_id_foreign` (`ticket_seat_id`),
  ADD KEY `invoice_details_service_id_foreign` (`service_id`);

--
-- Indexes for table `media_galleries`
--
ALTER TABLE `media_galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_galleries_movie_id_foreign` (`movie_id`);

--
-- Indexes for table `memberships`
--
ALTER TABLE `memberships`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `memberships_name_unique` (`name`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `movies_slug_unique` (`slug`);

--
-- Indexes for table `movie_actor`
--
ALTER TABLE `movie_actor`
  ADD PRIMARY KEY (`movie_id`,`actor_id`),
  ADD KEY `movie_actor_actor_id_foreign` (`actor_id`);

--
-- Indexes for table `movie_genre`
--
ALTER TABLE `movie_genre`
  ADD PRIMARY KEY (`movie_id`,`genre_id`),
  ADD KEY `movie_genre_genre_id_foreign` (`genre_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `screening_rooms`
--
ALTER TABLE `screening_rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `screening_rooms_branch_id_foreign` (`branch_id`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seats_room_id_row_label_col_number_unique` (`room_id`,`row_label`,`col_number`),
  ADD KEY `seats_seat_tier_id_foreign` (`seat_tier_id`),
  ADD KEY `seats_seat_type_id_foreign` (`seat_type_id`);

--
-- Indexes for table `seat_tiers`
--
ALTER TABLE `seat_tiers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seat_tiers_name_unique` (`name`);

--
-- Indexes for table `seat_types`
--
ALTER TABLE `seat_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seat_types_name_unique` (`name`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `showtimes`
--
ALTER TABLE `showtimes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `showtimes_room_id_start_time_unique` (`room_id`,`start_time`),
  ADD KEY `showtimes_movie_id_foreign` (`movie_id`);

--
-- Indexes for table `surcharges`
--
ALTER TABLE `surcharges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `surcharges_seat_tier_id_foreign` (`seat_tier_id`),
  ADD KEY `surcharges_branch_id_foreign` (`branch_id`),
  ADD KEY `surcharges_created_by_foreign` (`created_by`);

--
-- Indexes for table `ticket_seats`
--
ALTER TABLE `ticket_seats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_seats_showtime_id_seat_id_unique` (`showtime_id`,`seat_id`),
  ADD KEY `ticket_seats_seat_id_foreign` (`seat_id`),
  ADD KEY `ticket_seats_room_id_foreign` (`room_id`),
  ADD KEY `ticket_seats_showtime_id_status_index` (`showtime_id`,`status`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactions_invoice_id_foreign` (`invoice_id`),
  ADD KEY `transactions_updated_by_foreign` (`updated_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `users_membership_id_foreign` (`membership_id`),
  ADD KEY `users_branch_id_foreign` (`branch_id`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vouchers_code_unique` (`code`);

--
-- Indexes for table `voucher_usage_history`
--
ALTER TABLE `voucher_usage_history`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `voucher_usage_history_user_id_voucher_id_unique` (`user_id`,`voucher_id`),
  ADD KEY `voucher_usage_history_voucher_id_foreign` (`voucher_id`),
  ADD KEY `voucher_usage_history_invoice_id_foreign` (`invoice_id`);

--
-- Indexes for table `work_schedules`
--
ALTER TABLE `work_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `work_schedules_staff_id_foreign` (`staff_id`),
  ADD KEY `work_schedules_branch_id_foreign` (`branch_id`),
  ADD KEY `work_schedules_assigned_by_foreign` (`assigned_by`);

--
-- Indexes for table `work_shifts`
--
ALTER TABLE `work_shifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `work_shifts_schedule_id_foreign` (`schedule_id`),
  ADD KEY `work_shifts_staff_id_foreign` (`staff_id`),
  ADD KEY `work_shifts_branch_id_foreign` (`branch_id`),
  ADD KEY `work_shifts_confirmed_by_foreign` (`confirmed_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `actors`
--
ALTER TABLE `actors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cinema_branches`
--
ALTER TABLE `cinema_branches`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_categories`
--
ALTER TABLE `contact_categories`
  MODIFY `id` tinyint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `daily_revenue`
--
ALTER TABLE `daily_revenue`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` tinyint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_details`
--
ALTER TABLE `invoice_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_galleries`
--
ALTER TABLE `media_galleries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `memberships`
--
ALTER TABLE `memberships`
  MODIFY `id` tinyint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` tinyint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `screening_rooms`
--
ALTER TABLE `screening_rooms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seat_tiers`
--
ALTER TABLE `seat_tiers`
  MODIFY `id` tinyint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `seat_types`
--
ALTER TABLE `seat_types`
  MODIFY `id` tinyint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `showtimes`
--
ALTER TABLE `showtimes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `surcharges`
--
ALTER TABLE `surcharges`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ticket_seats`
--
ALTER TABLE `ticket_seats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `voucher_usage_history`
--
ALTER TABLE `voucher_usage_history`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `work_schedules`
--
ALTER TABLE `work_schedules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `work_shifts`
--
ALTER TABLE `work_shifts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `cinema_branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `cinema_branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `contacts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `contact_categories` (`id`),
  ADD CONSTRAINT `contacts_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `contacts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `daily_revenue`
--
ALTER TABLE `daily_revenue`
  ADD CONSTRAINT `daily_revenue_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `cinema_branches` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `cinema_branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoices_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `invoices_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `invoice_details`
--
ALTER TABLE `invoice_details`
  ADD CONSTRAINT `invoice_details_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoice_details_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoice_details_ticket_seat_id_foreign` FOREIGN KEY (`ticket_seat_id`) REFERENCES `ticket_seats` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `media_galleries`
--
ALTER TABLE `media_galleries`
  ADD CONSTRAINT `media_galleries_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `movie_actor`
--
ALTER TABLE `movie_actor`
  ADD CONSTRAINT `movie_actor_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `actors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `movie_actor_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `movie_genre`
--
ALTER TABLE `movie_genre`
  ADD CONSTRAINT `movie_genre_genre_id_foreign` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `movie_genre_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `screening_rooms`
--
ALTER TABLE `screening_rooms`
  ADD CONSTRAINT `screening_rooms_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `cinema_branches` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `screening_rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `seats_seat_tier_id_foreign` FOREIGN KEY (`seat_tier_id`) REFERENCES `seat_tiers` (`id`),
  ADD CONSTRAINT `seats_seat_type_id_foreign` FOREIGN KEY (`seat_type_id`) REFERENCES `seat_types` (`id`);

--
-- Constraints for table `showtimes`
--
ALTER TABLE `showtimes`
  ADD CONSTRAINT `showtimes_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `showtimes_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `screening_rooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `surcharges`
--
ALTER TABLE `surcharges`
  ADD CONSTRAINT `surcharges_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `cinema_branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `surcharges_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `surcharges_seat_tier_id_foreign` FOREIGN KEY (`seat_tier_id`) REFERENCES `seat_tiers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `ticket_seats`
--
ALTER TABLE `ticket_seats`
  ADD CONSTRAINT `ticket_seats_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `screening_rooms` (`id`),
  ADD CONSTRAINT `ticket_seats_seat_id_foreign` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ticket_seats_showtime_id_foreign` FOREIGN KEY (`showtime_id`) REFERENCES `showtimes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `cinema_branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_membership_id_foreign` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `voucher_usage_history`
--
ALTER TABLE `voucher_usage_history`
  ADD CONSTRAINT `voucher_usage_history_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `voucher_usage_history_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `voucher_usage_history_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `work_schedules`
--
ALTER TABLE `work_schedules`
  ADD CONSTRAINT `work_schedules_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `work_schedules_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `cinema_branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `work_schedules_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `work_shifts`
--
ALTER TABLE `work_shifts`
  ADD CONSTRAINT `work_shifts_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `cinema_branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `work_shifts_confirmed_by_foreign` FOREIGN KEY (`confirmed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `work_shifts_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `work_schedules` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `work_shifts_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
