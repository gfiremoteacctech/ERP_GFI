# Dokumentasi Hubungan Antar File - ERP Laravel

## 1. Sales Module (Penjualan)

### File Utama:
- **Controller**: `app/Http/Controllers/salesController.php`
- **View**: `resources/views/dashboard/salse/index-sales.blade.php`
- **JavaScript**: `public/Assets/javascript/main.js`
- **Routes**: `routes/web.php`

### Hubungan File:
```
salesController.php
├── Models yang digunakan:
│   ├── Customer.php
│   ├── Product.php
│   ├── Penjualan.php
│   ├── DetailPenjualan.php
│   ├── DetailPembayaran.php
│   ├── GroupMember.php
│   ├── MetodePembayaran.php
│   └── PengajuanKoreksiPenjualan.php
│
├── Views yang di-render:
│   ├── index-sales.blade.php (halaman utama)
│   ├── createSales.blade.php (form buat SO)
│   ├── editSales.blade.php (form edit SO)
│   ├── RevisiSales.blade.php (form revisi)
│   └── viewRequestRevisi.blade.php (lihat revisi)
│
└── JavaScript yang digunakan:
    ├── main.js (fungsi umum)
    ├── jquery-3.7.0.min.js
    ├── sweetalert2@11.js
    └── moment.min.js
```

### Routes Terkait:
```php
// Dari web.php
Route::get('/sales', [salesController::class, 'Sales'])->name('sales');
Route::get('/create-sales', [salesController::class, 'create_Sales'])->name('create-sales');
Route::post('/post-data-create-sales', [salesController::class, 'PostCreateData'])->name('postDataSales');
Route::get('/edit-Sales-Order/{id}', [salesController::class, 'EditSales'])->name('EditSo');
```

## 2. Product Module (Produk)

### File Utama:
- **Controller**: `app/Http/Controllers/ProductController.php`
- **View**: `resources/views/dashboard/product/index-product.blade.php`
- **Models**: `app/Models/Product.php`, `app/Models/Barang_Alias.php`

### Hubungan File:
```
ProductController.php
├── Models:
│   ├── Product.php
│   ├── Barang_Alias.php
│   ├── Barang_jenis.php
│   ├── Barang_Varian.php
│   └── Brand_Barang.php
│
├── Views:
│   ├── index-product.blade.php
│   ├── create-product.blade.php
│   ├── edit-product.blade.php
│   └── aliasProduct.blade.php
│
└── Export Classes:
    └── ImportProduct.php
```

## 3. Customer Module

### File Utama:
- **Controller**: `app/Http/Controllers/CustomerController.php`
- **View**: `resources/views/dashboard/customer/index_customer.blade.php`
- **Model**: `app/Models/Customer.php`

### Hubungan File:
```
CustomerController.php
├── Models:
│   ├── Customer.php
│   └── ContactPersonCustomer.php
│
└── Views:
    ├── index_customer.blade.php
    ├── create_customer.blade.php
    └── edit_customer.blade.php
```

## 4. Purchase Module (Pembelian)

### File Utama:
- **Controller**: `app/Http/Controllers/PembelianController.php`
- **View**: `resources/views/dashboard/purchase/pembelian.blade.php`
- **Model**: `app/Models/Pembelian.php`

### Hubungan File:
```
PembelianController.php
├── Models:
│   ├── Pembelian.php
│   ├── DetailPembelian.php
│   ├── Supplier.php
│   └── Product.php
│
└── Views:
    ├── pembelian.blade.php
    ├── create_purchase.blade.php
    └── edit_purchase.blade.php
```

## 5. Report Module

### File Utama:
- **Controller**: `app/Http/Controllers/ReportController.php`
- **Views**: `resources/views/dashboard/report/`
- **Export Classes**: `app/Export/`

### Hubungan File:
```
ReportController.php
├── Export Classes:
│   ├── ExportPenjualan.php
│   ├── ExportPenjualanSummary.php
│   ├── ExportPenjualanSummaryPPN.php
│   └── ExportTagihanPenjualan.php
│
├── Views:
│   ├── report-penjualan.blade.php
│   ├── report-pembelian.blade.php
│   ├── report-kas.blade.php
│   └── report-laporan-customer.blade.php
│
└── Excel Views:
    ├── penjualan-detail.blade.php
    ├── penjualan-sumary.blade.php
    └── tagihan-penjualan.blade.php
```

## 6. Layout dan Template

### File Layout Utama:
- **Main Layout**: `resources/views/layoute/latoute.blade.php`
- **Navbar**: `resources/views/layoute/navbar.blade.php`
- **Sidebar**: `resources/views/layoute/sidebar.blade.php`

### CSS dan JavaScript Global:
```
public/Assets/
├── css/
│   └── (file CSS styling)
├── javascript/
│   ├── main.js (fungsi JavaScript utama)
│   ├── jquery-3.7.0.min.js
│   ├── sweetalert2@11.js
│   ├── moment.min.js
│   └── daterangepicker.min.js
└── icon/
    └── (file ikon)
```

## 7. Authentication Module

### File Utama:
- **Controller**: `app/Http/Controllers/AuthController.php`
- **Views**: `resources/views/auth/`
- **Model**: `app/Models/User.php`

### Hubungan File:
```
AuthController.php
├── Models:
│   ├── User.php
│   └── User_Role.php
│
└── Views:
    ├── Login.blade.php
    └── Registrasi.blade.php
```

## 8. Finance Module

### File Utama:
- **Controller**: `app/Http/Controllers/FinanceController.php`
- **Views**: `resources/views/dashboard/finance_panel/`
- **Models**: `app/Models/DetailPembayaran.php`

## 9. Faktur Pajak Module

### File Utama:
- **Controller**: `app/Http/Controllers/FakturPajakController.php`
- **Views**: `resources/views/dashboard/Faktur_pajak/`
- **Model**: `app/Models/Faktur_Pajak.php`

## 10. Kas Module

### File Utama:
- **Controller**: `app/Http/Controllers/KasController.php`
- **Views**: `resources/views/dashboard/kas/`
- **Models**: `app/Models/AlurKas.php`, `app/Models/BuktiKas.php`

## Pola Hubungan Umum

### 1. Controller → Model → View
```
Controller mengambil data dari Model → 
Model berinteraksi dengan database → 
Controller mengirim data ke View → 
View menampilkan data ke user
```

### 2. JavaScript Integration
```
View (Blade) → 
JavaScript (main.js + library) → 
AJAX calls ke Controller → 
Controller response JSON → 
JavaScript update DOM
```

### 3. Route Pattern
```
web.php → 
Controller method → 
Business logic + Model interaction → 
Return view atau JSON response
```

## Dependencies Antar Module

### Sales Module Dependencies:
- Customer Module (untuk data customer)
- Product Module (untuk data produk)
- Finance Module (untuk pembayaran)
- Report Module (untuk laporan penjualan)

### Product Module Dependencies:
- Sales Module (digunakan dalam penjualan)
- Purchase Module (digunakan dalam pembelian)

### Customer Module Dependencies:
- Sales Module (untuk transaksi penjualan)
- Report Module (untuk laporan customer)

## File Konfigurasi Penting

### 1. Environment
- `.env` - konfigurasi database, mail, dll

### 2. Composer
- `composer.json` - dependencies PHP
- `composer.lock` - lock file dependencies

### 3. Laravel Config
- `config/app.php` - konfigurasi aplikasi
- `config/database.php` - konfigurasi database

### 4. Routes
- `routes/web.php` - semua route web aplikasi

## Catatan Pengembangan

1. **Naming Convention**: File menggunakan camelCase untuk controller, snake_case untuk view
2. **Structure**: Mengikuti pola MVC Laravel standar
3. **JavaScript**: Menggunakan jQuery untuk DOM manipulation dan AJAX
4. **Styling**: CSS terorganisir dalam folder Assets
5. **Database**: Menggunakan Eloquent ORM untuk database interaction

## Rekomendasi Maintenance

1. **Backup**: Selalu backup file sebelum modifikasi
2. **Testing**: Test setiap perubahan di environment development
3. **Documentation**: Update dokumentasi ini saat ada perubahan struktur
4. **Version Control**: Gunakan Git untuk tracking perubahan