# Panduan Menambahkan Menu "Daftar User/Admin" ke Sidebar

## Opsi 1: Melalui SQL Query (Recommended)

Jalankan query berikut di database Anda (via phpMyAdmin atau tools lainnya):

```sql
-- 1. Tambahkan Menu "User Management"
INSERT INTO `user_menu` (menu) VALUES ('User Management');

-- 2. Tambahkan Submenu "Daftar User" dengan menu_id sesuai hasil insert diatas
INSERT INTO `user_sub_menu` (menu_id, title, url, icon, is_active) VALUES
(3, 'Daftar User', 'admin/daftar_user', 'fas fa-fw fa-users', 1);

-- 3. Berikan akses untuk Admin (role_id = 1)
INSERT INTO `user_access_menu` (role_id, menu_id) VALUES (1, 3);
```

**PENTING:** Ganti menu_id (3) sesuai dengan ID yang tergenerate dari insert pertama.

## Opsi 2: Melalui Database Langsung

Jika belum ada menu "User Management", ikuti langkah ini:

1. Buka phpMyAdmin
2. Pilih database apotek
3. Pergi ke tabel `user_menu`
4. Tambahkan record baru dengan:
   - menu: "User Management"

5. Catat ID menu yang baru dibuat (misal: 3)
6. Pergi ke tabel `user_sub_menu`
7. Tambahkan record baru dengan:
   - menu_id: [ID dari step 5]
   - title: "Daftar User"
   - url: "admin/daftar_user"
   - icon: "fas fa-fw fa-users"
   - is_active: 1

8. Pergi ke tabel `user_access_menu`
9. Tambahkan record baru dengan:
   - role_id: 1 (untuk Admin)
   - menu_id: [ID dari step 5]

## Struktur Tabel yang Dibutuhkan

### user_menu

```
- id (int, primary key)
- menu (varchar)
```

### user_sub_menu

```
- id (int, primary key)
- menu_id (int, foreign key)
- title (varchar)
- url (varchar)
- icon (varchar)
- is_active (int)
```

### user_access_menu

```
- id (int, primary key)
- role_id (int)
- menu_id (int)
```

## Setelah Setup

1. Logout dan login kembali dengan akun Admin
2. Menu "User Management" akan muncul di sidebar
3. Klik "Daftar User" untuk masuk ke halaman manajemen user

## Icon yang Tersedia (FontAwesome)

Anda bisa menggunakan icon lain seperti:

- `fas fa-fw fa-users` - Daftar user
- `fas fa-fw fa-user-plus` - Tambah user
- `fas fa-fw fa-user-edit` - Edit user
- `fas fa-fw fa-user-circle` - User profile
- `fas fa-fw fa-cog` - Settings

Sesuaikan dengan preferensi Anda.
