# 🚀 DEPLOY KE HOSTINGER SHARED HOSTING

Proyek sudah **100% SIAP** untuk upload! Semua assets sudah di-build dan di-optimize.

## 📋 CHECKLIST UPLOAD (cPanel File Manager)

### 1. **Upload Files**

```
✅ ZIP seluruh folder project (kecuali node_modules/, vendor/)
✅ Upload ZIP ke public_html/isaca19 (atau subdomain folder)
✅ Extract ZIP
✅ UPLOAD .env.hostinger sebagai .env (rename!)
```

### 2. **Konfigurasi Database (phpMyAdmin)**

```
1. Buat database baru di cPanel → MySQL Databases
2. Buat user DB + assign ke database
3. Edit .env:
   DB_DATABASE=nama_db_anda
   DB_USERNAME=user_db_anda
   DB_PASSWORD=pass_db_anda
4. Import: database/migrations → phpMyAdmin → Import SQL (atau jalankan manual)
```

### 3. **Midtrans Sandbox Keys** (WAJIB!)

```
Edit .env:
MIDTRANS_CLIENT_KEY=SB-Mid-server-xxxxxx  # Dari dashboard.sandbox.midtrans.com
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxx
```

### 4. **Email Hostinger**

```
Edit .env (opsional):
MAIL_USERNAME=noreply@isaca19.ur-braindevpro.com
MAIL_PASSWORD=password_email_anda
```

### 5. **Permissions (File Manager)**

```
Klik kanan folder → Change Permissions:
storage/ → 775
bootstrap/cache/ → 775
public/build/ → 755
```

### 6. **Admin User**

```
Jalankan sekali via phpMyAdmin atau form registrasi:
php artisan db:seed --class=AdminUserSeeder
(Nanti manual via phpMyAdmin jika tidak bisa artisan)
```

## ✅ Verifikasi

```
✅ APP_URL=https://isaca19.ur-braindevpro.com
✅ Midtrans SNAP (test payment Rp10.000)
✅ Login admin
✅ Export Excel/PDF
✅ Email approval user
```

## ⚠️ Troubleshooting

```
Error 500 → Cek .env permissions 644
Assets tidak load → public/build/ permissions 755
Migration error → phpMyAdmin import manual
Midtrans error → Cek sandbox keys
```

**Upload sekarang → Live dalam 15 menit!** 🎉
