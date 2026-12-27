# BelanjaMudah

Aplikasi web PHP sederhana untuk membantu orang yang berbelanja kebutuhan harian memperkirakan total biaya sebelum pergi ke kasir.

## Masalah nyata
Orang yang menyusun belanja kebutuhan rumah tangga sering harus menjumlahkan harga barang dan kuantitas secara manual. Hal ini memakan waktu dan membuat perkiraan total belanja sulit dipantau.

## Pengguna dan kebutuhan
- **Pengguna:** siapa pun yang menyusun daftar belanja kebutuhan sehari-hari.
- **Kebutuhan:** memasukkan barang, jumlah, dan harga satuan, lalu mengetahui perkiraan total secara otomatis.

## Fitur utama
- Menambahkan barang ke daftar belanja.
- Menghitung subtotal tiap barang dan total seluruh belanja secara otomatis.
- Menghapus barang atau mengosongkan daftar.
- Dapat langsung dicoba tanpa login.
- Data contoh tersedia saat pertama kali aplikasi dijalankan.

## Teknologi
- PHP 8.0+ (disarankan PHP 8.1+)
- HTML5 dan CSS3
- JSON untuk penyimpanan data sederhana

## Cara menjalankan
1. Pastikan PHP sudah terpasang.
2. Unduh atau clone repositori ini.
3. Buka terminal pada folder proyek.
4. Jalankan perintah:
   ```bash
   php -S localhost:8000
   ```
5. Buka `http://localhost:8000` pada browser.

Alternatif menggunakan XAMPP: salin folder proyek ke `htdocs`, jalankan Apache, lalu buka `http://localhost/BelanjaMudah`.

## Struktur folder
```text
BelanjaMudah/
├── index.php
├── style.css
├── README.md
├── CHAT-LLM.md
└── data/
    └── items.json
```

## Catatan penyimpanan
Daftar disimpan di `data/items.json`. Pastikan folder `data` dapat ditulisi oleh PHP. Data awal berisi contoh beras, telur, dan minyak goreng. Tombol **Kosongkan** menghapus daftar yang sedang tersimpan; data contoh tidak otomatis dimuat ulang setelah file JSON dibuat.

## Bukti fitur
Jalankan aplikasi mengikuti langkah di atas, kemudian ambil screenshot yang memperlihatkan:
1. Halaman awal dengan data contoh dan perkiraan total.
2. Form tambah barang dan hasil setelah barang ditambahkan.
3. Perubahan total setelah barang dihapus.

## Batasan
Aplikasi ini dibuat sebagai demonstrasi tugas individu. Data disimpan lokal dalam satu file JSON dan tidak dirancang untuk penggunaan banyak pengguna secara bersamaan atau data sensitif.
