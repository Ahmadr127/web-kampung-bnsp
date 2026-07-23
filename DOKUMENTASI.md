# Dokumentasi Kode Program — Website Pendaftaran Lomba Kampung

Dokumen ini memenuhi **Kelompok Pekerjaan 2** asesmen FR.IA.02 (Pemrogram Muda / Associate Programmer): dokumentasi tools, bahasa, library, struktur source code, serta catatan debugging & pengujian.

**Skema:** Pemrogram Muda (Associate Programmer) — `005/SSK/LSP-EDI/I/2026`  
**Aplikasi:** Website pendaftaran lomba kampung (event 17 Agustus)

---

## 1. Spesifikasi Program (Ringkas)

Aplikasi berbasis web untuk:

1. Menampilkan landing page publik (nama kampung, event, daftar lomba + deskripsi/gambar)
2. Autentikasi: registrasi (role `user`) dan login (`user` / `admin`)
3. Pendaftaran peserta per lomba (butuh login)
4. Panel admin (sidebar): CRUD konten publik, event, lomba, data pendaftaran, juara
5. Export PDF sertifikat juara (library DomPDF)
6. Notifikasi email konfirmasi pendaftaran + tautan WhatsApp panitia

---

## 2. Tools / Software yang Digunakan

| Tools | Kegunaan |
|-------|----------|
| PHP 8.3+ | Runtime bahasa server |
| Composer | Manajemen dependency PHP |
| Node.js + npm | Build aset frontend (Vite) |
| Laravel 13 | Framework web |
| MySQL (XAMPP/LAMPP) | Basis data |
| Vite 8 + Tailwind CSS 4 | Bundling & styling UI |
| VS Code / Cursor | Text editor source code |
| Git | Version control (opsional) |
| PHPUnit | Unit / Feature testing |

---

## 3. Bahasa Pemrograman & Teknologi

- **PHP** (Laravel, Eloquent ORM, Blade)
- **SQL** (via migration MySQL)
- **HTML / CSS** (Tailwind utility)
- **JavaScript** (entrypoint Vite `resources/js/app.js`)

---

## 4. Library, Komponen Pre-existing & Framework

| Paket | Fungsi |
|-------|--------|
| `laravel/framework` | Framework utama (routing, auth session, Eloquent, Mail, Validation) |
| `barryvdh/laravel-dompdf` | Generate & unduh PDF sertifikat juara |
| Laravel Mail (`MAIL_MAILER=log` untuk demo lokal) | Email konfirmasi pendaftaran |
| WhatsApp `wa.me` | Tautan chat panitia (library/komponen eksternal berbasis URL) |
| Tailwind CSS 4 + Vite | UI responsive |
| PHPUnit | Pengujian otomatis |

---

## 5. Struktur Source Code Utama

```
app/
  Http/Controllers/          # Controller publik, auth, admin
  Http/Middleware/           # EnsureUserIsAdmin
  Http/Requests/             # Validasi Form Request
  Mail/                      # Mailable konfirmasi
  Models/                    # User, Setting, Event, Lomba, Pendaftaran, Juara
  Services/                  # CertificatePdfService, RegistrationNotifier
database/migrations/         # Skema tabel
database/seeders/            # Data awal admin + lomba
resources/views/             # Blade: landing, auth, admin, pdf, emails
routes/web.php               # Definisi route
tests/Feature|Unit/          # Pengujian
DOKUMENTASI.md               # Dokumen ini
```

### Prinsip OOP yang diterapkan

- **Model Eloquent** dengan relasi (`hasMany`, `belongsTo`)
- **Service class** memisahkan logika PDF & notifikasi dari controller
- **Middleware** untuk otorisasi role admin
- **Form Request** untuk validasi terstruktur
- **Inheritance** controller dari `App\Http\Controllers\Controller`

---

## 6. Cara Menjalankan (XAMPP / Local)

1. Pastikan MySQL aktif, buat database `web_kampung_bnsp`
2. Salin `.env.example` → `.env` (sudah tersedia), sesuaikan DB
3. Jalankan:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm install && npm run build
   php artisan serve
   ```
4. Buka `http://127.0.0.1:8000`

### Akun seeder

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@kampung.test` | `password` |
| User | `user@kampung.test` | `password` |

---

## 7. Daftar Halaman / Tampilan (≥ 5)

1. Landing page (`/`)
2. Daftar lomba (`/lomba`)
3. Detail lomba (`/lomba/{slug}`)
4. Login & Register
5. Form pendaftaran lomba (`/lomba/{slug}/daftar`)
6. Panel admin: dashboard, konten publik, event, lomba, pendaftaran, juara + PDF

---

## 8. Pengujian Unit / Feature

Jalankan:

```bash
php artisan test
```

Cakupan uji yang disediakan:

- Registrasi user (role `user`)
- Login admin & proteksi middleware admin
- Store pendaftaran + assert email terkirim
- Export PDF sertifikat juara
- Logika sisa kuota lomba

---

## 9. Catatan Debugging

Beberapa isu yang diperbaiki selama pengembangan:

1. **Route model binding lomba** — publik memakai `{lomba:slug}`, admin tetap ID agar CRUD tidak bentrok saat slug diubah.
2. **Validasi double-daftar** — dicek di `StorePendaftaranRequest::withValidator` + unique DB `(user_id, lomba_id)`.
3. **Email gagal di lingkungan tanpa SMTP** — `RegistrationNotifier` membungkus `Mail::send` dengan try/catch + log, driver default `log` agar demo XAMPP tetap aman.
4. **Upload gambar** — disimpan di `storage/app/public` dan diakses via `php artisan storage:link`.

---

## 10. Mapping Unit Kompetensi FR.IA.02

| Kode Unit | Bukti |
|-----------|-------|
| J.620100.009.01 Menggunakan Spesifikasi Program | Dokumen ini + rencana fitur |
| J.620100.016.01 Guidelines & Best Practices | Form Request, validasi, Blade layout, PSR |
| J.620100.017.02 Pemrograman Terstruktur | Alur controller → service → model |
| J.620100.018.02 OOP | Model, Service, Middleware, inheritance |
| J.620100.019.02 Library Pre-existing | DomPDF, Mail, WhatsApp link, Tailwind |
| J.620100.021.02 Akses Basis Data | Migration + Eloquent CRUD |
| J.620100.023.02 Dokumen Kode Program | `DOKUMENTASI.md` + PHPDoc service |
| J.620100.025.02 Debugging | Catatan di §9 |
| J.620100.033.02 Pengujian Unit | `tests/Feature/*`, `tests/Unit/*` |
