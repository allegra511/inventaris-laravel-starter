# Update Fitur Karyawan dan Persetujuan Permintaan

## Perubahan
- Menambahkan role `karyawan`.
- Admin dapat membuat, mengedit, dan menghapus akun Karyawan.
- Karyawan dapat melihat stok, mengajukan permintaan barang, dan melihat status permintaan miliknya.
- Admin/Petugas Gudang dapat menyetujui atau menolak permintaan.
- Permintaan yang disetujui dapat dikonfirmasi penyerahannya. Stok baru berkurang pada tahap konfirmasi penyerahan dan sistem membuat catatan `stock_outs`.
- Karyawan tidak dapat mengakses transaksi barang masuk/keluar, data supplier/kategori, atau riwayat transaksi internal.

## Status permintaan
- `pending`: menunggu pemeriksaan.
- `approved`: disetujui, menunggu penyerahan fisik.
- `rejected`: ditolak.
- `completed`: barang sudah diserahkan dan stok sudah dikurangi.

## Akun demo
Semua password demo adalah `password` (hanya untuk lingkungan lokal):
- Admin: `admin@inventaris.test`
- Petugas Gudang: `gudang@inventaris.test`
- Karyawan: `karyawan@inventaris.test`

## Menjalankan update
Jalankan migrasi baru di root project (folder yang berisi `docker-compose.yml`):

```bash
docker compose up -d --build
docker compose exec app php artisan migrate --seed
```

Jika akun demo belum ada, `--seed` akan membuatnya tanpa menghapus data inventaris yang sudah ada.

## Catatan
Jangan menjalankan `migrate:fresh` pada database berisi data penting karena perintah tersebut menghapus dan membuat ulang seluruh tabel.
