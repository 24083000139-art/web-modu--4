# Web Modul 4 - Laravel Docker Environment

Proyek ini adalah aplikasi web berbasis **Laravel 10** yang dikonfigurasi menggunakan lingkungan **Docker** (Docker Compose) dengan web server **Nginx**, **Node.js** (untuk build assets/Vite), dan koneksi database **PostgreSQL** (Neon.tech).

---

## 👤 Informasi Mahasiswa
- **Nama/Username:** Jacobus Christiano Pala Odja
- **NIM:** 24083000139
- **Kelas:** 4E

---

## 🚀 Fitur Utama
- **Docker Compose Setup**: Orkestrasi multi-kontainer yang terdiri dari:
  - `web_modul_app` (PHP 8.1 FPM)
  - `web_modul_nginx` (Nginx as Web Server)
  - `web_modul_node` (Node.js 20 & Vite Dev Server)
- **Halaman CRUD Posts**: Fitur pembuatan, pembacaan, pembaruan, dan penghapusan data post (`/posts`).
- **Halaman Statis**: Halaman Home (`/home`) dan About (`/about`).
- **Koneksi Database**: Dukungan PostgreSQL siap pakai (terutama Neon.tech).

---

## 🛠️ Prasyarat
Pastikan Anda sudah menginstal aplikasi berikut di komputer Anda:
- [Docker Desktop](https://www.docker.com/products/docker-desktop/)
- [Git](https://git-scm.com/)

---

## ⚙️ Langkah Instalasi & Menjalankan Aplikasi

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek secara lokal menggunakan Docker:

### 1. Salin File Environment
Buka terminal dan masuk ke direktori proyek, lalu salin file `.env.example` menjadi `.env` di dalam folder `src`:
```bash
cp src/.env.example src/.env
```
*Sesuaikan konfigurasi database (`DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) di dalam file `src/.env` dengan kredensial PostgreSQL / Neon.tech Anda.*

### 2. Bangun dan Jalankan Docker Container
Jalankan perintah berikut untuk mengunduh image, membangun container, dan menjalankannya di background:
```bash
docker compose up -d --build
```

### 3. Install Dependensi PHP (Composer)
Jalankan Composer install di dalam container aplikasi:
```bash
docker compose exec app composer install
```

### 4. Generate Application Key
Generate App Key Laravel baru:
```bash
docker compose exec app php artisan key:generate
```

### 5. Jalankan Migrasi Database
Jalankan migrasi database untuk membuat tabel-tabel yang diperlukan:
```bash
docker compose exec app php artisan migrate
```
*(Opsional) Jika ingin menambahkan data contoh/seeder:*
```bash
docker compose exec app php artisan db:seed
```

---

## 🌐 Akses Aplikasi
Setelah semua kontainer berhasil dijalankan, Anda dapat mengakses:
- **Aplikasi Web (Laravel):** [http://localhost:8080](http://localhost:8080)
- **Vite Dev Server (Frontend):** [http://localhost:5173](http://localhost:5173)
- **Endpoint Test Docker & DB:** [http://localhost:8080/halo](http://localhost:8080/halo)

---

## 📁 Struktur Kontainer Docker
| Nama Container | Deskripsi | Port Terbuka |
|---|---|---|
| `web_modul_app` | PHP 8.1 FPM untuk memproses logika aplikasi Laravel | - |
| `web_modul_nginx` | Web server Nginx untuk melayani request HTTP | `8080:80` |
| `web_modul_node` | Node.js 20 untuk Hot Module Replacement (HMR) menggunakan Vite | `5173:5173` |

---

## 🔄 Menghentikan Kontainer
Untuk mematikan lingkungan Docker tanpa menghapus volume data:
```bash
docker compose down
```
Jika ingin mematikan kontainer sekaligus menghapus volume yang digunakan:
```bash
docker compose down -v
```
