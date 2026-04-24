# Activity Logging & Fine Management System

Dokumentasi lengkap untuk fitur Activity Logging dan Fine Management yang baru ditambahkan.

## 📋 Fitur yang Ditambahkan

### 1. **Activity Logging**
Sistem pencatatan aktivitas komprehensif yang mencatat setiap aksi pengguna di sistem.

**Aktivitas yang Dilog:**
- `LOGIN` - User berhasil login
- `LOGOUT` - User keluar dari sistem
- `BORROWING_CREATED` - Peminjaman baru dibuat
- `BORROWING_RETURNED` - Buku dikembalikan
- `BORROWING_UPDATED` - Data peminjaman diubah
- `BORROWING_DELETED` - Peminjaman dihapus
- `FINE_PAID` - Denda dibayar
- `FINE_DELETED` - Denda dihapus

**Data yang Tersimpan:**
- User ID (siapa melakukan aksi)
- Jenis aktivitas
- Deskripsi aktivitas
- Tipe model dan ID (apa yang diakses)
- Nilai lama dan nilai baru (untuk tracking perubahan)
- IP Address
- User Agent (browser info)
- Timestamp

### 2. **Fine Management (Sistem Denda)**
Sistem otomatis untuk menghitung dan mengelola denda keterlambatan pengembalian buku.

**Fitur:**
- ✅ Perhitungan denda otomatis saat buku dikembalikan
- ✅ Denda: **Rp 5.000 per hari** keterlambatan
- ✅ Tidak ada batas maksimal denda
- ✅ Tracking pembayaran denda
- ✅ Metode pembayaran (tunai, transfer, cek)
- ✅ Admin dapat menandai denda sebagai lunas

---

## 🗄️ Database Schema

### Table: `activity_logs`
```sql
CREATE TABLE activity_logs (
    id BIGINT PRIMARY KEY,
    user_id BIGINT FOREIGN KEY -> users.id,
    activity VARCHAR(255),
    description VARCHAR(255) NULLABLE,
    model_type VARCHAR(255) NULLABLE,
    model_id BIGINT NULLABLE,
    old_values JSON NULLABLE,
    new_values JSON NULLABLE,
    ip_address VARCHAR(255) NULLABLE,
    user_agent VARCHAR(255) NULLABLE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    INDEX(user_id, created_at),
    INDEX(activity, created_at)
);
```

### Table: `fines`
```sql
CREATE TABLE fines (
    id BIGINT PRIMARY KEY,
    borrowing_id BIGINT FOREIGN KEY -> borrowings.id,
    user_id BIGINT FOREIGN KEY -> users.id,
    days_late INT,
    amount_per_day DECIMAL(10,2),
    total_amount DECIMAL(10,2),
    is_paid BOOLEAN DEFAULT false,
    paid_at TIMESTAMP NULLABLE,
    payment_method VARCHAR(255) NULLABLE,
    notes VARCHAR(255) NULLABLE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    INDEX(user_id, is_paid),
    INDEX(borrowing_id)
);
```

---

## 📦 Files yang Dibuat/Dimodifikasi

### ✨ Files Baru
```
app/Models/ActivityLog.php
app/Models/Fine.php
app/Http/Controllers/Admin/FineController.php
database/migrations/2026_04_23_000001_create_activity_logs_table.php
database/migrations/2026_04_23_000002_create_fines_table.php
resources/views/admin/fines_index.blade.php
resources/views/admin/fines_show.blade.php
```

### ✏️ Files yang Dimodifikasi
```
app/Models/Borrowing.php - Tambah relasi fines()
app/Models/User.php - Tambah relasi fines()
app/Http/Controllers/AuthController.php - Tambah logging login/logout
app/Http/Controllers/Admin/BorrowingController.php - Tambah logging dan fine calculation
routes/web.php - Tambah routes untuk fines
```

---

## 🚀 Installation & Setup

### Step 1: Run Migrations
```bash
php artisan migrate --force
```

Atau menggunakan script yang disediakan:
```bash
php run-migrations.php
```

### Step 2: Verify Database
Periksa apakah tabel `activity_logs` dan `fines` sudah terbuat:
```bash
php artisan tinker
>>> Schema::getTables()
>>> DB::table('activity_logs')->count()
>>> DB::table('fines')->count()
```

### Step 3: Clear Cache (Opsional)
```bash
php artisan config:clear
php artisan cache:clear
```

---

## 💻 API & Usage

### Activity Logging
```php
// Mencatat aktivitas
ActivityLog::log(
    'LOGIN',                                    // Jenis aktivitas
    'User berhasil login',                     // Deskripsi
    User::class,                               // Model type
    auth()->id(),                              // Model ID
    null,                                      // Old values
    ['role' => 'admin']                        // New values
);

// Query activity logs
$logs = ActivityLog::where('user_id', auth()->id())
    ->orderBy('created_at', 'desc')
    ->get();

// Get logs untuk model tertentu
$logs = ActivityLog::where('model_type', Borrowing::class)
    ->where('model_id', $borrowing->id)
    ->get();
```

### Fine Management
```php
// Menghitung denda
$fine_amount = Fine::calculateFine($borrowing);

// Membuat/update denda otomatis
$fine = Fine::createOrUpdateFine($borrowing);

// Get denda pending user
$pending = Fine::getPendingFines($user_id);

// Total denda belum lunas
$total = Fine::getTotalUnpaidFines($user_id);

// Tandai sebagai lunas
$fine->markAsPaid('cash');
```

---

## 🎯 Routes

### Admin Routes
```
GET    /admin/fines              - List semua denda
GET    /admin/fines/{fine}       - Detail denda
PATCH  /admin/fines/{fine}/mark-as-paid - Tandai lunas
DELETE /admin/fines/{fine}       - Hapus denda
```

---

## 📊 Admin Dashboard Features

### Fines Management Page
Admin dapat:
- ✅ Melihat list semua denda
- ✅ Filter berdasarkan status (lunas/belum lunas)
- ✅ Mencari berdasarkan user atau buku
- ✅ Melihat detail denda
- ✅ Tandai denda sebagai lunas
- ✅ Menentukan metode pembayaran
- ✅ Menambah catatan pembayaran
- ✅ Menghapus record denda

---

## 🔧 Customization

### Mengubah Nominal Denda
Edit file `app/Models/Fine.php`:
```php
private const FINE_PER_DAY = 5000; // Ubah ke nilai yang diinginkan
```

### Menambah Tipe Pembayaran
Edit form di `resources/views/admin/fines_show.blade.php`:
```html
<select name="payment_method">
    <option value="cash">Tunai</option>
    <option value="transfer">Transfer</option>
    <option value="check">Cek</option>
    <option value="debit_card">Kartu Debit</option>
</select>
```

### Menambah Log Activity Baru
Di controller manapun:
```php
ActivityLog::log(
    'ACTIVITY_NAME',
    'Deskripsi aktivitas',
    ModelClass::class,
    $model->id
);
```

---

## 📝 Query Examples

### Get Activity Log Statistik
```php
// Total login dalam sebulan terakhir
$logins = ActivityLog::where('activity', 'LOGIN')
    ->where('created_at', '>=', now()->subMonth())
    ->count();

// User yang paling aktif
$activeUsers = ActivityLog::selectRaw('user_id, COUNT(*) as total')
    ->groupBy('user_id')
    ->orderByDesc('total')
    ->limit(10)
    ->get();

// Aktivitas per user
$userLogs = ActivityLog::where('user_id', $userId)
    ->orderBy('created_at', 'desc')
    ->paginate(20);
```

### Get Fine Statistik
```php
// Total denda belum lunas
$unpaidTotal = Fine::where('is_paid', false)->sum('total_amount');

// Denda terbayar bulan ini
$paidThisMonth = Fine::where('is_paid', true)
    ->where('paid_at', '>=', now()->startOfMonth())
    ->sum('total_amount');

// User dengan denda terbanyak
$topDebtors = Fine::selectRaw('user_id, COUNT(*) as fine_count, SUM(total_amount) as total')
    ->where('is_paid', false)
    ->groupBy('user_id')
    ->orderByDesc('total')
    ->get();
```

---

## ✅ Testing

### Test Activity Log Creation
```bash
php artisan tinker
>>> Auth::loginUsingId(1)
>>> ActivityLog::log('TEST', 'Test activity')
>>> ActivityLog::latest()->first()
```

### Test Fine Calculation
```bash
php artisan tinker
>>> $borrowing = Borrowing::find(1)
>>> Fine::calculateFine($borrowing)
>>> Fine::createOrUpdateFine($borrowing)
```

---

## 🐛 Troubleshooting

### Migration Error: "Table already exists"
Berarti migrations sudah pernah dijalankan. Cek:
```bash
php artisan migrate:status
```

### Fine tidak terbuat saat pengembalian
- Pastikan `returned_at` lebih besar dari `due_date`
- Check log untuk error di `storage/logs/laravel.log`

### Activity log tidak muncul
- Pastikan user sudah authenticated
- Check IP address tidak ter-filter
- Cek timezone di `.env` sudah benar

---

## 📋 Future Enhancements

Saran untuk pengembangan lebih lanjut:
- [ ] Report/export denda ke Excel
- [ ] Automated email notification untuk denda
- [ ] SMS reminder untuk keterlambatan
- [ ] Fine payment history per user
- [ ] Activity log dashboard dengan chart
- [ ] Advanced filtering untuk activity logs
- [ ] Soft delete untuk denda (archive)
- [ ] Late fee configuration (bisa diubah via admin panel)

---

## 📞 Support

Jika ada pertanyaan atau error:
1. Cek `IMPLEMENTATION_SUMMARY.md`
2. Cek Laravel logs: `storage/logs/laravel.log`
3. Gunakan `php artisan tinker` untuk debug
4. Pastikan migrations sudah dijalankan dengan `php artisan migrate:status`

---

Generated: April 23, 2026
