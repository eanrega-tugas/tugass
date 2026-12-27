# Salinan sesi AI untuk asesmen — BelanjaMudah

Catatan: Dokumen ini merangkum bagian sesi yang digunakan untuk menentukan dan membangun aplikasi. Tidak ada kata sandi atau token akses yang digunakan.

## Instruksi tugas dari mahasiswa
"Kerjakan secara perorangan.

Pilih satu masalah nyata dalam kegiatan sehari-hari. Jelaskan siapa yang mengalaminya dan apa yang ingin mereka lakukan dengan lebih mudah. Buat aplikasi web PHP dengan satu fitur utama yang menjawab kebutuhan itu. Anda boleh memakai Freebuff atau LLM lain. Buat agar fitur utama dapat langsung dicoba tanpa login ke aplikasi. Gunakan data contoh jika fitur memerlukan data.

Kumpulkan tautan repositori GitHub berisi kode dan cara menjalankan aplikasi. Sertakan bukti fitur berjalan atau tautan aplikasi yang sudah bisa dibuka.

Jika memakai Freebuff atau LLM lain untuk Tugas, UTS, atau UAS, lampirkan salinan sesi chat yang digunakan untuk asesmen tersebut. Jika file sesi chat terlalu besar untuk dilampirkan, cantumkan tautan langsung ke file tersebut di GitHub yang dapat dibuka dosen. Samarkan kata sandi atau token akses dengan [disembunyikan] pada salinan yang dikumpulkan."

## Keputusan rancangan dari AI
Dipilih masalah perencanaan belanja kebutuhan harian. Pengguna yang menyusun belanja sering perlu menjumlahkan harga barang dan kuantitas secara manual. Aplikasi bernama **BelanjaMudah** dibuat agar pengguna dapat memasukkan nama barang, jumlah, dan harga satuan, kemudian melihat subtotal dan total perkiraan biaya secara otomatis.

## Implementasi yang dihasilkan
- Aplikasi PHP tanpa login.
- Satu fitur utama: daftar belanja dengan perhitungan subtotal dan total otomatis.
- Data contoh dimuat saat pertama kali dijalankan.
- Data disimpan pada `data/items.json`.
- Validasi nama barang, jumlah, dan harga.
- Cara menjalankan aplikasi dicantumkan pada `README.md`.

## Catatan verifikasi
Aplikasi perlu dijalankan pada lingkungan PHP untuk mengambil screenshot bukti fitur berjalan. Tautan GitHub dan tautan hosting publik harus ditambahkan setelah repositori dibuat dan aplikasi diunggah. AI tidak memiliki akses ke akun GitHub pengguna sehingga tidak mengklaim repositori atau hosting sudah dipublikasikan.
