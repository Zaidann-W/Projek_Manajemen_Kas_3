# 📋 Brief Design — KasKu (Aplikasi Manajemen Kas UMKM)

---

## 1. Deskripsi Proyek

**KasKu** adalah aplikasi web manajemen kas (cash management) untuk UMKM berbasis **PHP Native** dan **MySQL**. Aplikasi ini memungkinkan pengguna mencatat pemasukan dan pengeluaran, melihat grafik arus kas, serta mengelola kategori transaksi — semuanya dalam antarmuka dark theme yang modern.

---

## 2. Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| **Backend** | PHP 8.x (Native, tanpa framework) |
| **Database** | MySQL via PDO |
| **Frontend** | HTML5, CSS3 (Vanilla), JavaScript (ES6) |
| **Chart** | Chart.js (CDN) |
| **Icon** | Font Awesome 6.4 (CDN) |
| **Font** | Inter (Google Fonts) |
| **Server** | XAMPP (Apache + MySQL) |

---

## 3. Struktur Folder

```
m kas 3/
├── api/                    ← Backend API (AJAX endpoints)
│   ├── dashboard.php       ← Data grafik arus kas
│   ├── transaksi.php       ← CRUD transaksi
│   ├── kategori.php        ← CRUD kategori
│   └── pengaturan.php      ← Update profil usaha
│
├── assets/
│   ├── css/style.css       ← Seluruh styling (dark theme + responsive)
│   └── js/app.js           ← Logika interaksi (chart, form, modal, sidebar)
│
├── config/
│   ├── database.php        ← Koneksi PDO + helper functions
│   └── auth.php            ← Session & autentikasi
│
├── includes/
│   ├── header.php          ← Layout atas (sidebar + topbar + auth check)
│   └── footer.php          ← Penutup HTML + load JS
│
├── database.sql            ← Schema lengkap (users, settings, categories, transactions)
├── database_update.sql     ← Migration: tabel users
│
├── login.php               ← Halaman login
├── register.php            ← Halaman registrasi
├── logout.php              ← Logout handler
├── index.php               ← Dashboard (summary + grafik)
├── transaksi.php           ← Input pemasukan & pengeluaran (merged)
├── riwayat.php             ← Riwayat semua transaksi
└── pengaturan.php          ← Pengaturan profil & kategori
```

---

## 4. Database Schema (ERD)

```mermaid
erDiagram
    USERS {
        int id PK
        varchar nama
        varchar email UK
        varchar password
        timestamp created_at
    }

    SETTINGS {
        int id PK
        varchar nama_usaha
        varchar jenis_usaha
        timestamp updated_at
    }

    CATEGORIES {
        int id PK
        varchar nama
        enum tipe "pemasukan | pengeluaran"
        timestamp created_at
    }

    TRANSACTIONS {
        int id PK
        enum tipe "pemasukan | pengeluaran"
        decimal jumlah
        int kategori_id FK
        date tanggal
        text keterangan
        timestamp created_at
    }

    CATEGORIES ||--o{ TRANSACTIONS : "memiliki"
```

**4 Tabel:**
- **`users`** — Data akun pengguna (login/register)
- **`settings`** — Profil usaha (nama & jenis)
- **`categories`** — Kategori transaksi (pemasukan/pengeluaran)
- **`transactions`** — Data transaksi dengan relasi ke kategori

---

## 5. Penjelasan Code per File

### 5.1 Config Layer

#### `config/database.php`
Membuat koneksi PDO ke MySQL dengan error handling. Berisi 2 helper function:
- **`formatRupiah($angka)`** — Format angka ke "Rp 1.000.000"
- **`formatTanggal($tanggal)`** — Format tanggal ke "25 Mar 2026"

#### `config/auth.php`
Manajemen session PHP untuk autentikasi:
- **`requireLogin()`** — Redirect ke `login.php` jika belum login
- **`redirectIfLoggedIn()`** — Redirect ke `index.php` jika sudah login (untuk halaman login/register)
- **`getCurrentUser()`** — Ambil data user yang sedang login dari database

---

### 5.2 Includes (Layout Template)

#### `includes/header.php`
File ini di-include di semua halaman yang membutuhkan layout sidebar. Fungsinya:
1. Memanggil `requireLogin()` — proteksi halaman
2. Query data settings & user dari database
3. Render **sidebar** dengan navigasi (Dashboard, Transaksi, Riwayat, Pengaturan)
4. Render **top bar** dengan judul halaman dinamis & hamburger button (mobile)
5. Menampilkan jumlah transaksi bulan ini di footer sidebar
6. Info user + tombol logout di bagian bawah sidebar

#### `includes/footer.php`
Menutup tag HTML dan me-load `assets/js/app.js`.

---

### 5.3 Halaman Utama

#### `login.php`
- Self-contained (CSS inline, tidak pakai layout header)
- Validasi email + password via `password_verify()`
- Set session (`$_SESSION['user_id']`, `user_nama`, `user_email`)
- Dark theme dengan animated background (grid, glow blobs, floating particles)
- Password toggle show/hide

#### `register.php`
- Validasi: nama, email, password min 6 char, konfirmasi password
- Cek email duplikat sebelum insert
- Hash password dengan `password_hash(PASSWORD_DEFAULT)`
- Redirect ke login setelah sukses

#### `logout.php`
- Destroy session dan redirect ke login

#### `index.php` (Dashboard)
- **3 Summary Cards**: Total Saldo (all time), Pemasukan (bulan ini), Pengeluaran (bulan ini)
- **Grafik Arus Kas**: Line chart full-width via Chart.js, data dari `api/dashboard.php`
- Tidak ada form input — dashboard murni untuk monitoring

#### `transaksi.php` (Input Transaksi)
- **Merger** dari halaman pemasukan + pengeluaran
- Toggle button Pemasukan/Pengeluaran yang mengubah:
  - Hidden input `tipe`
  - Dropdown kategori (filter by tipe)
  - Warna tombol submit (hijau/merah)
- Tab riwayat dengan link `?tab=pemasukan` / `?tab=pengeluaran`
- Sidebar stats: total pemasukan & pengeluaran bulan ini

#### `riwayat.php`
- Tabel semua transaksi (pemasukan + pengeluaran)
- **Filter buttons**: Semua / Pemasukan / Pengeluaran (filter via JS tanpa reload)
- **Search box**: Cari di semua kolom tabel secara real-time
- Tombol hapus per baris

#### `pengaturan.php`
- **Profil Usaha**: Edit nama & jenis usaha
- **Kategori Transaksi**: Daftar kategori dikelompokkan per tipe
- **Tambah Kategori Baru**: Form inline dengan pilihan tipe

---

### 5.4 API Layer (Backend AJAX)

Semua API mengembalikan JSON `{ success: bool, message: string }`.

#### `api/transaksi.php`
| Method | Fungsi |
|---|---|
| `POST` | Insert transaksi baru (tipe, jumlah, kategori_id, tanggal, keterangan) |
| `DELETE` | Hapus transaksi berdasarkan ID |

#### `api/kategori.php`
| Method | Fungsi |
|---|---|
| `POST` | Tambah kategori baru (cek duplikat dulu) |
| `DELETE` | Hapus kategori (cek apakah masih dipakai transaksi) |

#### `api/dashboard.php`
| Method | Fungsi |
|---|---|
| `GET` | Return data kumulatif harian pemasukan & pengeluaran untuk Chart.js |

Logika: Query per hari → buat lookup map → hitung kumulatif → return array `labels`, `pemasukan`, `pengeluaran`.

#### `api/pengaturan.php`
| Method | Fungsi |
|---|---|
| `POST` | Update nama_usaha & jenis_usaha di tabel settings |

---

### 5.5 Frontend Assets

#### `assets/css/style.css`
CSS dengan ~1900 baris, termasuk:

| Bagian | Penjelasan |
|---|---|
| **CSS Variables** | Warna, spacing, radius, shadow terdefinisi di `:root` |
| **Sidebar** | Fixed left, 240px, dark background |
| **Top Bar** | Sticky, judul halaman + tanggal |
| **Summary Cards** | Grid 3 kolom, icon dengan warna berbeda per tipe |
| **Chart** | Container responsive, canvas 100% |
| **Forms** | Dark input, green focus glow |
| **Tables** | Horizontal scroll di mobile, hover row highlight |
| **Custom Modal** | Confirm hapus dengan backdrop blur + animasi |
| **Toast** | Notifikasi slide-in dari kanan atas |
| **Responsive** | 4 breakpoint: 1200, 992, 768, 480px |
| **Touch** | Min-height 44px untuk semua interactable elements |
| **Auth Pages** | Self-contained styling di login/register |

#### `assets/js/app.js`
JavaScript ~500 baris dengan fungsi-fungsi:

| Function | Penjelasan |
|---|---|
| `initSidebarToggle()` | Hamburger menu buka/tutup sidebar di mobile |
| `showToast()` | Notifikasi pop-up (success hijau / error merah) |
| `initChart()` | Fetch data dari API → render Chart.js line chart |
| `initForms()` | Bind submit handler AJAX untuk semua form |
| `submitTransaction()` | Kirim FormData ke API, reload setelah sukses |
| `showConfirm()` | Custom modal konfirmasi (pengganti browser confirm) |
| `initDeleteButtons()` | Bind tombol hapus → showConfirm → DELETE API |
| `initFilterButtons()` | Filter tabel riwayat by tipe (tanpa reload) |
| `initSearchInput()` | Real-time search di tabel riwayat |
| `initTypeToggle()` | Toggle Pemasukan/Pengeluaran di form transaksi |
| `initCategoryForm()` | CRUD kategori di halaman pengaturan |

---

## 6. Alur Pengguna (User Flow)

```mermaid
flowchart TD
    A[Buka Website] --> B{Sudah Login?}
    B -- Tidak --> C[Login Page]
    C --> D{Punya Akun?}
    D -- Tidak --> E[Register Page]
    E --> C
    D -- Ya --> F[Input Email & Password]
    F --> G{Valid?}
    G -- Tidak --> C
    G -- Ya --> H[Dashboard]
    B -- Ya --> H

    H --> I[Lihat Saldo & Grafik]
    H --> J[Halaman Transaksi]
    J --> K[Tambah Pemasukan/Pengeluaran]
    J --> L[Lihat Riwayat per Tipe]

    H --> M[Halaman Riwayat]
    M --> N[Search & Filter Transaksi]
    M --> O[Hapus Transaksi]

    H --> P[Pengaturan]
    P --> Q[Edit Profil Usaha]
    P --> R[Kelola Kategori]
```

---

## 7. Keamanan

| Aspek | Implementasi |
|---|---|
| **SQL Injection** | PDO Prepared Statements di semua query |
| **XSS** | `htmlspecialchars()` di semua output |
| **Password** | `password_hash()` + `password_verify()` (bcrypt) |
| **Session** | `session_start()` + auth check di setiap halaman |
| **Input Validation** | Validasi server-side di semua API endpoint |

---

## 8. Desain UI/UX

- **Tema**: Dark theme (#0f0f0f base, #1e1e1e cards)
- **Warna Aksen**: Hijau (#00c853) untuk pemasukan, Merah (#ff3d3d) untuk pengeluaran, Biru (#4a9eff) untuk saldo
- **Font**: Inter (Google Fonts) — clean, modern, readable
- **Layout**: Fixed sidebar + scrollable main content
- **Responsive**: Sidebar collapse ke hamburger di mobile
- **Animasi**: Fade-in cards, toast slide-in, confirm modal scale-up, floating particles di auth
