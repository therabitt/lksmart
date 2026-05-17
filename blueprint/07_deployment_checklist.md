# Blueprint 07: Deployment & Checklist Lomba

Saat lomba di LKS, seberapa bagus kode yang kamu buat tidak akan dinilai jika aplikasi tidak bisa berjalan di komputer Juri. Bagian ini memastikan tidak ada hal kecil yang menggagalkan kemenanganmu.

## 1. Checklist Sebelum Mengangkat Tangan (Selesai)
- [ ] **Koneksi Database Bebas Password Root?** (Cek `config/database.php`. Jika di rumah komputermu punya password root MySQL, pastikan dihapus atau diubah menyesuaikan komputer Lomba).
- [ ] **Data Dummy Tersedia?** Juri tidak punya waktu mengetik data dari nol. Pastikan `lksmart.sql` sudah disiapkan dengan minimal 3 barang, 3 user, dan beberapa log transaksi.
- [ ] **Print Window Berjalan?** Pastikan ketika kasir memproses transaksi, jendela Invoice muncul dan perintah `window.print()` dipanggil.
- [ ] **Layout Tidak Pecah (Responsive Dasar)?** Pastikan layout tidak tumpang tindih ketika dibuka di layar dengan resolusi standar (biasanya 1366x768).

## 2. Cara Export Database yang Benar
Jangan mengumpulkan folder htdocs tanpa file SQL-nya!
1. Buka `localhost/phpmyadmin`
2. Pilih database `lksmart`
3. Klik tab **Export**
4. Pilih metode "Quick" dan format "SQL"
5. Simpan file hasil download ke dalam folder `lksmart/database/lksmart.sql`

## 3. Pesan Terakhir
Pahami alur kerja MVC sederhana di atas (meski tidak murni MVC, tapi logikanya dipisah). Jika Juri bertanya, *"Bagaimana caramu menghubungkan front-end kasir dengan database secara real-time?"*, kamu harus siap menjawab:
*"Saya menggunakan event JavaScript `onchange` dan `oninput` untuk memanggil **Fetch API** yang terhubung ke file PHP endpoint, lalu mengembalikan data dalam format **JSON**."*

Selamat berlomba!
