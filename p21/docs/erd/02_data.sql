-- 02_data.sql
-- Data contoh Panganara
-- Jalankan setelah 01_skema.sql

USE panganara;

INSERT INTO users
(id, name, email, password, email_verified_at, verification_token,
 verification_expires_at, reset_token, reset_expires_at, created_at, updated_at)
VALUES
(1, 'Alya Putri', 'alya@example.com', '$2y$10$contoh_hash_password_1', '2026-11-20 09:00:00', NULL, NULL, NULL, NULL, '2026-11-18 08:00:00', '2026-11-20 09:00:00'),
(2, 'Bima Pratama', 'bima@example.com', '$2y$10$contoh_hash_password_2', '2026-11-21 10:00:00', NULL, NULL, NULL, NULL, '2026-11-19 10:00:00', '2026-11-21 10:00:00'),
(3, 'Citra Lestari', 'citra@example.com', '$2y$10$contoh_hash_password_3', NULL, 'verify-citra-demo', '2026-12-10 23:59:00', NULL, NULL, '2026-11-22 11:00:00', '2026-11-22 11:00:00'),
(4, 'Dimas Saputra', 'dimas@example.com', '$2y$10$contoh_hash_password_4', '2026-11-23 12:00:00', NULL, NULL, NULL, NULL, '2026-11-23 12:00:00', '2026-11-23 12:00:00'),
(5, 'Eka Maharani', 'eka@example.com', '$2y$10$contoh_hash_password_5', NULL, 'verify-eka-demo', '2026-12-11 23:59:00', NULL, NULL, '2026-11-24 13:00:00', '2026-11-24 13:00:00');

INSERT INTO user_profiles
(user_id, allergies, health_conditions, goal, avoid_foods, nutrition_needs, updated_at)
VALUES
(1, 'Kacang', NULL, 'Menjaga pola makan sehat', 'Makanan tinggi gula', 'Tinggi protein', '2026-11-20 09:10:00'),
(2, NULL, 'Maag', 'Mengurangi konsumsi makanan pedas', 'Cabai dan makanan asam', 'Serat cukup', '2026-11-21 10:10:00'),
(3, 'Udang', NULL, 'Menjaga berat badan', 'Seafood tertentu', 'Kalori seimbang', '2026-11-22 11:10:00'),
(4, NULL, NULL, 'Memenuhi kebutuhan nutrisi harian', NULL, 'Rendah gula', '2026-11-23 12:10:00'),
(5, 'Susu', 'Intoleransi laktosa', 'Menghindari pemicu alergi', 'Susu sapi', 'Kalsium dari sumber non-susu', '2026-11-24 13:10:00');

INSERT INTO fact_check_sessions
(id, user_id, title, created_at, updated_at)
VALUES
(1, 1, 'Mitos minum air es', '2026-11-25 08:00:00', '2026-11-25 08:05:00'),
(2, 1, 'Fakta konsumsi gula', '2026-11-26 09:00:00', '2026-11-26 09:05:00'),
(3, 2, 'Mitos makan malam', '2026-11-26 10:00:00', '2026-11-26 10:05:00'),
(4, 2, 'Fakta kebutuhan serat', '2026-11-27 11:00:00', '2026-11-27 11:05:00'),
(5, 3, 'Mitos MSG', '2026-11-28 12:00:00', '2026-11-28 12:05:00'),
(6, 4, 'Fakta sarapan', '2026-11-29 07:00:00', '2026-11-29 07:05:00');

INSERT INTO fact_check_messages
(id, session_id, role, message, verdict, sources, created_at)
VALUES
(1, 1, 'user', 'Apakah minum air es menyebabkan perut buncit?', NULL, NULL, '2026-11-25 08:00:00'),
(2, 1, 'assistant', 'Klaim tersebut tidak didukung bukti ilmiah yang kuat.', 'MITOS', 'Kementerian Kesehatan; WHO', '2026-11-25 08:01:00'),
(3, 2, 'user', 'Apakah konsumsi gula berlebihan berdampak buruk?', NULL, NULL, '2026-11-26 09:00:00'),
(4, 2, 'assistant', 'Konsumsi gula berlebihan dapat meningkatkan risiko masalah kesehatan.', 'FAKTA', 'WHO; Kementerian Kesehatan', '2026-11-26 09:01:00'),
(5, 3, 'user', 'Apakah makan malam selalu menyebabkan kenaikan berat badan?', NULL, NULL, '2026-11-26 10:00:00'),
(6, 3, 'assistant', 'Kenaikan berat badan dipengaruhi total asupan energi dan aktivitas, bukan semata-mata jam makan.', 'MITOS', 'Kementerian Kesehatan', '2026-11-26 10:01:00'),
(7, 4, 'user', 'Apakah serat penting untuk pencernaan?', NULL, NULL, '2026-11-27 11:00:00'),
(8, 4, 'assistant', 'Serat membantu menjaga fungsi pencernaan.', 'FAKTA', 'WHO; NHS', '2026-11-27 11:01:00'),
(9, 5, 'user', 'Apakah MSG selalu berbahaya?', NULL, NULL, '2026-11-28 12:00:00'),
(10, 5, 'assistant', 'Pernyataan bahwa MSG selalu berbahaya terlalu menyederhanakan bukti yang tersedia.', 'MITOS', 'BPOM; FDA', '2026-11-28 12:01:00'),
(11, 6, 'user', 'Apakah sarapan dapat menjadi bagian pola makan sehat?', NULL, NULL, '2026-11-29 07:00:00'),
(12, 6, 'assistant', 'Sarapan dapat membantu memenuhi kebutuhan energi dan zat gizi, bergantung pada pilihan makanannya.', 'FAKTA', 'Kementerian Kesehatan', '2026-11-29 07:01:00');
