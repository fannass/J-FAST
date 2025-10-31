# 🧠 Rebranding JogjaCare → J-FAST (Jogja Fastabiqul Khairat)

## 🎯 Tujuan
Melakukan rebranding total proyek web Laravel bernama **JogjaCare** menjadi **J-FAST (Jogja Fastabiqul Khairat)** dengan identitas visual, warna, dan logo baru yang sesuai dengan nilai islami, profesional, dan futuristik.

---

## ⚙️ Instruksi Rebranding untuk AI Agent

### 1. General Rebranding
- Ganti semua teks dan label yang mengandung “JogjaCare” menjadi “J-FAST (Jogja Fastabiqul Khairat)”.
- Perbarui meta title, favicon alt text, dan deskripsi di semua file Blade utama (misal: `layouts/app.blade.php`, `layouts/main.blade.php`).
- Ubah deskripsi brand di bagian About atau Footer menjadi:
  > "J-FAST (Jogja Fastabiqul Khairat) – Layanan Informasi Perawatan dan Relaksasi Berbasis Web di Yogyakarta. Mengusung semangat Fastabiqul Khairat untuk kebaikan melalui inovasi digital dan kesehatan holistik."

---

### 2. Logo Update
- Lokasi logo baru:
  ```
  C:\laragon\www\jogjacarekel10\public\img\logo terbaru\
  ```
- Gunakan:
  - `newlogo(withtext).png` → logo utama untuk navbar dan header.
  - `newlogo(logoonly).png` → ikon favicon atau logo versi mobile.
  - `newlogo(withtext&desc).png` → logo untuk halaman about/footer.
- Ganti semua referensi logo lama (misal `/img/logo.png`, `/img/jogjacare.png`) ke path logo baru.

---

### 3. Color Scheme
- Warna utama baru:
  ```
  #2B6D59
  ```
- Gunakan variasi berikut untuk tema konsisten:
  - Secondary tone: `#3E8E72`
  - Accent tone: `#E6F4EF`
- Terapkan warna utama di:
  - Navbar dan tombol utama
  - Link aktif dan hover
  - Highlight elemen penting

---

### 4. Typography & UI Refinement
- Gunakan font modern seperti **Poppins**, **Inter**, atau **Nunito**.
- Pertahankan gaya minimalis dengan sudut membulat dan ruang putih yang proporsional.
- Pastikan kontras warna tetap baik dan ramah pengguna.

---

### 5. Semantic & Config Updates
- Ubah di file `.env`:
  ```
  APP_NAME=J-FAST
  ```
- Perbarui dokumentasi dan file `README.md` agar mencerminkan nama dan identitas baru.

---

### 6. Optional Enhancement (Jika Ada SPA / JS Framework)
- Perbarui title tab browser menjadi:  
  **“J-FAST | Fastabiqul Khairat in Wellness & Care”**
- Pastikan logo dan warna baru terintegrasi di komponen Vue/React/Blade.

Setelah semua selesai, jalankan:
```
npm run dev
```
atau
```
npm run build
```

---

## 📄 Output yang Diharapkan
- Semua tampilan web menampilkan nama **J-FAST** dan warna dasar **#2B6D59**.
- Logo baru aktif di seluruh halaman.
- Branding konsisten di layout, meta tag, dan dokumentasi proyek.
