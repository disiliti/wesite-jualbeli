# Toko Digital — OpenWRT One-Installer

Website toko akun/produk digital ringan untuk di-host di STB OpenWRT. Termasuk panel admin, stok, harga, dan placeholder integrasi payment **OkeConnect**.

## Fitur
- Katalog produk responsif (Bootstrap 5).
- Panel admin: tambah/edit/hapus produk, ubah stok & harga.
- Tabel `orders` untuk pencatatan transaksi.
- One-installer untuk OpenWRT.
- Skrip upload langsung ke GitHub.

## Persyaratan (OpenWRT)
- Paket (contoh): `apache2`, `php8`, `php8-cgi`, `php8-mysqli`, `php8-json`, `php8-curl`, `mariadb-server`, `mariadb-client`, `unzip`.
- Penyimpanan cukup di STB.
> Catatan: Nama paket dapat berbeda antar build OpenWRT. Sesuaikan bila perlu (mis. gunakan `uhttpd + php-cgi`).

## Instalasi Lokal di STB
1. Unggah repo ke GitHub (lihat bagian **Upload ke GitHub**).
2. Jalankan one-installer:
   ```sh
   sh -c "$(wget -qO- https://raw.githubusercontent.com/USER/REPO/main/installer.sh)"
   ```
   Ganti `USER/REPO` sesuai GitHub Anda.

## Konfigurasi
- Admin default: `admin` / `admin12345` (ubah segera di environment `ADMIN_PASS_HASH` atau ubah via `config.php`).
- Variabel lingkungan (opsional):
  - `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`
  - `OKE_API_KEY`, `OKE_API_SECRET`
  - `ADMIN_USER`, `ADMIN_PASS_HASH` (bcrypt)
- File penting:
  - `website/config.php` — koneksi DB & kredensial.
  - `website/api/callback.php` — endpoint callback pembayaran (isi sesuai dokumen OkeConnect).
  - `website/scripts/database.sql` — skema DB.

## Upload ke GitHub
Siapkan token dan jalankan:
```sh
export GITHUB_USERNAME=USERNAME_ANDA
export GITHUB_TOKEN=TOKEN_PAT_GITHUB
./upload_to_github.sh nama-repo-anda
```
Setelah push, gunakan one-installer (lihat atas).

## Struktur
```
website/
  assets/{css,js,images}
  api/callback.php
  scripts/database.sql
  index.php, admin.php, login.php, logout.php, config.php
installer.sh
upload_to_github.sh
ONE_INSTALLER.txt
README.md
LICENSE
.gitignore
```

## OkeConnect
Integrasikan sesuai dokumentasi API:
- buat order -> arahkan user ke pembayaran
- tangani notifikasi di `website/api/callback.php`
- verifikasi signature, update `orders.status`, kurangi `products.stock`

## Lisensi
MIT — lihat `LICENSE`.
