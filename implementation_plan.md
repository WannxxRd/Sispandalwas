# Fitur Menu Profil User

## Ringkasan

Menambahkan halaman **Profil** di aplikasi user (sisi publik) dengan dua fitur:
1. **Edit Informasi Akun** — nama, email, nomor telepon, dan password
2. **Permintaan Hapus Akun** — user mengajukan permohonan, dan **super admin menyetujui/menolaknya** di panel admin

---

## Desain Sistem

### Alur Hapus Akun
```
User klik "Hapus Akun" → isi alasan → status = "deletion_requested"
  ↓
Admin melihat badge notifikasi di menu User
  ↓
Admin approve → akun dihapus  |  Admin reject → status dibersihkan, user dinotif
```

### Data Tambahan di Tabel `users`
- `deletion_requested_at` (timestamp, nullable) — kapan user mengajukan
- `deletion_reason` (text, nullable) — alasan yang ditulis user

---

## Proposed Changes

---

### Database

#### [NEW] Migration `add_deletion_request_to_users_table`
- Tambah kolom `deletion_requested_at` (nullable timestamp) 
- Tambah kolom `deletion_reason` (nullable text)

---

### Model

#### [MODIFY] [User.php](file:///c:/Users/ASUS%20THUF/raja-ampat-dive-booking/app/Models/User.php)
- Tambah `deletion_requested_at`, `deletion_reason` ke fillable
- Tambah cast `deletion_requested_at => 'datetime'`
- Tambah helper `hasDeletionRequest(): bool`

---

### Routes & Livewire

#### [NEW] `app/Livewire/UserProfile.php`
Component Livewire full-page dengan fungsi:
- `mount()` — load data user + profil (boat/landbase)
- `saveProfile()` — simpan nama, email, phone, password
- `requestDeletion()` — set `deletion_requested_at` + `deletion_reason`
- `cancelDeletionRequest()` — batalkan permintaan jika belum disetujui
- **Layout**: `layouts.app`

#### [NEW] `resources/views/livewire/user-profile.blade.php`
Halaman profil premium dengan:
- **Card info profil** (avatar inisial, nama, role, status)
- **Form edit** — nama, email, telepon, password baru (opsional)
- **Bagian profil spesifik** — nama kapal/homestay sesuai role
- **Danger zone** — tombol "Ajukan Penghapusan Akun" dengan textarea alasan + konfirmasi modal
- Badge status jika ada permintaan hapus yang pending

#### [MODIFY] [web.php](file:///c:/Users/ASUS%20THUF/raja-ampat-dive-booking/routes/web.php)
Tambah route `/profile` → `UserProfile::class` dengan nama `profile`

---

### Navbar

#### [MODIFY] [app.blade.php](file:///c:/Users/ASUS%20THUF/raja-ampat-dive-booking/resources/views/layouts/app.blade.php)
Tambah link "Profil" di navbar authenticated section.

---

### Admin Panel

#### [MODIFY] [ManageUsersNew.php](file:///c:/Users/ASUS%20THUF/raja-ampat-dive-booking/app/Livewire/Admin/ManageUsersNew.php)
- Tambah method `approveDeletion(int $id)` — hapus akun user
- Tambah method `rejectDeletion(int $id)` — clear `deletion_requested_at` + `deletion_reason`
- Tambah variabel `$deletionRequestCount` ke render untuk badge notifikasi

#### [MODIFY] [manage-users-new.blade.php](file:///c:/Users/ASUS%20THUF/raja-ampat-dive-booking/resources/views/livewire/admin/manage-users-new.blade.php)
- Tambah badge "⚠ X permintaan hapus" di header
- Tambah tab/filter untuk menampilkan hanya user yang meminta penghapusan
- Di tabel: tampilkan badge "Minta Hapus" + tombol Setujui/Tolak untuk user tersebut
- Tampilkan alasan saat hover/expand

#### [MODIFY] [admin.blade.php](file:///c:/Users/ASUS%20THUF/raja-ampat-dive-booking/resources/views/layouts/admin.blade.php)
Tambah badge notifikasi angka di menu "User" di sidebar jika ada permintaan hapus pending.

---

## Verification Plan

### Manual Verification
1. Login sebagai user biasa → buka `/profile`
2. Edit nama/email/telepon → simpan → verifikasi berubah
3. Ajukan hapus akun → cek badge muncul di admin panel
4. Login sebagai admin → menu User → lihat request → Setujui → akun terhapus
5. Test reject: ajukan lagi → admin tolak → verifikasi status bersih
