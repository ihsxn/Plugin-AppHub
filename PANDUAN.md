# Manajemen Aplikasi 1.2.1 untuk ihsanh.com

**Mulai dengan salinan situs.** Paket disiapkan untuk Stories 1.37.13 dan Botble Core 7.6.13. Uji lokal memakai PHP 8.5.13, Laravel 13.46.0 dan SQLite. Aktivasi pada Botble, MySQL dan hosting asli masih perlu diuji. Composer menolak pemasangan baru Laravel 13.42.0 dalam uji sebelumnya. Periksa pembaruan yang didukung pengembang CMS dan audit paket situs sebelum peluncuran.

## Tiga berkas yang dipakai

| Nama | Tempat pemakaian |
| --- | --- |
| `manajemen-aplikasi-1.2.1.zip` | Ekstrak melalui File Manager cPanel di folder plugin Botble. |
| `Pena-Markdown-Setup-1.3.1.exe` | Unggah utuh ke **Pena Markdown → Tambah rilis**. Ukurannya 108,11 MiB. |
| `Isi-Wali-Kelas-v2.0.3-win-x64.zip` | Unggah utuh ke **Isi Wali Kelas → Tambah rilis**. Ukurannya 65,38 MiB. |

**Kedua aplikasi Windows belum ditandatangani.** Gunakan salinan uji milik sendiri. Sebelum distribusi umum, siapkan penandatanganan Windows dan uji identitas penerbit, terutama untuk installer yang diperbarui otomatis. Periksa ulang hash setiap kali membangun atau menandatangani berkas. Jangan menonaktifkan perlindungan Windows.

## Pasang plugin

1. Cadangkan database dan berkas situs, termasuk `storage/app/manajemen-aplikasi` jika ada. Pastikan salinan situs mempunyai penyimpanan, database dan cache sendiri.
2. Di **Administrasi Platform → Informasi Sistem**, periksa ekstensi ZIP, Fileinfo dan Mbstring, izin tulis penyimpanan serta nilai efektif batas unggahan dan POST. Konfigurasi opsi B yang dituju memakai 128M untuk keduanya, memori 256M, waktu input dan eksekusi masing-masing 300 detik. Matikan tampilan kesalahan dan debug. Pastikan ada ruang penyimpanan untuk berkas sementara dan semua arsip.
3. Pastikan direktori publik situs tidak memuat `storage/app/manajemen-aplikasi`. Jangan menautkan folder itu ke Media atau direktori publik. Periksa dukungan unggahan EXE dengan penyedia hosting tanpa menonaktifkan perlindungan server.
4. Jika versi 1.0.0, 1.1.0 atau 1.2.0 sudah terpasang, cadangkan folder plugin lama di luar direktori publik lalu nonaktifkan plugin. Di **File Manager**, cari direktori Botble yang berisi `platform` dan `storage`. Ekstrak ZIP plugin di `platform/plugins` dan perbarui berkas plugin. Pastikan alamatnya tepat `platform/plugins/manajemen-aplikasi/plugin.json`. Hindari folder ganda dan jangan menghapus data lama. Versi 1.2.1 tidak menambah tabel atau kolom dibanding 1.2.0.
5. Buka **Plugin → Manajemen Aplikasi → Aktifkan**. Periksa kedua tabel `ma_applications` dan `ma_releases` sesuai awalan tabel situs. Migrasi kedua menambahkan metode, ikon, persyaratan sistem dan SHA-512. Jika kolom belum terbentuk, hentikan pengujian dan periksa migrasi serta log CMS. Jangan menerbitkan berkas saat skema belum lengkap.
6. Buka **Manajemen Aplikasi**. Isi Wali Kelas dan Pena Markdown sudah tersedia. Aktivasi pertama tidak menerbitkan paket. Pada pemasangan ulang, cocokkan riwayat dan versi aktif dengan cadangan.
7. Untuk peran yang dipercaya, beri izin **Manajemen Aplikasi** untuk melihat daftar dan riwayat. Tambahkan **Tambah aplikasi**, **Kelola draf**, **Ubah informasi publik**, atau **Terbitkan dan pulihkan rilis** sesuai tugas. Izin berlaku untuk semua aplikasi. Batasi akses penerbit karena installer akan didistribusikan ke komputer pengguna.
8. Gunakan HTTPS. Periksa benturan alamat dengan halaman tema, aturan bahasa, folder fisik, Apache dan CDN. Kecualikan halaman katalog, halaman aplikasi, informasi pembaruan, serta unduhan dari cache halaman dan CDN.

## Tambahkan menu Download Aplikasi

1. Buka **Manajemen Aplikasi → Tambahkan Download Aplikasi ke menu situs**. Salin alamat katalog yang ditampilkan. Gunakan alamat salinan situs selama pengujian.
2. Di **Tampilan → Menu**, edit menu utama. Pilih **Tautan Kustom**, isi nama **Download Aplikasi** dan tempel alamat katalog. Klik **Tambahkan ke Menu**, atur posisi dan simpan. Jika sudah ada, cukup periksa alamatnya. Plugin mempertahankan susunan navigasi tema.
3. Buka menu dari jendela privat. Sebelum rilis pertama, katalog kosong dan halaman detail belum tersedia (404). Setelah rilis terbit, klik **Unduh ZIP** atau **Unduh EXE** untuk langsung mengambil berkas dari hosting. Klik nama aplikasi untuk melihat panduan dan SHA-256.

Untuk situs utama, alamat katalog yang dituju adalah `https://ihsanh.com/aplikasi`. Gunakan alamat katalog tetap agar menu tidak perlu diubah setiap kali ada versi baru. [Panduan menu Botble](https://docs.botble.com/cms/theme-development/menu.html).

## Pemeriksaan sebelum dibuka untuk umum

- Setelah memperbarui plugin, bersihkan cache tampilan dan rute lewat CMS. Periksa rilis yang sudah aktif. Plugin tidak menonaktifkan atau memindai ulang seluruh arsip lama saat dipasang. Setiap unggahan, penerbitan dan pemulihan menjalani pemeriksaan format, termasuk struktur awal program Windows. Draf lama yang ditolak perlu diganti dengan paket yang sesuai.
- Pindai berkas dengan antivirus yang diperbarui, cocokkan SHA-256 dengan sumber tepercaya dan periksa tanda tangan penerbit. Pisahkan hak unggah dan publikasi jika ada beberapa pengelola.
- Periksa kuota dan pembatasan permintaan di hosting. Setiap unduhan membaca berkas untuk memverifikasi SHA-256 dan menggunakan bandwidth hosting. Pastikan pembatasan tidak memblokir pembaruan aplikasi. Uji dari luar akun admin sebelum memasang di situs utama.

## Terbitkan melalui admin

1. Buka aplikasi, pilih **Edit informasi aplikasi** dan periksa persyaratan, deskripsi, ikon, cara memasang serta keterangan penerbit. Perubahan informasi langsung terlihat setelah disimpan. Ikon opsional memakai PNG maksimal 512 × 512 piksel dan 128 KiB.
2. Pilih **Tambah rilis**, isi nomor versi paket yang sebenarnya, tanggal WIB, catatan dan satu berkas. Pilih **Simpan draf**. Jika koneksi putus, periksa riwayat sebelum mengulang.
3. Cocokkan SHA-256, versi dan ukuran. Untuk menghitung SHA-256 di folder paket gunakan PowerShell.

```powershell
Get-FileHash -Algorithm SHA256 -LiteralPath '.\Pena-Markdown-Setup-1.3.1.exe'
Get-FileHash -Algorithm SHA256 -LiteralPath '.\Isi-Wali-Kelas-v2.0.3-win-x64.zip'
```

4. Jika ada perbedaan, periksa sumber berkas dan pilih **Edit draf**. Setelah cocok, pilih **Terbitkan** pada salinan situs. Periksa halaman, informasi pembaruan dan unduhan lewat jendela privat tanpa akun admin. Cocokkan kembali SHA-256 berkas hasil unduhan.
5. Jika perlu kembali, buka **Riwayat → Tinjau pemulihan → Aktifkan kembali**. Hanya aplikasi pilihan yang berubah. Komputer pengguna yang sudah memasang versi lebih baru tidak diturunkan otomatis. Perbaikan berikutnya harus memakai nomor lebih tinggi dari semua versi yang telah terbit.

### Alamat yang perlu diperiksa

| Alamat relatif | Perilaku |
| --- | --- |
| `/aplikasi` | Katalog hanya memuat aplikasi dengan rilis aktif. |
| `/isi-wali-kelas/` dan `/pena-markdown/` | Halaman unduhan. Peralihan halaman ke alamat tanpa garis miring akhir boleh terjadi. |
| `/isi-wali-kelas/versi.json` | HTTP 200 langsung, JSON UTF-8, maksimal 8.192 byte dalam 10 detik. Contoh `{"versi":"2.0.3","catatan":"Memeriksa respons pembaruan sebelum memberi tahu pengguna."}`. |
| `/pena-markdown/latest.yml` | Dibuat otomatis dari rilis. Memuat versi, catatan, lokasi EXE, ukuran dan SHA-512. Format JSON yang bisa dibaca parser YAML Electron. |
| `/pena-markdown/unduh/1.3.1/Pena-Markdown-Setup-1.3.1.exe` | Mengirim installer jika 1.3.1 aktif. |
| `/isi-wali-kelas/unduh/2.0.3` | Mengirim ZIP jika 2.0.3 aktif. |

Informasi pembaruan harus langsung dapat dibaca tanpa login, cookie wajib atau pengalihan. Draf dan rilis tak dikenal menghasilkan HTTP 404 untuk unduhan. Tautan arsip menghasilkan 410. Berkas hilang atau berbeda ukuran menghasilkan 503. Halaman, katalog dan informasi versi memeriksa ukuran serta SHA-256 paket. Installer juga harus cocok dengan SHA-512. Ketidakcocokan menghentikan informasi pembaruan dan unduhan. Di Linux, hasil verifikasi yang berhasil dapat digunakan kembali hingga lima menit selama identitas, ukuran, waktu perubahan dan hash acuan tetap. Setiap penerbitan, pemulihan dan unduhan memeriksa ulang berkas secara penuh.

## Beralih dari versi lama

- **Pena Markdown 1.2.0 dan sebelumnya.** Karena token GitHub pernah disertakan dalam aplikasi lama, cabut token itu bila masih aktif. Jangan menaruh token pengganti di sumber atau build. Simpan dokumen, tutup aplikasi, lalu pasang installer 1.3.1 secara manual sekali. Repositori tetap dapat bersifat privat.
- **Pena Markdown 1.3.0.** Sesudah versi 1.3.1 resmi diterbitkan, pilih Periksa pembaruan. Verifikasi asal installer sebelum memasangnya.
- **Pena Markdown 1.3.1.** Sekitar dua detik sesudah dibuka, aplikasi memeriksa ihsanh.com. Saat versi lebih baru tersedia, pilih **Unduh pembaruan** atau **Nanti**. Setelah selesai mengunduh, pilih **Pasang sekarang** atau biarkan pemasangan berjalan saat aplikasi ditutup. Simpan semua dokumen terlebih dahulu. Pemeriksaan manual tetap tersedia pada menu Berkas.
- **Isi Wali Kelas 2.0.0 dan 2.0.1.** Gunakan menu **Tentang → Periksa pembaruan** atau unduh paket 2.0.3 secara manual. Tutup versi lama dan ekstrak paket ke folder baru.
- **Isi Wali Kelas 2.0.2 dan 2.0.3.** Saat jendela pertama tampil, aplikasi memeriksa versi tanpa mengirim PDF, nama guru atau NIP. Jika tersedia versi baru ketika jendela aktif, pilih **Buka halaman unduhan** atau **Nanti**. Penggantian EXE tetap manual.
- Ketika offline atau versi sudah sama, tidak ada pop-up otomatis. Kedua build memakai alamat produksi ihsanh.com. Pengujian pembaruan langsung di salinan situs memerlukan build uji dengan alamat salinan. Jangan menerbitkan nomor versi palsu untuk mencoba pop-up.

## Tambah aplikasi lain

Pilih **Tambah aplikasi**, tentukan alamat permanen seperti `catatan-guru`, lalu isi informasi aplikasi. Halamannya akan tersedia di `/aplikasi/catatan-guru`. Pilih metode sesuai program. Program lain perlu mendukung pemeriksaan pembaruan sendiri agar dapat menampilkan pop-up.

| Metode | Berkas dan cara kerja |
| --- | --- |
| Unduhan ZIP | Program Windows portabel dengan satu EXE di tingkat teratas dan berkas .txt. |
| ZIP dan versi JSON | Struktur ZIP sama. Program membaca `versi.json` di bawah alamat aplikasi. Isi Wali Kelas perlu EXE dengan nama persis `Isi Wali Kelas.exe`. |
| Electron Windows (NSIS) | Installer Windows dengan nama berakhiran `-1.3.1.exe` untuk versi 1.3.1, sesuaikan untuk versi lain. Gunakan penyedia generic dengan URL halaman diakhiri / dan unduhan penuh. Plugin membuat `latest.yml` sendiri. Tidak perlu mengunggah .blockmap. |

Satu berkas maksimal 120 MiB. ZIP tanpa sandi, maksimal 512 entri dan 512 MiB setelah dekompresi. Gunakan versi tiga angka tanpa awalan v dan catatan maksimal 400 unit UTF-16. Tanggal mendatang hanya bisa disimpan sebagai draf. Pastikan berkas berasal dari build yang benar. Pemeriksaan format dan hash tidak membuktikan identitas penerbit, versi internal atau ketiadaan malware. Jangan sertakan data siswa, kunci atau kode sumber.

Jika unggahan gagal, periksa kuota, batas server, sesi dan log Laravel. Cari kejadian `ma.publish.failed` atau `ma.cleanup.failed`. Periksa versi aktif sebelum mengulang. Bila perlu, pulihkan arsip yang masih utuh. Nonaktifkan plugin untuk menghentikan layanannya. Kode plugin mempertahankan tabel dan berkas, tetapi tetap cadangkan sebelum perubahan.

Acuan pengelola meliputi [struktur plugin Botble](https://docs.botble.com/cms/plugin-structure.html), [pembaruan Electron](https://www.electron.build/docs/features/auto-update/), [pengelolaan token GitHub](https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/managing-your-personal-access-tokens) dan [unggahan berkas OWASP](https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html).
