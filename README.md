# NutriDecision — SPK Pemilihan Makanan Sehat (SAW)

Aplikasi web Sistem Pendukung Keputusan berbasis PHP 8 dan MySQL untuk membandingkan alternatif makanan berdasarkan kriteria kandungan nutrisi. Tampilan diperbarui dengan desain responsif, navigasi modern, ringkasan dashboard, dan visualisasi nilai perankingan.

## Persyaratan
- Windows 10/11
- XAMPP (Apache dan MySQL)
- PHP 8.x
- Browser modern

## Instalasi
1. Ekstrak folder `SPK_Makanan_Sehat_SAW` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih **Import**, lalu impor file `database.sql`.
5. Buka `http://localhost/SPK_Makanan_Sehat_SAW/`.
6. Masuk dengan akun demo: **admin** / **admin123**.

> Catatan: `database.sql` membuat ulang tabel (DROP TABLE). Impor ulang akan menghapus data aplikasi yang sudah ada. Simpan cadangan database sebelum impor ulang.

## Fitur
- Login admin dan pengelolaan sesi.
- Dashboard ringkasan jumlah alternatif, kriteria, dan total bobot.
- CRUD alternatif makanan dan nilai nutrisinya.
- Pengaturan bobot serta atribut benefit/cost.
- Perhitungan normalisasi SAW dan hasil ranking otomatis.
- Tampilan responsif untuk desktop, tablet, dan ponsel.

## Kriteria awal
| Kode | Kriteria | Bobot | Atribut |
|---|---|---:|---|
| PRO | Protein | 0,25 | Benefit |
| SER | Serat | 0,20 | Benefit |
| KAL | Kalori | 0,20 | Cost |
| GUL | Gula | 0,20 | Cost |
| LEM | Lemak | 0,15 | Cost |
| | **Total** | **1,00** | |

## Rumus SAW
- Benefit: `rij = xij / max(xij)`
- Cost: `rij = min(xij) / xij`
- Nilai preferensi: `Vi = Σ(wj × rij)`

Alternatif dengan nilai `Vi` paling tinggi menempati peringkat pertama.

## Catatan akademik
Nilai nutrisi bawaan di database adalah **data contoh untuk demonstrasi aplikasi**, bukan dataset terverifikasi dan bukan saran medis. Untuk laporan akhir, ganti atau validasi nilai menggunakan dataset/sumber yang disetujui dosen. Pastikan ukuran porsi dan satuan konsisten untuk seluruh alternatif.
