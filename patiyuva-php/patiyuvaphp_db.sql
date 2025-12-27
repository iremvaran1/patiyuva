-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 27 Ara 2025, 00:17:31
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `patiyuvaphp_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `animals`
--

CREATE TABLE `animals` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` varchar(50) NOT NULL,
  `age` varchar(50) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `animals`
--

INSERT INTO `animals` (`id`, `name`, `type`, `age`, `gender`, `description`, `image`, `created_at`) VALUES
(1, 'Mırmır', 'Kedi', '2', 'Dişi', 'Uysal ve oyuncu.', NULL, '2025-12-12 12:36:11'),
(2, 'Pamuk', 'Kedi', '2', 'Dişi', 'Uysal, oyuncu ve ev ortamına uyumlu. Kucak sever, insanlarla hızlı bağ kurar.', 'kedi1.jpg', '2025-12-22 19:56:03'),
(3, 'Zeytin', 'Kedi', '1', 'Erkek', 'Meraklı ve hareketli. Oyuncaklarla oynamayı çok sever, yeni eve kolay alışır.', 'kedi2.jpg', '2025-12-22 19:56:03'),
(4, 'Luna', 'Kedi', '3', 'Dişi', 'Sakin ve sevecen. Sessiz bir ev ortamında çok mutlu olur, nazik bir karakteri var.', 'kedi3.jpg', '2025-12-22 19:56:03'),
(5, 'Boncuk', 'Kedi', '2', 'Erkek', 'İnsan canlısı, uyumlu. Düzenli mamaya alışkın, kum eğitimi tam.', 'kedi4.jpg', '2025-12-22 19:56:03'),
(6, 'Tarçın', 'Köpek', '2', 'Erkek', 'Sosyal, enerjik ve oyun sever. Tasmasıyla yürüyüşe alışkın, temel komutlara açık.', 'kopek1.jpg', '2025-12-22 19:56:03'),
(7, 'Maya', 'Köpek', '1', 'Dişi', 'Çok sevecen ve dost canlısı. Ev ortamına uyumlu, çocuklarla iyi anlaşır.', 'kopek2.jpg', '2025-12-22 19:56:03'),
(8, 'Paşa', 'Köpek', '4', 'Erkek', 'Sakin, korumacı ve sadık. Düzenli yürüyüş sever, evde sessizdir.', 'kopek3.jpg', '2025-12-22 19:56:03'),
(9, 'Karamel', 'Köpek', '3', 'Dişi', 'Nazik, uyumlu ve çok zeki. Yeni komutları hızlı öğrenir, sosyalleşmeye açıktır.', 'kopek4.jpg', '2025-12-22 19:56:03'),
(10, 'Maviş', 'Kuş', '1', 'Erkek', 'Neşeli, hareketli ve insanlara alışkın. Kafes eğitimi var, ötücüdür.', 'kus1.jpg', '2025-12-22 20:03:33'),
(11, 'Papatya', 'Kuş', '2', 'Dişi', 'Sakin yapılı, sessiz bir ortamı sever. Tohum ve yeşilliklere alışkın.', 'kus2.jpg', '2025-12-22 20:03:33'),
(12, 'Zıpır', 'Tavşan', '1', 'Dişi', 'Çok uysal ve sevecen. Kafes dışında vakit geçirmeyi sever, çocuklarla uyumlu.', 'tavsan1.jpg', '2025-12-22 20:03:33'),
(13, 'pofuduk', 'Tavşan', '2', 'Erkek', 'Meraklı ve enerjik. Sebze ağırlıklı beslenmeye alışkın.', 'tavsan2.jpg', '2025-12-22 20:03:33'),
(14, 'Fındık', 'Hamster', '1', 'Erkek', 'Gece aktif, bakımı kolay. Yeni başlayanlar için uygun bir dost.', 'hamster.jpg', '2025-12-22 20:03:33');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `animal_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `city` varchar(60) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `city`, `password`, `role`, `created_at`) VALUES
(1, 'irem varan', 'iremvaran1@gmail.com', NULL, NULL, '$2y$10$F8c2Fcy/kkyTGEuRAfUyae8e9X80tjQKEwphfQ8E.cbdCypuQJbHm', 'user', '2025-12-12 13:44:12');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `animals`
--
ALTER TABLE `animals`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `animal_id` (`animal_id`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `animals`
--
ALTER TABLE `animals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Tablo için AUTO_INCREMENT değeri `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`animal_id`) REFERENCES `animals` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
