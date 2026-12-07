# Panduan Instalasi & Menjalankan — Website Pelatihan (WordPress + Astra)

Panduan ini untuk menyiapkan ulang website ini di komputer/server baru, dari nol
hingga bisa diakses di browser.

## Repository

| Repo | Isi | URL |
|------|-----|-----|
| **astra-wordpress-demo** | Demo lengkap: database (bersih) + media + plugin custom | https://github.com/IchwanDwiNursid/astra-wordpress-demo |
| **widget-custom-elementor** | Plugin widget custom (kode saja) | https://github.com/IchwanDwiNursid/widget-custom-elementor |

> Untuk mereproduksi tampilan **persis sama**, gunakan repo **astra-wordpress-demo** —
> lihat "Cara Cepat (Restore dari Repo Demo)" di bawah.

### Bukti Tampilan

| Halaman | Tampilan |
|---------|----------|
| Beranda — hero + pencarian/filter | ![Beranda](../screenshots/01-beranda-hero.png) |
| Daftar pelatihan + footer | ![Daftar pelatihan](../screenshots/02-daftar-pelatihan-footer.png) |
| Detail pelatihan (tabs + form) | ![Detail pelatihan](../screenshots/03-detail-pelatihan.png) |
| Form pendaftaran bertahap | ![Form pendaftaran](../screenshots/04-form-pendaftaran.png) |

---

## 1. Spesifikasi yang Dibutuhkan

Website ini diuji berjalan dengan versi berikut:

| Komponen | Versi |
|----------|-------|
| WordPress | 7.1.5 |
| PHP | 8.1 (ekstensi: mysqli, gd, curl, mbstring, xml, zip, intl) |
| MariaDB / MySQL | MariaDB 10.6 (atau MySQL 5.7+) |
| Web server | Apache (mod_rewrite aktif) atau Nginx |

---

## 2. Plugin yang Harus Terpasang

Plugin pihak ketiga (install dari wp-admin → Plugins → Add New, cari namanya):

| Plugin | Versi | Wajib? | Fungsi |
|--------|-------|--------|--------|
| **Elementor** | 3.32.3 | ✅ Wajib | Page builder utama |
| **Header Footer Elementor** (HFE) | 2.5.2 | ✅ Wajib | Header & footer via Elementor |
| **Astra Sites / Starter Templates** | 4.4.38 | Disarankan | Template desain awal |
| **SureRank** | 1.4.1 | Opsional | SEO |
| **WPForms Lite** | 1.9.8.1 | Opsional | Form kontak/pendaftaran |
| **Akismet** | 5.4 | Opsional | Anti-spam komentar |

Plugin custom buatan sendiri (TIDAK ada di direktori WordPress):

| Plugin | Sumber |
|--------|--------|
| **Widget Custom Elementor** | https://github.com/IchwanDwiNursid/widget-custom-elementor (atau folder `plugins/` di repo demo). Salin ke `wp-content/plugins/` lalu aktifkan. Butuh Elementor aktif. |

### Tema
- **Astra** versi 4.14.3 — install dari **Appearance → Themes → Add New**, cari "Astra", lalu aktifkan.

---

## 3. Cara Cepat (Restore dari Repo Demo) — Rekomendasi

Cara tercepat agar tampilan **sama persis**: pakai repo `astra-wordpress-demo` yang
sudah berisi database, media, dan plugin custom.

```bash
# 1. Clone repo demo
git clone https://github.com/IchwanDwiNursid/astra-wordpress-demo.git
cd astra-wordpress-demo

# 2. Siapkan WordPress 7.1.5 + tema Astra + plugin (lihat bagian 2)

# 3. Buat database
mysql -u root -p -e "CREATE DATABASE wordpress_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Restore database
mysql -u wp_user -p wordpress_db < database/wordpress_db.sql

# 5. Salin media & plugin ke instalasi WordPress
cp -r uploads/*            /var/www/html/wordpress/wp-content/uploads/
cp -r plugins/widget-custom-elementor  /var/www/html/wordpress/wp-content/plugins/

# 6. Ganti URL sesuai server Anda (WP-CLI)
wp search-replace 'http://192.168.1.6/wordpress' 'http://ALAMAT-ANDA/wordpress' --all-tables
```

**Login demo:** `ichwan` / `admin123` (segera ganti setelah login).

Lalu lanjut ke **bagian 4 (Setelah Instalasi)** untuk aktivasi & regenerasi.

> Catatan: database di repo demo sudah **dibersihkan** dari password asli, Akismet key,
> kredensial email, dan kunci enkripsi WPForms.

---

## 3b. Langkah Instalasi Manual (dari backup pribadi)

### 3.1. Siapkan file WordPress
```bash
# Letakkan seluruh folder project di root web server
# contoh untuk Apache:
/var/www/html/wordpress
```

### 3.2. Buat database & user
Masuk ke MySQL/MariaDB, lalu:
```sql
CREATE DATABASE wordpress_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'wp_user'@'localhost' IDENTIFIED BY 'ISI_PASSWORD_ANDA';
GRANT ALL PRIVILEGES ON wordpress_db.* TO 'wp_user'@'localhost';
FLUSH PRIVILEGES;
```
> Nama DB, user, dan prefix mengikuti konfigurasi existing: database `wordpress_db`,
> user `wp_user`, table prefix `wp_`.

### 3.3. Restore database
Database inilah yang menyimpan SEMUA konten: halaman Elementor, menu, pengaturan
Astra, dan Additional CSS.

```bash
# Dari file backup .sql
mysql -u wp_user -p wordpress_db < backup-wordpress.sql
```
> File backup DB **tidak** disimpan di repo (berisi data & URL). Minta file
> `backup-wordpress.sql` terbaru dari pemilik project, atau buat dengan:
> `mysqldump -u wp_user -p wordpress_db > backup-wordpress.sql`

### 3.4. Restore folder uploads (media)
Gambar (hero, logo, dll) ada di `wp-content/uploads/` (±29 MB), bukan di database.
Salin folder `uploads` dari backup ke `wp-content/uploads/`.

### 3.5. Atur `wp-config.php`
Pastikan nilai berikut sesuai lingkungan baru:
```php
define( 'DB_NAME', 'wordpress_db' );
define( 'DB_USER', 'wp_user' );
define( 'DB_PASSWORD', 'ISI_PASSWORD_ANDA' );   // rahasia, jangan commit ke git
define( 'DB_HOST', 'localhost' );
$table_prefix = 'wp_';

// PENTING: samakan dengan alamat akses server baru
define( 'WP_HOME',    'http://192.168.1.6/wordpress' );
define( 'WP_SITEURL', 'http://192.168.1.6/wordpress' );
```

### 3.6. Sesuaikan URL jika alamat berubah
Jika server baru memakai IP/domain berbeda, URL lama (`http://192.168.1.6/wordpress`)
tertanam di banyak tempat di database. Perbarui dengan salah satu cara:

- **WP-CLI (disarankan):**
  ```bash
  wp search-replace 'http://192.168.1.6/wordpress' 'http://ALAMAT-BARU' --all-tables
  ```
- **Atau** plugin **Better Search Replace** dari wp-admin.

> Jangan hanya mengganti SQL manual untuk Elementor — data Elementor berbentuk JSON
> ter-escape, jadi gunakan WP-CLI/Better Search Replace agar aman.

### 3.7. Izin folder (Linux)
```bash
sudo chown -R www-data:www-data /var/www/html/wordpress/wp-content
sudo find /var/www/html/wordpress -type d -exec chmod 755 {} \;
sudo find /var/www/html/wordpress -type f -exec chmod 644 {} \;
```

---

## 4. Setelah Instalasi

1. Login ke `http://ALAMAT/wordpress/wp-admin/`.
2. **Plugins** → pastikan semua plugin di bagian 2 **Active**.
3. **Appearance → Themes** → aktifkan **Astra**.
4. **Elementor → Tools → Regenerate Files & Data** (membangun ulang CSS).
5. **Settings → Permalinks** → klik **Save Changes** (memperbaiki URL/rewrite).
6. Buka situs, hard refresh (Ctrl/Cmd + Shift + R).

---

## 5. Verifikasi Berhasil

- Homepage tampil dengan hero + teks mengetik (widget Typing Text).
- Menu "Pelatihan" punya submenu (Program / Daftar Pelatihan).
- Footer perusahaan muncul di bawah.
- Widget custom muncul di Elementor (kategori **Widget Custom**).

---

## 6. Masalah Umum

| Gejala | Penyebab & Solusi |
|--------|-------------------|
| Selalu redirect ke IP lama | Cache browser menyimpan redirect 301 lama. Hapus cache, atau samakan `WP_HOME`/`WP_SITEURL`. |
| Desain Elementor hilang/berantakan | Jalankan **Elementor → Tools → Regenerate Files & Data**, lalu **Settings → Permalinks → Save**. |
| Gambar tidak muncul | Folder `uploads/` belum di-restore, atau URL belum di-search-replace. |
| Widget custom tidak muncul | Plugin **Widget Custom Elementor** belum aktif, atau Elementor belum aktif. |
| Error database connection | Cek DB_NAME/DB_USER/DB_PASSWORD di `wp-config.php`. |

---

## 7. Yang Disimpan di Mana (Ringkasan)

| Bagian | Lokasi | Masuk Git? |
|--------|--------|-----------|
| Kode plugin widget custom | `wp-content/plugins/widget-custom-elementor/` | ✅ Ya ([repo](https://github.com/IchwanDwiNursid/widget-custom-elementor)) |
| WordPress core, Astra, plugin pihak ke-3 | folder masing-masing | ❌ Install ulang |
| Desain halaman, menu, pengaturan Astra, Additional CSS | **Database** | ❌ Backup `.sql` terpisah |
| Gambar/media | `wp-content/uploads/` | ❌ Backup terpisah |
| Password & kunci | `wp-config.php` | ❌ Jangan commit |

---

## 8. Akses Repository

Kedua repo bersifat **publik** — siapa saja bisa clone tanpa login:

```bash
# Demo lengkap (DB + media + plugin)
git clone https://github.com/IchwanDwiNursid/astra-wordpress-demo.git

# Plugin custom saja
git clone https://github.com/IchwanDwiNursid/widget-custom-elementor.git
```

Untuk berkontribusi (push), perlu akses tulis dari pemilik repo (IchwanDwiNursid)
atau fork lalu kirim Pull Request.

---

_Terakhir diperbarui: 2026-12-07._

