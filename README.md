# StudiiAI

StudiiAI adalah aplikasi ruang belajar akademik berbasis Laravel yang mengubah materi kuliah menjadi rangkuman PDF, flashcard, kuis, sitasi, rencana belajar, dan sesi tutor AI.

## Fitur utama

- Membaca PDF materi kuliah dan membuat rangkuman beserta penjelasan tiap slide.
- Membuat flashcard atau kuis dari topik yang diberikan.
- Membuat sitasi dengan format APA 7th, MLA 9, IEEE, atau Harvard.
- Menyusun rencana belajar berdasarkan materi, tingkat kesulitan, dan jam belajar harian.
- Berinteraksi dengan tutor AI melalui persona tutor, Socratic, atau dosen.
- Menyimpan riwayat hasil pada halaman aplikasi.

## Teknologi

- Laravel 11
- PHP 8.2+
- SQLite
- Vite 6
- Tailwind CSS 3
- Google Gemini API
- Poppler `pdftotext` untuk ekstraksi teks PDF

## Persyaratan

Pastikan perangkat memiliki:

- PHP 8.2 atau lebih baru beserta ekstensi yang dibutuhkan Laravel
- Composer
- Node.js dan npm
- SQLite
- Perintah `pdftotext` dari paket Poppler

Pada Ubuntu atau Debian, Poppler dapat dipasang dengan:

```bash
sudo apt install poppler-utils
```

Untuk Windows atau macOS, pasang Poppler dan pastikan `pdftotext` dapat dijalankan melalui `PATH`.

## Instalasi

1. Clone repository dan masuk ke folder proyek.

```bash
cd StudiiAI
```

2. Pasang dependensi PHP dan JavaScript.

```bash
composer install
npm install
```

3. Siapkan berkas lingkungan.

```bash
cp .env.example .env
php artisan key:generate
```

4. Buat berkas database SQLite dan jalankan migration.

```bash
touch database/database.sqlite
php artisan migrate
```

## Konfigurasi

Salin atau atur API key Gemini pada berkas `.env`:

```env
GEMINI_API_KEY=your-gemini-api-key
GEMINI_MODEL=gemini-3.5-flash-lite
GEMINI_CHAT_API_KEY=your-gemini-chat-api-key
GEMINI_CHAT_MODEL=gemini-3.5-flash-lite
```

`GEMINI_CHAT_API_KEY` bersifat opsional jika ingin menggunakan API key yang sama dengan `GEMINI_API_KEY`. `GEMINI_CHAT_MODEL` juga dapat dipasang terpisah untuk fitur chat.

Setelah mengubah `.env`, bersihkan cache konfigurasi:

```bash
php artisan config:clear
```

## Menjalankan aplikasi

Untuk menjalankan Laravel dan proses pengembangan Vite sekaligus:

```bash
composer run dev
```

Atau jalankan setiap proses secara terpisah:

```bash
php artisan serve
npm run dev
```

Buka aplikasi melalui URL yang ditampilkan oleh `php artisan serve`, umumnya `http://127.0.0.1:8000`.

## Pengujian

Jalankan seluruh pengujian Laravel:

```bash
php artisan test
```

Jalankan pemeriksaan format PHP dengan Laravel Pint:

```bash
vendor/bin/pint --test
```

## Build produksi

Bangun aset frontend untuk produksi:

```bash
npm run build
```

## Lisensi

Proyek ini menggunakan lisensi MIT, mengikuti lisensi Laravel.
