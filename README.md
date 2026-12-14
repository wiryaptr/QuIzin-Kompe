# QuIzin Kompe

Aplikasi kuis interaktif berbasis web, terinspirasi dari Quizizz/Wayground. Pengguna yang login bisa membuat kuis dan menghostnya di sebuah room, sedangkan guest cukup memasukkan kode room dan nama panggilan untuk ikut bermain.

Proyek akhir mata kuliah Pemrograman Berbasis Platform (PBP).

Demo: [quizinkompe.web.id](https://quizinkompe.web.id)

![Landing Page](docs/screenshots/landing-page.png)

## Daftar Isi

- [Tentang Aplikasi](#tentang-aplikasi)
- [Fitur Utama](#fitur-utama)
- [Alur Penggunaan](#alur-penggunaan)
- [Tampilan Aplikasi](#tampilan-aplikasi)
- [Teknologi](#teknologi)
- [Struktur Folder](#struktur-folder)
- [Struktur Database](#struktur-database)
- [Rute Utama](#rute-utama)
- [Cara Menjalankan](#cara-menjalankan)
- [Konfigurasi Tambahan](#konfigurasi-tambahan)
- [Alur Kerja Tim](#alur-kerja-tim)
- [Tim](#tim)
- [Lisensi](#lisensi)

## Tentang Aplikasi

QuIzin Kompe punya dua peran utama:

- **Host** adalah pengguna yang punya akun. Host membuat kuis, menambahkan soal (manual atau dibantu AI), membuka room, lalu memantau jalannya permainan sampai melihat hasil akhirnya.
- **Pemain** tidak wajib punya akun. Cukup masukkan kode room dan nama panggilan, lalu jawab soal satu per satu. Pemain yang punya akun juga mendapat riwayat pengerjaan yang tersimpan.

Jawaban pemain dicek di server. Kunci jawaban hanya dapat dilihat oleh host pemilik kuis.

## Fitur Utama

- Register, login, dan logout, termasuk login dengan Google dan reset kata sandi
- Buat, edit, dan hapus kuis dan soal (pilihan ganda, 4 opsi, batas waktu per soal)
- Generate soal otomatis dengan AI dari topik yang diisi host (dibatasi 5 permintaan per menit)
- Host membuka room dari kuis dan mendapat kode room
- Guest masuk room dengan kode dan nama panggilan, tanpa akun
- Lobby dan status room (waiting, active, finished)
- Mengerjakan kuis satu soal per layar, jawaban dicek di server
- Soal dan opsi diacak
- Leaderboard per room dengan tampilan podium
- Dashboard kuis publik dan pencarian kuis berdasarkan judul
- Riwayat kuis yang dibuat dan riwayat pengerjaan
- Analisis soal untuk host (jumlah pemilih tiap opsi)
- Profil akun dengan foto dan statistik

## Alur Penggunaan

### Sebagai Host

1. Daftar atau masuk (email dan kata sandi, atau akun Google).
2. Klik **Bikin Quizz**, isi judul dan deskripsi kuis.
3. Tambahkan soal secara manual, atau isi topik di panel **Buat dengan AI** untuk membuat soal otomatis. Periksa hasil AI, karena bisa saja salah.
4. Klik **Buat Room & Kode**. Bagikan kode room yang muncul kepada pemain.
5. Tunggu pemain bergabung di lobby, lalu klik **Mulai Permainan**.
6. Pantau skor peserta selama sesi berlangsung. Klik **Akhiri Permainan** jika sudah selesai.
7. Lihat leaderboard dan analisis tiap soal untuk mengetahui soal mana yang paling sering salah.

### Sebagai Pemain

1. Buka halaman utama atau **Join Room**, lalu masukkan kode room dari host.
2. Isi nama panggilan (tidak perlu akun).
3. Tunggu di lobby sampai host memulai permainan.
4. Jawab soal satu per satu sebelum waktu habis.
5. Lihat peringkat dan riwayat jawabanmu di leaderboard.

## Tampilan Aplikasi

### Halaman Umum

#### Landing Page

Halaman pertama yang dilihat pengunjung. Di sini ada input kode room supaya pemain bisa langsung bergabung tanpa login, penjelasan tiga langkah dari membuat kuis sampai melihat papan skor, serta ringkasan fitur untuk host dan pemain. Tombol **Masuk** dan **Daftar** ada di pojok kanan atas.

![Landing Page](docs/screenshots/landing-page.png)

#### Masuk

Form login dengan email dan kata sandi, atau tombol **Masuk dengan Google**. Opsi **Ingat saya** menjaga sesi tetap aktif, dan **Lupa kata sandi?** mengarah ke proses reset password. Ada juga tautan ke halaman Daftar dan ke halaman utama untuk yang hanya ingin bermain.

![Login](docs/screenshots/login.png)

#### Dashboard

Beranda setelah login. Menampilkan sapaan nama pengguna dan kartu-kartu kuis publik dari semua pengguna. Setiap kartu memuat judul, jumlah soal, tanggal dibuat, nama pembuat, dan tombol **Buka**. Menu akun di sisi kanan berisi **Profil**, **Quizzku**, **Riwayat & Skor**, dan **Keluar**. Kolom pencarian di navbar dipakai untuk mencari kuis berdasarkan judul.

![Dashboard](docs/screenshots/dashboard.png)

#### Profil Akun

Halaman untuk mengelola akun. Panel kiri menampilkan ringkasan: nama, email, tanggal bergabung, jumlah kuis yang dibuat, jumlah kuis yang pernah dimainkan, dan total poin. Panel kanan berisi form untuk mengubah nama tampilan dan foto profil (JPG, JPEG, PNG, atau WEBP, maksimal 2 MB), dengan opsi menghapus foto saat ini. Email hanya ditampilkan dan tidak bisa diubah dari halaman ini.

![Profil](docs/screenshots/profil.png)

### Untuk Host

#### Kuis Saya

Daftar kuis yang dibuat oleh pengguna yang sedang login, lengkap dengan total kuis. Setiap kartu menampilkan jumlah soal dan waktu pembuatan, dengan tombol **Edit**, **Statistik**, dan hapus. Dari sini host juga bisa kembali ke dashboard atau membuat kuis baru.

![Kuis Saya](docs/screenshots/kuis-saya.png)

#### Buat Kuis Baru

Form singkat untuk judul kuis dan deskripsi (opsional). Setelah disimpan, host langsung diarahkan ke halaman detail kuis untuk menambahkan soal lewat tombol **Simpan & Lanjut Buat Soal**.

![Buat Kuis](docs/screenshots/buat-kuis.png)

#### Detail Kuis dan Daftar Soal

Pusat pengelolaan sebuah kuis. Bagian kiri menampilkan semua soal pilihan ganda beserta batas waktunya, dengan jawaban benar ditandai centang hijau. Setiap soal bisa diedit atau dihapus, dan soal baru ditambah lewat **Tambah Soal**. Header menampilkan total soal dan total durasi kuis.

Panel kanan berisi dua hal:

- **Room Main**: tombol **Buat Room & Kode** untuk membuka room dan mendapatkan kode bagi peserta.
- **Buat dengan AI**: isi topik soal, jumlah soal (maksimal 10), dan waktu per soal (5 sampai 300 detik), lalu AI membuat soal pilihan ganda empat opsi dan langsung menyimpannya ke kuis. Hasilnya perlu diperiksa karena AI bisa salah.

![Detail Kuis](docs/screenshots/detail-kuis.png)

#### Lobby Host

Muncul setelah room berhasil dibuat. Menampilkan kode room (dengan tombol **Salin Kode**), status room, judul kuis, dan daftar peserta yang sudah bergabung (waiting list). Host menekan **Mulai Permainan** saat peserta sudah lengkap, atau **Akhiri Permainan** untuk menutup room.

![Lobby Host](docs/screenshots/lobby-host.png)

#### Pantau Sesi Berlangsung

Tampilan host saat status room **ACTIVE**. Menampilkan daftar peserta beserta poin mereka yang diperbarui selama permainan. Host bisa mengakhiri sesi dari sini atau kembali ke detail kuis.

![Sesi Host](docs/screenshots/sesi-host.png)

#### Leaderboard dan Analisis Soal (Host)

Hasil akhir setelah sesi selesai. Bagian atas berisi podium tiga besar, daftar semua peringkat, dan ringkasan sesi (total peserta dan status). Bagian bawah, **Analisis Soal**, menampilkan setiap soal dengan jumlah jawaban benar dan salah, persentase ketepatan, kunci jawaban, serta berapa orang yang memilih tiap opsi. Dengan ini host bisa tahu soal mana yang paling sulit bagi peserta.

![Leaderboard Host](docs/screenshots/leaderboard-host.png)

### Untuk Pemain

#### Gabung ke Room

Satu input untuk kode room yang dibagikan host. Setelah kode valid, pemain masuk ke lobby.

![Join Room](docs/screenshots/join-room.png)

#### Lobby Pemain

Layar tunggu sebelum permainan dimulai. Menampilkan sapaan dengan nama pemain, kode room, status, judul kuis, dan daftar peserta lain. Pemain yang ditandai **KAMU** adalah dirinya sendiri, dan tombol **Keluar** tersedia jika ingin meninggalkan room.

![Lobby Player](docs/screenshots/lobby-player.png)

#### Menjawab Soal

Tampilan permainan. Header menampilkan kode room, nama peserta, dan poin saat ini. Di bawahnya ada nomor soal (misalnya 1 dari 10), progres jawaban, dan judul kuis. Pertanyaan tampil di kartu besar dengan empat pilihan jawaban berwarna (A sampai D). Satu soal ditampilkan per layar sehingga nyaman dipakai di ponsel.

![Jawab Soal](docs/screenshots/jawab-soal.png)

#### Leaderboard dan Riwayat Pengerjaan (Pemain)

Hasil dari sisi pemain. Menampilkan podium, daftar peringkat dengan penanda **KAMU**, serta ringkasan posisi, poin, dan akurasi (jumlah jawaban benar). Di bawahnya, **Riwayat Pengerjaan** menunjukkan setiap soal beserta jawaban yang dipilih, status benar atau salah, dan jawaban yang seharusnya.

![Leaderboard Player](docs/screenshots/leaderboard-player.png)

## Teknologi

- Frontend: HTML, CSS, JavaScript, Bootstrap, Blade
- Backend: Laravel 12 (PHP 8.2 atau lebih baru)
- Login Google: Laravel Socialite
- Generate soal AI: Google Gemini API
- Database: MariaDB / MySQL (session, cache, dan queue juga memakai driver database)

## Struktur Folder

Proyek mengikuti struktur standar Laravel.

| Folder | Isi |
|---|---|
| `app/` | Logika aplikasi (controller, model, dan sejenisnya) |
| `bootstrap/` | File inisialisasi framework |
| `config/` | Konfigurasi aplikasi |
| `database/` | Migration dan seeder |
| `public/` | Entry point web dan aset publik |
| `resources/` | View Blade, CSS, dan JavaScript |
| `routes/` | Definisi rute aplikasi |
| `storage/` | File upload, log, dan cache |
| `tests/` | Pengujian otomatis |
| `docs/screenshots/` | Screenshot yang dipakai di README ini |

## Struktur Database

Tabel utama aplikasi dibuat lewat migration di `database/migrations/`:

| Tabel | Fungsi |
|---|---|
| `users` | Akun pengguna (termasuk `google_id` untuk login Google dan `avatar` untuk foto profil) |
| `quizzes` | Data kuis |
| `questions` | Soal milik sebuah kuis |
| `options` | Pilihan jawaban dari tiap soal |
| `rooms` | Room permainan beserta kode dan statusnya |
| `participants` | Peserta yang bergabung di sebuah room |
| `answers` | Jawaban yang dikirim peserta |
| `cache`, `jobs` | Tabel bawaan Laravel untuk cache dan antrean |

## Rute Utama

**Umum dan akun**

| Rute | Fungsi |
|---|---|
| `/` | Landing page |
| `/register`, `/login`, `/forgot-password` | Daftar, masuk, dan reset kata sandi |
| `/auth/google` | Login dengan Google |
| `/dashboard` | Dashboard kuis publik (perlu login) |
| `/search/quizzes` | Pencarian kuis berdasarkan judul |
| `/profile` | Edit profil dan foto |
| `/reports`, `/history` | Riwayat dan skor |

**Kuis dan soal (perlu login)**

| Rute | Fungsi |
|---|---|
| `/quizzes` | Buat, lihat, ubah, dan hapus kuis |
| `/quizzes/{quiz}/questions` | Kelola soal dalam sebuah kuis |
| `/quizzes/{quiz}/questions/generate` | Generate soal dengan AI (maksimal 5 permintaan per menit) |
| `/quizzes/{quiz}/stats` | Statistik kuis |

**Room dan permainan**

| Rute | Fungsi |
|---|---|
| `/room/join` | Form memasukkan kode room |
| `/rooms/{code}/nickname` | Mengisi nama panggilan |
| `/rooms/{code}/lobby` | Lobby room |
| `/rooms/{code}/start`, `/finish`, `/leave` | Memulai, mengakhiri, dan keluar dari room |
| `/rooms/{code}/participants` | Daftar peserta |
| `/rooms/{code}/questions`, `/answers` | Mengambil soal dan mengirim jawaban |
| `/rooms/{code}/leaderboard` | Leaderboard room |

## Cara Menjalankan

Prasyarat: PHP 8.2 atau lebih baru, Composer, MariaDB/MySQL, dan Git. Node.js tidak diperlukan karena proses build aset dilewati.

- Windows: Laragon
- macOS: Laravel Herd + DBngin

1. Clone repo

```powershell
git clone https://github.com/wiryaptr/QuIzin-Kompe.git
```

2. Masuk ke folder proyek

```powershell
cd QuIzin-Kompe
```

3. Pasang dependency

```powershell
composer install
```

4. Salin file konfigurasi

```powershell
copy .env.example .env
```

5. Buat database kosong, misalnya bernama `quizin_kompe`, lewat HeidiSQL, TablePlus, atau phpMyAdmin

6. Buka `.env`, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan database di langkah 5. Nilai yang mengandung spasi harus diapit tanda kutip, misalnya `APP_NAME="QuIzin Kompe"`

7. Buat application key

```powershell
php artisan key:generate
```

8. Jalankan migration dan seeder

```powershell
php artisan migrate --seed
```

9. Jalankan aplikasi, lalu buka `http://localhost:8000`

```powershell
php artisan serve
```

Di macOS, perintah `copy` diganti `cp .env.example .env`.

## Konfigurasi Tambahan

Aplikasi sudah bisa dipakai setelah langkah di atas. Tiga fitur berikut butuh pengaturan tambahan di `.env`:

**Login dengan Google**

Buat OAuth Client di Google Cloud Console, lalu isi:

```env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

Nilai `GOOGLE_REDIRECT_URI` harus sama dengan Authorized redirect URI yang didaftarkan di Google Cloud Console.

**Generate soal dengan AI**

Isi API key dari Google AI Studio:

```env
GEMINI_API_KEY=
GEMINI_MODEL=
```

Nilai `GEMINI_MODEL` sudah terisi di `.env.example`, ubah jika ingin memakai model lain.

**Reset kata sandi**

Secara bawaan `MAIL_MAILER=log`, jadi email reset tidak benar-benar terkirim. Tautan reset ditulis ke `storage/logs/laravel.log`. Ganti pengaturan `MAIL_*` dengan SMTP jika ingin mengirim email sungguhan.

## Alur Kerja Tim

- `main` hanya berisi kode yang berjalan
- Setiap fitur dikerjakan di branch baru: `fitur/nama-fitur`
- Fitur selesai: buka Pull Request ke `main`, di-review satu anggota lain, lalu merge

## Tim

| Nama | Peran |
|---|---|
| Arya Wirya Putra Jatmiko | Backend 1 |
| Muhammad Afifudin Zain | Backend 2 |
| Mirza Fadhil Naufal | Frontend 1 |
| Felix Nathaniel Naldo Pradhana | Frontend 2 |

## Lisensi

Proyek ini dirilis di bawah lisensi [MIT](LICENSE).