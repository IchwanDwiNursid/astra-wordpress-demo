# Widget Custom Elementor

Plugin WordPress berisi kumpulan widget custom untuk Elementor, dibuat untuk situs pelatihan (tema Astra).

## Daftar Widget

Semua widget muncul di kategori **Widget Custom** pada panel Elementor.

| Widget | Fungsi |
|--------|--------|
| Kartu Layanan | Kartu layanan (ikon/gambar + judul + tombol) |
| Pencarian + Filter | Kolom cari + dropdown filter (form GET) |
| Kartu Pelatihan | Kartu horizontal (gambar + badge + judul + tanggal) |
| Paging | Navigasi halaman; membagi kartu per halaman atau link URL |
| Footer | Footer perusahaan (profil, navigasi, kontak, sosial) |
| Info Box | Kotak info berwarna + ikon |
| Button with Icon | Tombol: ikon di atas, judul + keterangan |
| Icon Text | Ikon di atas + teks (polos) |
| Tabs | Tab horizontal bergaya garis-bawah |
| Checklist Card | Kartu daftar centang, bisa dilipat (collapsible) |
| Schedule | Tabel jadwal (header gelap, kolom fleksibel) |
| Field Input | Field form tunggal + validasi email/HP & wajib |
| Step Progress | Progress bar bertahap + label |
| Typing Text | Teks dengan efek mengetik (typewriter) |

## Struktur

```
widget-custom-elementor/
├── widget-custom-elementor.php   # file utama: daftarkan widget & aset
├── widgets/                      # satu file PHP per widget
└── assets/                       # CSS & JS per widget
```

## Instalasi

1. Salin folder `widget-custom-elementor` ke `wp-content/plugins/`.
2. Aktifkan lewat **Plugins** di wp-admin.
3. Butuh plugin **Elementor** aktif.

## Pengembangan

- Edit kode di folder ini, lalu deploy ke `wp-content/plugins/widget-custom-elementor/`.
- Naikkan nomor versi di header `widget-custom-elementor.php` dan konstanta `WCE_VERSION` setiap rilis (dipakai untuk cache-busting aset).

## Catatan

Desain halaman, pengaturan Astra, dan Additional CSS **tidak** disimpan di repo ini — semuanya berada di database WordPress. Lihat strategi backup DB secara terpisah.
