-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 20, 2024 lúc 07:24 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `bookstore`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `book`
--

CREATE TABLE `book` (
  `id` int(11) NOT NULL,
  `book_name` varchar(100) NOT NULL,
  `book_code` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `book`
--

INSERT INTO `book` (`id`, `book_name`, `book_code`, `price`, `image`, `created_at`, `category_id`) VALUES
(0, 'Lâm Nhất', 'B012', 150, 'lamnhat.jpg', '2024-12-18 16:21:13', 2),
(1, 'Kiếm Lai', 'B011', 150, 'kiemlai.jpg', '2024-12-18 15:33:38', 2),
(3, 'Ta Là Tà Đế', 'B003', 100, 'Talatade.jpg', '2024-12-15 05:20:24', 1),
(14, 'Nhà Nghỉ Thiên Ma', 'B005', 60, 'nhanghithienma.jpg', '2024-12-18 11:06:41', 1),
(15, 'Hóa Thân Thành Mèo', 'B006', 50, 'hoathanthanhmeo.jpg', '2024-12-18 11:08:11', 1),
(16, 'Hoán Đổi Diệu Kỳ', 'B007', 70, 'hoandoidieuky.jpg', '2024-12-18 11:09:02', 1),
(17, 'Thiết kế điền trang', 'B008', 90, 'kysubanhatthegioi.jpg', '2024-12-18 11:36:15', 1),
(18, 'Nano Ma Thần', 'B009', 76, 'nano.jpg', '2024-12-18 11:49:32', 1),
(19, 'Vạn Cổ', 'B014', 20, 'vanco.jpg', '2024-12-18 16:45:27', 2),
(20, 'Thần Tử Hoang Cổ', 'N001', 150, 'thantu.jpg', '2024-12-19 11:00:49', 2),
(21, 'Huyền Thiên Tôn Đế', 'N002', 200, 'huyenthiendecong.jpg', '2024-12-19 11:08:45', 2),
(22, 'Miêu Nghị', 'N003', 200, 'mieunghi.jpg', '2024-12-19 11:11:19', 2),
(23, 'Nhiệm Vụ Đời Thật', 'B016', 50, 'nhiemvudoithat.jpg', '2024-12-19 11:12:49', 1),
(24, 'Xin Chào! Bác Sĩ Thú Y', 'B017', 50, 'bacsithuy.jpg', '2024-12-19 11:14:10', 1),
(25, 'Khoảng khắc tình yêu', 'Y001', 250, 'Khoangcachtinhyeu.webp', '2024-12-19 11:49:00', 2),
(26, 'Oan Hồn Tân Nương', 'Y002', 250, 'oanhontannuong.webp-posterend1000', '2024-12-19 11:52:01', 2),
(27, 'Lửa Gần Rơm', 'Y003', 300, 'luaganrom.webp-posterend1000', '2024-12-19 11:56:19', 2),
(28, 'Bí Mật Hôn Nhân', 'Y004', 300, 'bimathonnhan.webp-posterend1000', '2024-12-19 11:58:54', 2),
(29, 'Beta Được Săn Đón', 'Y005', 300, 'beta.webp', '2024-12-19 12:00:24', 2),
(30, 'Nguyện Yêu Em Cả Đời', 'Y006', 250, 'nguyenyeuem.webp-posterend1000', '2024-12-19 12:01:35', 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `category`
--

INSERT INTO `category` (`category_id`, `category_name`) VALUES
(1, 'Webtoon'),
(2, 'Novel');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password_input` varchar(255) NOT NULL,
  `password_check` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `firstname` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `password_input`, `password_check`, `email`, `firstname`, `lastname`, `role`) VALUES
(5, 'aye', '1234', '123', 'aye@gmail.com', 'Anh', 'YeuEm', 'user'),
(6, 'khó', '123', '123', 'kljme@gmail.com', 'tamaaa', 'tật', 'user'),
(8, 'nghigame', '1234', '1234', 'nghigame@gmail.com', 'nghi', 'game', 'user'),
(10, 'kkk123', '123', '123', '2345@gmail.com', 'haiba', 'bonnam', 'user'),
(11, 'TamHoang1', '123', '1234', 'tamhoang@gmail.com', 'Tam', 'Hoang', 'admin');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `book_code` (`book_code`),
  ADD KEY `category_id` (`category_id`);

--
-- Chỉ mục cho bảng `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `book`
--
ALTER TABLE `book`
  ADD CONSTRAINT `book_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
