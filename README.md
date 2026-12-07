# Astra WordPress Demo — Website Pelatihan

Repo demo untuk mereproduksi **tampilan website pelatihan** (WordPress + Astra + Elementor)
secara persis. Berisi database, media, dan plugin custom. Ini proyek **latihan**.

> ⚠️ Password & data di dump sudah **dibersihkan** (lihat bagian Login). Jangan pakai
> untuk produksi tanpa mengganti kredensial & secret.

## Ringkasan Pekerjaan

Proyek ini adalah website profil & pendaftaran pelatihan (WordPress + Astra + Elementor)
yang dirancang sepenuhnya oleh **Ichwan** selaku *architect*. Seluruh keputusan
arsitektur sistem, pemilihan *layout*, dan *typography* berada di tangan Ichwan;
pengerjaan kode dilakukan berdasarkan arahan dan keputusan tersebut.

**Lingkup & tanggung jawab**

- **Arsitektur & desain — Ichwan (Architect).** Menentukan struktur halaman, alur
  pengguna, tata letak (*layout*), *typography*, serta spesifikasi setiap komponen dan
  widget custom. Semua *custom plugin* dirancang dan diputuskan oleh Ichwan.
- **Implementasi kode — AI (asisten).** Menuliskan kode sesuai instruksi dan keputusan
  arsitek, tanpa mengambil keputusan desain secara mandiri.

**Komponen paling kompleks — plugin widget custom.**
Bagian tersulit dari proyek ini adalah pembuatan **plugin widget Elementor custom**.
Widget bawaan Elementor dinilai tidak lengkap dan sebagian besar berbayar, sehingga
diputuskan untuk membangun sendiri satu set widget (kategori **Widget Custom**) yang
sesuai kebutuhan: kartu layanan, kartu pelatihan, pencarian & filter, tabs, schedule,
*step progress*, *typing text*, footer, hingga *field input*.

**Validasi form (dummy validation).**
Kode dilengkapi validasi sisi klien yang memeriksa apakah input berupa **email** yang
valid, **nomor HP** yang valid, serta mendeteksi **field wajib yang belum diisi** —
lengkap dengan pesan error yang jelas untuk setiap kasus.

**Prinsip pengerjaan.**
Proyek dibuat **se-*user-friendly* mungkin tanpa mengurangi kualitas maupun efektivitas**:
animasi halus, umpan balik yang jelas, dan komponen yang konsisten di seluruh halaman.

## Isi Repo

```
astra-wordpress-demo/
├── database/wordpress_db.sql          # dump database (sudah dibersihkan)
├── uploads/                           # media: gambar hero, logo, dll (isi wp-content/uploads)
└── plugins/widget-custom-elementor/   # plugin widget custom
```

## Tampilan (Bukti)

Tangkapan layar hasil akhir yang akan Anda dapatkan setelah restore:

| Halaman | Tampilan |
|---------|----------|
| Beranda — hero + pencarian/filter pelatihan | ![Beranda](screenshots/01-beranda-hero.png) |
| Daftar pelatihan + footer | ![Daftar pelatihan & footer](screenshots/02-daftar-pelatihan-footer.png) |
| Detail pelatihan (tabs + form) | ![Detail pelatihan](screenshots/03-detail-pelatihan.png) |
| Form pendaftaran bertahap | ![Form pendaftaran](screenshots/04-form-pendaftaran.png) |

## Yang TIDAK ada di repo (harus diinstall sendiri)

WordPress core, tema Astra, dan plugin pihak ketiga tidak disertakan. Install versi berikut:

| Komponen | Versi | Sumber |
|----------|-------|--------|
| WordPress | 7.1.5 | wordpress.org |
| Tema **Astra** | 4.14.3 | Appearance → Themes → Add New |
| **Elementor** | 3.32.3 | Plugins → Add New |
| **Header Footer Elementor** | 2.5.2 | Plugins → Add New |
| Astra Sites / Starter Templates | 4.4.38 | Plugins → Add New |
| SureRank | 1.4.1 | Plugins → Add New |
| WPForms Lite | 1.9.8.1 | Plugins → Add New |
| Akismet | 5.4 | bawaan |

Lingkungan: **PHP 8.1**, **MariaDB 10.6** (atau MySQL 5.7+), Apache (mod_rewrite aktif).

---

## Cara Restore (langkah demi langkah)

### 1. Siapkan WordPress
Install WordPress 7.1.5 seperti biasa di web server (mis. `/var/www/html/wordpress`).

### 2. Buat database
```sql
CREATE DATABASE wordpress_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'wp_user'@'localhost' IDENTIFIED BY 'PASSWORD_ANDA';
GRANT ALL PRIVILEGES ON wordpress_db.* TO 'wp_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. Restore database
```bash
mysql -u wp_user -p wordpress_db < database/wordpress_db.sql
```

### 4. Restore media
Salin isi folder `uploads/` repo ini ke `wp-content/uploads/` instalasi WordPress Anda.

### 5. Pasang plugin custom
Salin `plugins/widget-custom-elementor/` ke `wp-content/plugins/`.

### 6. Atur `wp-config.php`
```php
define( 'DB_NAME', 'wordpress_db' );
define( 'DB_USER', 'wp_user' );
define( 'DB_PASSWORD', 'PASSWORD_ANDA' );
define( 'DB_HOST', 'localhost' );
$table_prefix = 'wp_';
```

### 7. Ganti URL agar sesuai server Anda
Dump ini memakai URL asli `http://192.168.1.6/wordpress`. Ganti ke alamat Anda:
```bash
# Dengan WP-CLI (disarankan, aman untuk data Elementor)
wp search-replace 'http://192.168.1.6/wordpress' 'http://localhost/wordpress' --all-tables
```
Atau pakai plugin **Better Search Replace** dari wp-admin.

### 8. Aktifkan & regenerasi
1. Login ke `/wp-admin/`.
2. Appearance → Themes → aktifkan **Astra**.
3. Plugins → aktifkan semua plugin di atas + **Widget Custom Elementor**.
4. **Elementor → Tools → Regenerate Files & Data**.
5. **Settings → Permalinks → Save Changes**.
6. Buka situs, hard refresh (Ctrl/Cmd + Shift + R).

---

## Login Demo

| | |
|---|---|
| Username | `ichwan` |
| Password | `admin123` |

> Password & email sudah direset pada dump ini. **Segera ganti** setelah login pertama.

---

## Verifikasi Berhasil

- Homepage menampilkan hero + teks mengetik (widget Typing Text).
- Menu "Pelatihan" punya submenu.
- Footer perusahaan tampil.
- Widget custom muncul di Elementor (kategori **Widget Custom**).

## Catatan Keamanan

Dump ini sudah dibersihkan dari: password asli, Akismet API key, kredensial mailserver,
kunci enkripsi WPForms, dan token layanan. Tetap perlakukan sebagai data latihan.

---

Plugin custom juga punya repo sendiri: https://github.com/IchwanDwiNursid/widget-custom-elementor
