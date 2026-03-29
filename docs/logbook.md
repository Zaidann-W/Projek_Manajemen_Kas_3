# 📒 Log Book — Pengembangan KasKu

**Nama Proyek:** KasKu — Aplikasi Manajemen Kas UMKM  
**Platform:** Web Application (PHP + MySQL)  
**Developer:** -  
**Periode:** 25 - 29 Maret 2026  

---

## Ringkasan Proyek

KasKu adalah aplikasi web manajemen kas (pemasukan & pengeluaran) untuk pelaku UMKM. Dibangun menggunakan PHP Native, MySQL, dan JavaScript dengan antarmuka dark theme modern. Fitur utama: login/register, pencatatan transaksi, grafik arus kas, dan pengaturan kategori.

---

## Catatan Pengembangan

### 📅 Hari 1 — 25 Maret 2026

#### Sesi 1: Perencanaan & Setup Database

| Item | Keterangan |
|---|---|
| **Waktu** | ±2 jam |
| **Aktivitas** | Analisis UI design, perencanaan arsitektur, pembuatan database schema |

**Yang dikerjakan:**
- Menganalisis mockup UI yang diberikan (5 halaman: Dashboard, Pemasukan, Pengeluaran, Riwayat, Pengaturan)
- Mendesain database schema dengan 3 tabel utama:
  - `settings` — profil usaha
  - `categories` — kategori pemasukan & pengeluaran (dengan data awal)
  - `transactions` — data transaksi dengan foreign key ke categories
- Membuat file `database.sql` lengkap dengan sample data
- Memilih PDO sebagai database driver untuk keamanan (prepared statements)

**File yang dibuat:**
- `database.sql`

---

#### Sesi 2: Backend Foundation

| Item | Keterangan |
|---|---|
| **Waktu** | ±3 jam |
| **Aktivitas** | Konfigurasi database, layout template, API endpoints |

**Yang dikerjakan:**
- `config/database.php` — Koneksi PDO + helper functions (`formatRupiah`, `formatTanggal`)
- `includes/header.php` — Template layout dengan sidebar navigasi + top bar
- `includes/footer.php` — Penutup HTML + load JavaScript
- API Endpoints:
  - `api/transaksi.php` — POST (tambah), DELETE (hapus) transaksi
  - `api/kategori.php` — POST (tambah), DELETE (hapus, dengan cek relasi) kategori
  - `api/pengaturan.php` — POST (update profil usaha)
  - `api/dashboard.php` — GET (data kumulatif harian untuk Chart.js)

**Keputusan teknis:**
- Menggunakan AJAX untuk semua form submission → UX lebih smooth tanpa page reload
- API mengembalikan JSON `{ success, message }` untuk konsistensi
- Data chart dihitung kumulatif (bukan per hari) agar grafik lebih informatif

**File yang dibuat:**
- `config/database.php`
- `includes/header.php`, `includes/footer.php`
- `api/transaksi.php`, `api/kategori.php`, `api/pengaturan.php`, `api/dashboard.php`

---

#### Sesi 3: Halaman Frontend

| Item | Keterangan |
|---|---|
| **Waktu** | ±4 jam |
| **Aktivitas** | Pembuatan semua halaman PHP + CSS + JavaScript |

**Yang dikerjakan:**
- `index.php` — Dashboard dengan 3 summary cards + grafik arus kas + form quick add
- `pemasukan.php` — Form + riwayat pemasukan + stats sidebar
- `pengeluaran.php` — Form + riwayat pengeluaran + stats sidebar
- `riwayat.php` — Tabel semua transaksi + search + filter
- `pengaturan.php` — Edit profil usaha + manajemen kategori
- `assets/css/style.css` — Full dark theme CSS (±600 baris awal)
- `assets/js/app.js` — Chart.js integration, AJAX forms, search, filter, delete

**Fitur JavaScript:**
- Chart.js line chart dengan gradient fill dan tooltip custom
- Category dropdown yang berubah sesuai tipe transaksi yang dipilih
- Real-time search & filter di tabel riwayat
- Toast notification untuk feedback user

**File yang dibuat:**
- `index.php`, `pemasukan.php`, `pengeluaran.php`, `riwayat.php`, `pengaturan.php`
- `assets/css/style.css`, `assets/js/app.js`

---

### 📅 Hari 2 — 26 Maret 2026

#### Sesi 4: Responsive Design

| Item | Keterangan |
|---|---|
| **Waktu** | ±2 jam |
| **Aktivitas** | Membuat website responsive untuk semua device |

**Yang dikerjakan:**
- Menambahkan hamburger menu button di top bar (visible di mobile saja)
- Menambahkan sidebar overlay (backdrop blur) saat sidebar terbuka di mobile
- Membuat 4 breakpoint responsive:
  - `≤1200px`: Grid menjadi 1 kolom
  - `≤992px`: Sidebar mengecil, summary cards 2 kolom
  - `≤768px`: Sidebar hidden + hamburger muncul, cards 1 kolom
  - `≤480px`: Ukuran font & padding lebih kecil untuk HP kecil
- Touch device optimization: minimum 44px untuk semua interactive elements
- iOS zoom prevention: font-size 16px pada input focus

**Perubahan file:**
- `includes/header.php` — Tambah hamburger button + overlay div
- `assets/css/style.css` — Tambah ±300 baris responsive CSS
- `assets/js/app.js` — Tambah `initSidebarToggle()` function

**Masalah ditemui:**
- Hamburger button sempat muncul di desktop → Fix: gunakan `display: none !important` di default, `display: flex !important` di media query ≤768px

---

### 📅 Hari 3 — 29 Maret 2026

#### Sesi 5: Sistem Login & Register

| Item | Keterangan |
|---|---|
| **Waktu** | ±2 jam |
| **Aktivitas** | Implementasi autentikasi pengguna |

**Yang dikerjakan:**
- Menambahkan tabel `users` ke database (id, nama, email, password, created_at)
- `config/auth.php` — Session management + helper functions autentikasi
- `login.php` — Halaman login dengan:
  - Validasi email + password via `password_verify()`
  - Session creation setelah login sukses
  - Error/success alert messages
- `register.php` — Halaman registrasi dengan:
  - Validasi nama, email, password (min 6 char), konfirmasi password
  - Cek email duplikat
  - Hash password dengan `password_hash(PASSWORD_DEFAULT)`
- `logout.php` — Destroy session + redirect
- Update `includes/header.php` — Tambah `requireLogin()`, info user di sidebar, tombol logout

**Keputusan teknis:**
- Login/register menggunakan self-contained styling (CSS inline) → tidak terpengaruh oleh layout sidebar
- Password di-hash menggunakan bcrypt (default PHP) untuk keamanan
- Session menyimpan user_id, user_nama, user_email

**File yang dibuat:**
- `config/auth.php`, `login.php`, `register.php`, `logout.php`, `database_update.sql`

**File yang diubah:**
- `includes/header.php`, `database.sql`

---

#### Sesi 6: Merger Halaman Transaksi

| Item | Keterangan |
|---|---|
| **Waktu** | ±1 jam |
| **Aktivitas** | Menggabungkan halaman pemasukan & pengeluaran |

**Yang dikerjakan:**
- Membuat `transaksi.php` yang menggabungkan pemasukan + pengeluaran dalam 1 halaman
- Toggle button Pemasukan/Pengeluaran yang mengubah:
  - Hidden input tipe
  - Dropdown kategori (auto-filter by tipe)
  - Styling tombol submit (hijau vs merah)
- Tab riwayat (link `?tab=pemasukan` / `?tab=pengeluaran`)
- Sidebar menampilkan stats pemasukan DAN pengeluaran bulan ini
- Update sidebar navigasi: "Pemasukan" + "Pengeluaran" → "Transaksi"

**Alasan perubahan:**
- 2 halaman terpisah membingungkan user (kenapa harus ke halaman berbeda?)
- 1 halaman dengan toggle lebih efisien dan intuitif

**File yang dibuat:**
- `transaksi.php`

**File yang diubah:**
- `includes/header.php` (sidebar nav), `assets/js/app.js` (form handler)

---

#### Sesi 7: Perbaikan Dashboard & UX

| Item | Keterangan |
|---|---|
| **Waktu** | ±1 jam |
| **Aktivitas** | Simplifikasi dashboard + custom confirm modal |

**Yang dikerjakan:**

1. **Dashboard Cleanup**
   - Menghapus form "Tambah Transaksi" dari dashboard
   - Grafik menjadi full-width
   - Dashboard sekarang murni monitoring: saldo + grafik

2. **Custom Confirm Modal**
   - Mengganti `confirm()` browser native dengan modal custom
   - Dark themed, sesuai desain aplikasi
   - Warning icon merah, backdrop blur, animasi scale-up
   - Tombol "Batal" (abu-abu) & "Hapus" (merah)
   - Support keyboard (ESC untuk close)

3. **Cleanup Top Bar**
   - Menghapus tombol notifikasi & logout dari top bar (redundant, sudah ada di sidebar)

**File yang diubah:**
- `index.php`, `assets/js/app.js`, `assets/css/style.css`, `includes/header.php`

---

#### Sesi 8: Desain Auth Pages

| Item | Keterangan |
|---|---|
| **Waktu** | ±1 jam |
| **Aktivitas** | Redesign halaman login & register |

**Yang dikerjakan:**
- Redesign total login & register agar matching dengan dark theme dashboard
- Fitur visual baru:
  - Animated grid background
  - 3 floating glow blobs dengan animasi `float`
  - 20 floating particles hijau
  - Brand icon dengan gradient + pulse glow animation
  - Staggered field animation (setiap input muncul bertahap)
  - Card dengan shadow premium
- Responsive di mobile (480px breakpoint)

**Masalah ditemui & solusi:**
- Auth pages awalnya tidak ter-style karena menggunakan CSS dari `style.css` yang ter-override oleh layout body flex → Solusi: gunakan self-contained inline CSS

**File yang diubah:**
- `login.php`, `register.php`

---

#### Sesi 9: File Sync & Workflow

| Item | Keterangan |
|---|---|
| **Waktu** | ±30 menit |
| **Aktivitas** | Setup sync workflow workspace → htdocs |

**Masalah ditemui:**
- Workspace di `C:\m kas 3` berbeda lokasi dengan XAMPP htdocs (`C:\xampp\htdocs\m kas 3`), menyebabkan file baru tidak bisa diakses via browser (404 Not Found)

**Solusi:**
- Membuat workflow `/sync` untuk copy semua file dari workspace ke htdocs
- Menjalankan sync setelah setiap perubahan

**File yang dibuat:**
- `.agents/workflows/sync.md`

---

## Daftar Fitur Final

| No | Fitur | Status |
|---|---|---|
| 1 | Login & Register | ✅ |
| 2 | Logout | ✅ |
| 3 | Dashboard (Saldo, Pemasukan, Pengeluaran, Grafik) | ✅ |
| 4 | Tambah Transaksi (Pemasukan & Pengeluaran) | ✅ |
| 5 | Riwayat Transaksi + Search + Filter | ✅ |
| 6 | Hapus Transaksi (dengan konfirmasi modal) | ✅ |
| 7 | Pengaturan Profil Usaha | ✅ |
| 8 | Manajemen Kategori (Tambah/Hapus) | ✅ |
| 9 | Grafik Arus Kas (Chart.js) | ✅ |
| 10 | Responsive Design (Mobile/Tablet/Desktop) | ✅ |
| 11 | Dark Theme UI | ✅ |
| 12 | Toast Notification | ✅ |

---

## Daftar File Lengkap

| No | File | Ukuran | Fungsi |
|---|---|---|---|
| 1 | `database.sql` | 4 KB | Schema database + sample data |
| 2 | `database_update.sql` | 0.4 KB | Migration tabel users |
| 3 | `config/database.php` | 1.1 KB | Koneksi PDO + helper |
| 4 | `config/auth.php` | 1 KB | Session & autentikasi |
| 5 | `includes/header.php` | 4 KB | Template layout sidebar |
| 6 | `includes/footer.php` | 0.1 KB | Penutup HTML |
| 7 | `login.php` | 14.7 KB | Halaman login |
| 8 | `register.php` | 15.4 KB | Halaman registrasi |
| 9 | `logout.php` | 0.1 KB | Logout handler |
| 10 | `index.php` | 3 KB | Dashboard |
| 11 | `transaksi.php` | 8.5 KB | Input transaksi |
| 12 | `riwayat.php` | 3.6 KB | Riwayat transaksi |
| 13 | `pengaturan.php` | 4.2 KB | Pengaturan |
| 14 | `api/transaksi.php` | 2 KB | API transaksi |
| 15 | `api/kategori.php` | 2.6 KB | API kategori |
| 16 | `api/dashboard.php` | 2.7 KB | API data chart |
| 17 | `api/pengaturan.php` | 1 KB | API pengaturan |
| 18 | `assets/css/style.css` | 33 KB | Seluruh CSS |
| 19 | `assets/js/app.js` | 17.6 KB | Seluruh JavaScript |

**Total: 19 file, ~120 KB**
