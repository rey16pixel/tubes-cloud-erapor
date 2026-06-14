# 🎒 SIAKAD SD Nusantara

SIAKAD SD Nusantara adalah sistem informasi akademik berbasis web yang dirancang untuk membantu proses pengelolaan data siswa dan pengolahan nilai rapor di tingkat sekolah dasar. Aplikasi ini memungkinkan guru atau administrator sekolah untuk mengelola data murid serta melakukan input nilai secara lebih cepat, terstruktur, dan terintegrasi dengan database.

## 📖 Tentang Proyek

Proyek ini dikembangkan sebagai implementasi sistem informasi akademik sederhana dengan fokus pada kemudahan pengelolaan data dan sinkronisasi nilai rapor secara digital. Seluruh data tersimpan dalam database MySQL dan dapat diperbarui secara langsung melalui antarmuka web yang responsif.

## ✨ Fitur Utama

* 📋 **Manajemen Data Murid**

  * Menambahkan, mengubah, dan mengelola data siswa.
  * Penyimpanan data NIS dan nama murid secara terstruktur.

* 📝 **Pengolahan Nilai Rapor**

  * Input nilai mata pelajaran secara langsung melalui dashboard.
  * Pembaruan data nilai menggunakan REST API.

* 🔄 **Sinkronisasi Data**

  * Perubahan nilai tersimpan langsung ke database.
  * Mengurangi risiko kehilangan atau ketidaksesuaian data.

* ⚡ **Struktur Data Sederhana dan Efisien**

  * Menggunakan pendekatan flat structure untuk mempercepat proses query dan pengolahan data.

* 💻 **Antarmuka Responsif**

  * Tampilan sederhana dan mudah digunakan pada berbagai ukuran layar.

---

## 🛠️ Teknologi yang Digunakan

| Komponen    | Teknologi               |
| ----------- | ----------------------- |
| Backend     | Laravel (PHP)           |
| Frontend    | HTML5, CSS3, JavaScript |
| Database    | MySQL                   |
| Environment | Docker / Vagrant        |
| API         | RESTful API             |

---

## 📂 Struktur Proyek

```text
siakad-sd/
├── backend/
│   ├── app/
│   ├── routes/
│   ├── database/
│   └── ...
├── frontend/
│   ├── index.html
│   ├── css/
│   ├── js/
│   └── ...
└── README.md
```

---

## 🚀 Instalasi dan Menjalankan Proyek

### 1. Clone Repository

```bash
git clone https://github.com/[USERNAME]/[NAMA-REPO].git
cd [NAMA-REPO]
```

### 2. Setup Backend

Masuk ke folder backend dan install seluruh dependency Laravel.

```bash
cd backend
composer install
```

Salin file environment dan generate application key.

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi Database

Sesuaikan konfigurasi database pada file `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=siakad
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi database.

```bash
php artisan migrate
```

### 4. Jalankan Aplikasi

Jika menggunakan Docker:

```bash
docker-compose up -d
```

Atau jalankan Laravel secara lokal:

```bash
php artisan serve
```

### 5. Akses Aplikasi

Buka browser dan akses:

```text
http://localhost:8000
```

Sesuaikan port jika menggunakan konfigurasi yang berbeda.

---

## 🔌 API yang Digunakan

Contoh endpoint untuk memperbarui nilai siswa:

```http
PUT /rapor/murid/{id}
```

Request Body:

```json
{
  "agama": 90,
  "pend": 88,
  "bahasa_indonesia": 92,
  "matematika": 85,
  "ipa": 87,
  "ips": 89
}
```

---

## 🎯 Tujuan Pengembangan

* Meningkatkan efisiensi pengelolaan data akademik.
* Mengurangi proses pencatatan nilai secara manual.
* Menjaga integritas data antara frontend dan backend.
* Menyediakan sistem yang mudah digunakan oleh tenaga pendidik.

---

## 👨‍💻 Tim Pengembang

**Reysya Andika Triputra Priatna**
NIM: 101032400041

**Michelle Frederick Christian Utomo**
NIM: 101032400167

---

## 📄 Lisensi

Proyek ini dibuat untuk kebutuhan pembelajaran dan pengembangan akademik.
