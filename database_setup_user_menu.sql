-- SQL untuk menambahkan Menu "User Management" dan Submenu
-- Jalankan query ini di database Anda

-- 1. Tambahkan Menu (jika belum ada menu User Management)
INSERT INTO `user_menu` (id, menu) VALUES 
(3, 'User Management')
ON DUPLICATE KEY UPDATE menu='User Management';

-- 2. Tambahkan Submenu "Daftar User"
INSERT INTO `user_sub_menu` (menu_id, title, url, icon, is_active) VALUES
(3, 'Daftar User', 'admin/daftar_user', 'fas fa-fw fa-users', 1)
ON DUPLICATE KEY UPDATE title='Daftar User', url='admin/daftar_user', icon='fas fa-fw fa-users', is_active=1;

-- 3. Tambahkan akses menu untuk Admin (role_id = 1)
INSERT INTO `user_access_menu` (role_id, menu_id) VALUES
(1, 3)
ON DUPLICATE KEY UPDATE role_id=1;

-- Note: 
-- - Menu ID 3 untuk "User Management" (sesuaikan jika sudah ada menu dengan ID berbeda)
-- - Pastikan tabel user_menu, user_sub_menu, dan user_access_menu sudah ada
-- - role_id = 1 untuk Admin, ubah sesuai kebutuhan jika ingin diakses oleh role lain
