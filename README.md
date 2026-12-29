# FlipPlay — The Vibe Grid

**FlipPlay** adalah aplikasi katalog media berbasis web yang memungkinkan pengguna menemukan, mencari, dan mengelola informasi mengenai berbagai konten hiburan seperti Anime, Drama, Manga, dan Light Novel.

Project ini dikembangkan sebagai bagian dari praktikum Pemrograman Web, dengan mengintegrasikan backend REST API Laravel yang dibangun pada Modul 4 dan Modul 5 dengan frontend menggunakan HTML, CSS, dan JavaScript pada Modul 6.

FlipPlay juga menyediakan fitur Creator Studio yang memungkinkan pengguna dengan role Creator untuk menambahkan, mengubah, menghapus, serta mengunggah gambar cover konten.

---

## 1. Tujuan Project

FlipPlay dikembangkan untuk menerapkan integrasi antara frontend dan backend menggunakan REST API.

Tujuan pengembangan project ini adalah:

- Mengimplementasikan autentikasi pengguna menggunakan JSON Web Token (JWT).
- Mengimplementasikan pembatasan hak akses berdasarkan role pengguna.
- Mengintegrasikan operasi pengambilan dan pengelolaan data melalui REST API.
- Mengimplementasikan fitur upload gambar menggunakan FormData.
- Menangani loading state dan error response dari backend.
- Mengembangkan frontend yang terhubung dengan database Laravel.
- Menyediakan dokumentasi agar project mudah dipahami dan dijalankan kembali.

## 2. Fitur Aplikasi

### A. Discover / Katalog

Halaman utama FlipPlay menampilkan katalog konten yang tersedia di database.

Fitur yang tersedia:
- Menampilkan daftar Anime, Drama, Manga, dan Light Novel.
- Menampilkan judul, tahun rilis, genre, informasi, dan gambar cover.
- Pencarian berdasarkan judul atau informasi konten.
- Filter berdasarkan jenis konten.
- Pagination pada frontend dengan maksimal 8 konten per halaman.
- Loading state ketika data sedang diambil dari API.

### B. Search dengan API Fallback

FlipPlay menggunakan sistem pencarian bertahap:

1. Frontend mencari terlebih dahulu pada data katalog yang sudah tersedia.
2. Jika tidak ditemukan, frontend mengirim request pencarian ke Laravel API.
3. Jika masih tidak ditemukan, sistem dapat melakukan pencarian melalui Tenrai API untuk katalog eksternal yang didukung.

Hasil dari API eksternal ditampilkan di katalog sebagai data eksternal dan tidak otomatis disimpan ke database Laravel.

### C. Autentikasi Pengguna

FlipPlay menggunakan autentikasi JWT.

Fitur autentikasi meliputi:
- Register pengguna baru.
- Login pengguna.
- Penyimpanan JWT menggunakan Local Storage.
- Penyimpanan informasi role pengguna.
- Pengiriman token melalui header Authorization.
- Logout dan penghapusan token.
- Penanganan token yang kedaluwarsa atau tidak valid.

### D. Role Based Access Control

FlipPlay memiliki dua jenis role pengguna:

**User**
- Melihat katalog.
- Mencari dan memfilter konten.
- Menambahkan konten ke koleksi pribadi.

**Creator**
- Mengakses Creator Studio.
- Menambahkan konten baru.
- Mengubah informasi konten.
- Menghapus konten.
- Mengunggah gambar cover atau thumbnail.

Pembatasan akses dilakukan melalui frontend dan backend. Frontend menyesuaikan tampilan berdasarkan role, sedangkan backend menggunakan middleware untuk memeriksa hak akses.

### E. Creator Studio

Creator Studio merupakan halaman khusus untuk mengelola konten FlipPlay.

Fitur yang tersedia:
- Menampilkan daftar konten yang dikelola Creator.
- Form penambahan konten.
- Form pengubahan konten.
- Penghapusan konten.
- Upload gambar cover.
- Validasi input.
- Loading state ketika proses penyimpanan berlangsung.

### F. File Upload

Upload gambar menggunakan FormData dengan format `multipart/form-data`.

File yang diunggah diproses oleh backend Laravel dan disimpan melalui sistem storage. Frontend kemudian menampilkan gambar berdasarkan URL yang diberikan oleh API.

### G. Error Handling

FlipPlay menangani beberapa kondisi response HTTP:

| Status | Keterangan |
|---|---|
| 401 | Token tidak valid atau sesi berakhir |
| 403 | Pengguna tidak memiliki hak akses |
| 404 | Data atau endpoint tidak ditemukan |
| 422 | Data tidak memenuhi validasi |
| 500 | Terjadi kesalahan pada server |

Pesan kesalahan ditampilkan melalui antarmuka agar pengguna mengetahui masalah yang terjadi.

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel | Framework REST API |
| MySQL | Database aplikasi |
| JavaScript | Integrasi frontend dengan REST API |
| HTML5 | Struktur halaman web |
| CSS3 | Tampilan dan desain antarmuka |
| Fetch API | Komunikasi frontend dan backend |
| JWT | Autentikasi pengguna |
| FormData | Pengiriman file gambar |
| Local Storage | Penyimpanan token dan informasi pengguna di browser |
| Tenrai API | Sumber katalog eksternal untuk fallback pencarian |
| Postman | Pengujian endpoint API |
| Laragon | Lingkungan pengembangan lokal |
| VS Code | Code editor |

## 4. Struktur Project

```text
flipplay-api/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Resources/
│   └── Models/
│
├── bootstrap/
├── config/
├── database/
├── frontend/
│   ├── index.html
│   ├── login.html
│   ├── register.html
│   ├── creator.html
│   ├── config.js
│   ├── css/
│   │   └── styles.css
│   └── js/
│       ├── api.js
│       ├── auth.js
│       ├── ui.js
│       ├── home.js
│       └── creator.js
│
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── postman/
│   └── collections/
│
├── .env.example
├── artisan
├── composer.json
└── README.md
```

### Penjelasan file frontend

| File | Fungsi |
|---|---|
| `config.js` | Konfigurasi alamat API |
| `api.js` | Fungsi fetch terpusat dan pengelolaan token |
| `auth.js` | Proses register dan login |
| `ui.js` | Navigasi, role, notifikasi, dan logout |
| `home.js` | Katalog, pencarian, filter, dan pagination |
| `creator.js` | Pengelolaan konten dan upload gambar |
| `styles.css` | Styling seluruh halaman frontend |

## 5. Arsitektur dan Alur Sistem

FlipPlay menggunakan arsitektur client-server. Frontend berkomunikasi dengan backend Laravel melalui REST API menggunakan Fetch API.

Alur komunikasi sistem:

1. Pengguna membuka aplikasi melalui browser.
2. Frontend menampilkan halaman sesuai kondisi autentikasi.
3. JavaScript mengirim request ke endpoint Laravel.
4. Laravel memeriksa request melalui middleware dan proses validasi.
5. Controller mengolah data dan berinteraksi dengan database atau storage.
6. Laravel mengembalikan response dalam format JSON.
7. JavaScript memproses response dan memperbarui tampilan frontend.

**Alur autentikasi:**

```text
Pengguna
   |
   v
Login / Register
   |
   v
Laravel API
   |
   v
Validasi Akun
   |
   v
JWT Token
   |
   v
Local Storage
   |
   v
Akses Halaman
   |
   +------ User
   |
   +------ Creator
```

**Alur pengelolaan konten:**

```text
Creator Login
      |
      v
Creator Studio
      |
      v
Isi Form Konten
      |
      v
FormData
      |
      v
Laravel API
      |
      v
Validasi Data
      |
      v
Database + Storage
      |
      v
Response JSON
      |
      v
Frontend Memperbarui Katalog
```

## 6. Persiapan Instalasi

Pastikan perangkat sudah memiliki:

- PHP.
- Composer.
- MySQL.
- Laragon atau lingkungan server lokal sejenis.
- Visual Studio Code.
- Browser.
- Ekstensi Live Server pada VS Code.

Clone repository, lalu masuk ke foldernya:

```bash
git clone https://github.com/Hazelnuts9/flipplay-oop--1-.git flipplay-api
cd flipplay-api
```

Buat database MySQL bernama `flipplay_api` sebelum menjalankan migration.

## 7. Cara Menjalankan Project

### A. Konfigurasi Backend

Buka terminal pada folder utama project.

Jalankan:

```bash
composer install
```

Salin `.env.example` menjadi `.env`, kemudian sesuaikan konfigurasi database.

Contoh konfigurasi MySQL:

```env
APP_NAME=FlipPlay
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flipplay_api
DB_USERNAME=root
DB_PASSWORD=

JWT_SECRET=

CORS_ALLOWED_ORIGINS=http://127.0.0.1:5500,http://localhost:5500
```

Sesuaikan nama database dan kredensial dengan konfigurasi MySQL milikmu.

Kemudian jalankan:

```bash
php artisan key:generate
php artisan jwt:secret
```

Jika database baru belum memiliki tabel:

```bash
php artisan migrate --seed
```

Jika database sudah ada, jalankan migration yang diperlukan tanpa menghapus data sebelumnya.

Buat symbolic link storage:

```bash
php artisan storage:link
```

Bersihkan konfigurasi Laravel:

```bash
php artisan optimize:clear
```

Jalankan backend:

```bash
php artisan serve
```

Backend secara default dapat diakses melalui:

```text
http://127.0.0.1:8000
```

### B. Konfigurasi Frontend

Buka file `frontend/config.js`.

Pastikan konfigurasi alamat API sesuai:

```javascript
window.FLIPPLAY_CONFIG = Object.freeze({
    API_BASE_URL: 'http://127.0.0.1:8000/api',
    TENRAI_API_BASE_URL: 'https://api.tenrai.org/v1',
    APP_NAME: 'FlipPlay'
});
```

Jalankan frontend menggunakan Live Server melalui VS Code. Buka file `frontend/index.html`, klik kanan, kemudian pilih **Open with Live Server**.

Frontend akan dapat diakses melalui alamat Live Server, misalnya:

```text
http://127.0.0.1:5500/frontend/index.html
```

Pastikan origin Live Server sudah tercantum pada konfigurasi CORS backend.

### Akun Percobaan

| Role | Email | Password |
|---|---|---|
| Creator | creator@flipplay.test | password |
| User | alice@flipplay.test | password |
| User | budi@flipplay.test | password |

### Cara Menggunakan Fitur

| Fitur | Cara menggunakan |
|---|---|
| Katalog | Buka halaman utama, pindah halaman dengan **Sebelumnya** / **Berikutnya** |
| Pencarian dan filter | Ketik di kolom pencarian atau pilih jenis konten pada dropdown |
| Register dan login | Daftar lewat halaman register, lalu login dengan email dan password |
| Koleksi | Setelah login, klik **＋ Koleksi** pada kartu konten lokal |
| Kelola konten | Login sebagai Creator, buka Creator Studio, lalu tambah, edit, atau hapus konten |
| Upload cover | Pilih gambar JPG, JPEG, PNG, atau WEBP (maksimal 2 MB) pada form konten |
| Logout | Klik tombol logout di navigasi |

## 8. Dokumentasi Endpoint API

Berikut kelompok endpoint utama FlipPlay.

### Autentikasi

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/auth/register` | Registrasi pengguna |
| POST | `/api/auth/login` | Login pengguna |
| GET | `/api/auth/me` | Mendapatkan profil pengguna |
| POST | `/api/auth/logout` | Logout pengguna |

### Katalog Media

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/media` | Menampilkan katalog |
| GET | `/api/media/{id}` | Menampilkan detail media |

Endpoint katalog mendukung parameter pencarian `search` dan filter `type`. Pengambilan data katalog lokal tidak menggunakan parameter limit; pembatasan jumlah kartu yang terlihat dilakukan di frontend.

### Koleksi Pengguna

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/collection` | Menampilkan koleksi |
| POST | `/api/collection` | Menambahkan koleksi |
| DELETE | `/api/collection/{id}` | Menghapus dari koleksi |

### Creator Studio

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/creator/media` | Melihat konten Creator |
| POST | `/api/creator/media` | Menambahkan konten |
| POST | `/api/creator/media/{id}` | Mengubah konten menggunakan method spoofing (`_method=PATCH`) |
| DELETE | `/api/creator/media/{id}` | Menghapus konten |

Endpoint yang membutuhkan autentikasi harus menggunakan JWT melalui header:

```http
Authorization: Bearer TOKEN_JWT
Accept: application/json
```

Untuk request upload file, gunakan multipart/form-data melalui FormData.

## 9. Konfigurasi File Upload

File gambar yang dikirim melalui frontend diproses oleh Laravel menggunakan FormData. File disimpan melalui Laravel Storage.

Lokasi penyimpanan default:

```text
storage/app/public/
```

URL gambar yang dikembalikan API digunakan frontend untuk menampilkan thumbnail.

Pastikan perintah berikut sudah dijalankan:

```bash
php artisan storage:link
```

## 10. Dokumentasi Postman

Project menyediakan Postman Collection untuk mempermudah pengujian API.

Collection tersedia di folder `postman/collections/`. Buka folder project sebagai local folder di Postman, jalankan backend, lalu jalankan request secara berurutan.

Postman digunakan untuk menguji response API, autentikasi, dan pembatasan akses backend.

## 11. Pengujian Aplikasi

| No. | Skenario Pengujian | Hasil yang Diharapkan |
|---|---|---|
| 1 | Register User | Akun berhasil dibuat |
| 2 | Login | Token JWT diterima |
| 3 | Logout | Token dihapus dari browser dan endpoint logout dipanggil |
| 4 | User membuka Creator Studio | Akses ditolak |
| 5 | Creator membuka Creator Studio | Halaman dapat diakses |
| 6 | Menampilkan katalog | Data dari database muncul |
| 7 | Mencari konten | Hasil pencarian ditampilkan |
| 8 | Fallback pencarian | Pencarian eksternal dilakukan ketika diperlukan |
| 9 | Menambah konten | Data masuk database |
| 10 | Mengubah konten | Data berhasil diperbarui |
| 11 | Menghapus konten | Data berhasil dihapus |
| 12 | Upload gambar | File tersimpan dan URL dapat diakses |
| 13 | Mengirim data tidak valid | Error validasi ditampilkan |
| 14 | Mengakses endpoint tanpa token | Backend menolak request |
| 15 | Mengakses endpoint dengan role tidak sesuai | Backend mengembalikan 403 |

## 12. Deployment Readiness

Project dipersiapkan untuk kemungkinan deployment dengan memisahkan konfigurasi frontend dan backend.

Komponen yang perlu dikonfigurasi sebelum deployment:

- Base URL backend production.
- Environment variable backend.
- Database production.
- CORS untuk domain frontend.
- JWT secret production.
- Storage untuk file upload.
- Konfigurasi logging.
- URL frontend production.

Deployment ke Railway dan Vercel merupakan tahap terpisah yang membutuhkan konfigurasi environment production.

## 13. Pengembang

**Project:** FlipPlay — The Vibe Grid  
**Mata Kuliah:** Pemrograman Web  
**Pengembangan:** Modul 4, Modul 5, dan Modul 6  
**Backend:** Laravel REST API  
**Frontend:** HTML, CSS, dan JavaScript  
**Database:** MySQL

---

*FlipPlay — Discover your next vibe. Explore stories, build your collection, and share what you love.*
