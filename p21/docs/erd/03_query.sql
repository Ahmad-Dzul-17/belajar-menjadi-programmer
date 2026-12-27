-- 03_query.sql
-- Kumpulan query aplikasi Panganara
-- Jalankan setelah 01_skema.sql dan 02_data.sql

USE panganara;

-- 1. Pertanyaan bisnis: Tampilkan riwayat pesan beserta pemilik akun dan judul sesi.
-- Fitur/halaman: Detail riwayat Cek Fakta.
-- Perkiraan hasil pada data contoh: 12 baris.
SELECT
    u.name AS nama_pengguna,
    fcs.id AS session_id,
    fcs.title AS judul_sesi,
    fcm.role,
    fcm.message,
    fcm.verdict,
    fcm.sources,
    fcm.created_at
FROM users AS u
JOIN fact_check_sessions AS fcs ON fcs.user_id = u.id
JOIN fact_check_messages AS fcm ON fcm.session_id = fcs.id
ORDER BY fcs.created_at, fcm.created_at;


-- 2. Pertanyaan bisnis: Siapa pengguna yang belum pernah menggunakan fitur Cek Fakta?
-- Fitur/halaman: Dashboard/admin, daftar pengguna belum aktif.
-- Perkiraan hasil pada data contoh: 1 baris.
SELECT
    u.id,
    u.name,
    u.email
FROM users AS u
LEFT JOIN fact_check_sessions AS fcs ON fcs.user_id = u.id
WHERE fcs.id IS NULL;


-- 3. Pertanyaan bisnis: Pengguna mana yang memiliki minimal dua sesi Cek Fakta?
-- Fitur/halaman: Statistik penggunaan Cek Fakta.
-- Perkiraan hasil pada data contoh: 2 baris.
SELECT
    u.id,
    u.name,
    COUNT(fcs.id) AS jumlah_sesi
FROM users AS u
JOIN fact_check_sessions AS fcs ON fcs.user_id = u.id
GROUP BY u.id, u.name
HAVING COUNT(fcs.id) >= 2
ORDER BY jumlah_sesi DESC;


-- 4. Pertanyaan bisnis: Tampilkan pengguna yang jumlah sesinya di atas rata-rata seluruh pengguna.
-- Fitur/halaman: Analitik aktivitas pengguna.
-- Perkiraan hasil pada data contoh: 2 baris.
SELECT
    u.id,
    u.name,
    COUNT(fcs.id) AS jumlah_sesi
FROM users AS u
JOIN fact_check_sessions AS fcs ON fcs.user_id = u.id
GROUP BY u.id, u.name
HAVING COUNT(fcs.id) > (
    SELECT AVG(jumlah_sesi)
    FROM (
        SELECT COUNT(fcs2.id) AS jumlah_sesi
        FROM users AS u2
        LEFT JOIN fact_check_sessions AS fcs2 ON fcs2.user_id = u2.id
        GROUP BY u2.id
    ) AS rata_rata_sesi
);


-- 5. Pertanyaan bisnis: Tampilkan profil personalisasi setiap pengguna.
-- Fitur/halaman: Personalisasi profil pengguna.
-- Perkiraan hasil pada data contoh: 5 baris.
SELECT
    u.id,
    u.name,
    u.email,
    up.allergies,
    up.health_conditions,
    up.goal,
    up.avoid_foods,
    up.nutrition_needs
FROM users AS u
LEFT JOIN user_profiles AS up ON up.user_id = u.id
ORDER BY u.id;


-- 6. Pertanyaan bisnis: Berapa jumlah hasil dengan setiap verdict Cek Fakta?
-- Fitur/halaman: Ringkasan statistik Cek Fakta.
-- Perkiraan hasil pada data contoh: 2 baris.
SELECT
    verdict,
    COUNT(*) AS jumlah_hasil
FROM fact_check_messages
WHERE role = 'assistant'
  AND verdict IS NOT NULL
GROUP BY verdict
ORDER BY jumlah_hasil DESC;


-- 7. Pertanyaan bisnis: Tampilkan sesi beserta jumlah pesan di dalamnya.
-- Fitur/halaman: Daftar riwayat percakapan Cek Fakta.
-- Perkiraan hasil pada data contoh: 6 baris.
SELECT
    fcs.id,
    fcs.title,
    fcs.created_at,
    COUNT(fcm.id) AS jumlah_pesan
FROM fact_check_sessions AS fcs
LEFT JOIN fact_check_messages AS fcm ON fcm.session_id = fcs.id
GROUP BY fcs.id, fcs.title, fcs.created_at
ORDER BY fcs.created_at DESC;
