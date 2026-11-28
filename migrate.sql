USE `task_remind`;
SET FOREIGN_KEY_CHECKS = 0;

-- Perbaikan: MySQL tidak mendukung IF NOT EXISTS untuk ADD COLUMN secara langsung.
-- Gunakan ALTER TABLE biasa, abaikan error jika kolom sudah ada.
ALTER TABLE `users` ADD COLUMN `phone` VARCHAR(30) DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN `gender` ENUM('Male','Female','Other') DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN `dob` DATE DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN `shop_name` VARCHAR(100) DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN `last_seen_at` DATETIME DEFAULT NULL;

-- Pastikan tabel backup_logs punya status ENUM yang sesuai
ALTER TABLE `backup_logs` MODIFY COLUMN `status` ENUM('Pending','Sukses','Gagal') NOT NULL DEFAULT 'Pending';
ALTER TABLE `backup_logs` MODIFY COLUMN `file_size` VARCHAR(20) DEFAULT NULL;

SET FOREIGN_KEY_CHECKS = 1;