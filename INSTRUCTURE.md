# INSTRUCTURE — Perbaikan Tampilan Mobile

> **Catatan untuk AI:** Sebelum mengubah apa pun, baca dan pahami seluruh struktur proyek (route, controller, view, layout, komponen, CSS/Tailwind, dan konvensi yang sudah dipakai). Fokus pekerjaan ini adalah **tampilan mobile**. Ikuti gaya kode dan gaya UI yang sudah ada, jangan merusak fitur yang sudah berjalan, dan jangan mengubah logika bisnis. Seluruh warna harus diambil dari **palet/warna yang sudah ada di proyek** (variabel, konfigurasi tema, atau class yang sudah dipakai), jangan memakai kode warna baru yang asal.

---

## Aturan Umum

1. Prioritas utama adalah pengalaman di layar ponsel (viewport sempit, sentuhan jari, bottom bar). Pastikan tampilan tetap rapi di berbagai ukuran layar kecil.
2. Perubahan hanya berlaku untuk halaman beranda/dashboard dan bottom bar role **director** dan **foreman**, sesuai rincian di bawah. Role lain tidak boleh terpengaruh.
3. Jaga konsistensi: spasi, radius, bayangan, tipografi, dan ukuran target sentuh harus selaras dengan komponen yang sudah ada.
4. Tampilan desktop/tablet tidak boleh rusak akibat perubahan ini.
5. Setelah selesai, berikan ringkasan: file yang diubah dan hal yang perlu dicek manual.

---

## 1. Grid Menu Beranda (Director & Foreman)

**Tujuan:** Menu grid di beranda hanya menampilkan tiga menu utama.

- Pelajari grid menu yang saat ini ada di beranda director dan foreman, lalu ubah agar grid hanya berisi:
  1. **Stok Masuk**
  2. **Stok Gudang**
  3. **Stok Keluar**
- Susun ulang layout grid agar tiga menu ini tampil proporsional dan seimbang di layar mobile (tidak ada ruang kosong yang janggal, ukuran kartu/ikon nyaman disentuh, dan teks tidak terpotong).
- Menu lain yang sebelumnya ada di grid dan tidak termasuk ketiga menu di atas **dihapus dari grid**, tetapi pastikan fitur/halamannya tidak hilang dan tetap bisa diakses lewat navigasi yang sesuai.
- **Riwayat Stok Keluar** dikeluarkan dari grid dan dipindahkan menjadi menu di **bottom bar** (lihat poin 2).
- Pastikan setiap menu tetap mengarah ke route yang benar dan sesuai hak akses role masing-masing. Perilaku menu antara director dan foreman harus tetap sesuai peran yang sudah ada.

---

## 2. Bottom Bar — Menu Riwayat Stok Keluar

- Tambahkan **Riwayat Stok Keluar** sebagai menu pada **bottom bar** untuk director dan foreman.
- Periksa isi bottom bar yang sudah ada, lalu susun ulang urutan dan jumlah menu agar tetap rapi, seimbang, dan tidak berdesakan di layar kecil. Jangan sampai ada menu yang terpotong atau terlalu rapat.
- Gunakan ikon dan label yang konsisten dengan menu bottom bar lain dan jelas menggambarkan "riwayat stok keluar".
- Pastikan route, pengecekan role, dan penanda menu aktif bekerja benar, termasuk saat membuka halaman turunan dari riwayat stok keluar (menu tetap tersorot sebagai aktif bila sesuai pola yang ada).

---

## 3. Sliding Summary Beranda Director — Pewarnaan

**Berlaku hanya untuk beranda director** (foreman tidak berubah).

- Ubah **background sliding summary** menjadi **biru**. Gunakan warna biru yang sudah ada di tema/palet proyek agar selaras dengan identitas visual, bukan warna baru.
- **Seluruh konten di dalamnya harus menyesuaikan** dengan background biru tersebut: teks, angka, ikon, label, badge/chip, garis pemisah, indikator slide (dots/pagination), dan tombol atau elemen interaktif di dalam slide.
- Pastikan **kontras dan keterbacaan** tetap baik di semua slide, termasuk teks kecil dan elemen sekunder. Gunakan warna yang sudah ada di palet (misalnya varian terang/putih untuk teks pada latar gelap) dan pertahankan hierarki visual (judul, angka utama, keterangan) tetap terlihat jelas.
- Jika ada slide yang sebelumnya memakai warna aksen berbeda per jenis data, sesuaikan agar tetap bisa dibedakan namun harmonis di atas latar biru.
- Jangan mengubah isi data, urutan slide, atau perilaku sliding (swipe, autoplay, dsb.), hanya tampilannya.

---

## 4. Bottom Bar — Hover & Active yang Lebih Tebal (Director & Foreman)

- Ubah pewarnaan state **hover** dan **active** (menu terpilih) pada bottom bar agar tampil **lebih tebal/lebih tegas** dibanding sekarang, sehingga menu yang sedang dipilih jelas terlihat di layar mobile.
- "Lebih tebal" berarti warna lebih pekat/kuat dan kontras lebih jelas, serta bila sesuai dengan desain yang ada, ikon dan label menu aktif dibuat lebih menonjol (misalnya bobot teks lebih tegas). Gunakan warna dari palet yang sudah ada, dengan intensitas lebih kuat dari yang dipakai sekarang.
- Pastikan perbedaan antara state normal, hover, dan active **jelas dan konsisten** di semua menu bottom bar, untuk director maupun foreman.
- Perhatikan perilaku sentuh di mobile: state hover tidak boleh "menempel" setelah disentuh, dan state active harus tetap terbaca baik.
- Pastikan teks, ikon, dan latar pada state aktif tetap memiliki kontras yang baik.

---

## Checklist Penerimaan

- [ ] Grid beranda director dan foreman hanya berisi Stok Masuk, Stok Gudang, dan Stok Keluar, dengan layout rapi di mobile.
- [ ] Riwayat Stok Keluar tidak lagi ada di grid dan kini menjadi menu di bottom bar director dan foreman.
- [ ] Bottom bar tetap rapi dan seimbang setelah penambahan menu, tanpa teks atau ikon terpotong.
- [ ] Background sliding summary beranda director berwarna biru dan seluruh kontennya menyesuaikan dengan kontras yang baik.
- [ ] Beranda foreman tidak terpengaruh perubahan sliding summary.
- [ ] State hover dan active bottom bar lebih tebal dan jelas untuk director dan foreman.
- [ ] Semua warna berasal dari palet yang sudah ada di proyek.
- [ ] Tampilan desktop dan role lain tidak rusak, dan tidak ada fitur yang hilang.