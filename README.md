# 🌱 EcoSystem - Enterprise Resource Planning (ERP) for Waste Management

> Implementasi Sistem Enterprise Resource Planning (ERP) pada Pengelolaan dan Pengolahan Sampah Berbasis Data-Driven di PT Adil Makmur Sentosa.

![Laravel](https://img.shields.io/badge/Laravel-12-red)
![PHP](https://img.shields.io/badge/PHP-8.3-blue)
![MySQL](https://img.shields.io/badge/MySQL-Database-orange)
![License](https://img.shields.io/badge/License-Educational-green)

---

## 📖 About

EcoSystem merupakan aplikasi berbasis web yang dikembangkan sebagai implementasi **Enterprise Resource Planning (ERP)** untuk mendukung proses bisnis pengelolaan sampah di **PT Adil Makmur Sentosa**.

Sistem ini dirancang untuk mengintegrasikan seluruh proses bisnis perusahaan mulai dari proses pengumpulan sampah, pemilahan, pengolahan, inventori, penjualan hingga pelaporan sehingga seluruh data tersimpan dalam satu database terpusat.

Project ini dikembangkan sebagai **Ujian Akhir Semester Mata Kuliah Sistem Business Enterprise**.

---

# 🎯 Objectives

- Mengintegrasikan seluruh proses bisnis perusahaan.
- Mengurangi pencatatan manual.
- Menyediakan database terpusat.
- Mendukung Data-Driven Decision Making.
- Mempermudah monitoring operasional perusahaan.

---

# 🚀 Features
<img width="632" height="273" alt="image" src="https://github.com/user-attachments/assets/177888f7-e857-4103-aba3-6784ca76e7cc" />

### 👤 Authentication
- Login
- Register
- Role User
- Role Admin

### ♻️ Waste Management
- Data Pengumpulan Sampah
- Data Pemilahan Sampah
- Monitoring Waste

### 📦 Product Management
- Manajemen Produk
- Inventory Produk
- Stock Monitoring

### 🛒 Sales
- Keranjang
- Checkout
- Invoice
- Order Management

### 📊 Dashboard
- Dashboard Admin
- Dashboard User
- Laporan
- Analytic Dashboard
- Reporting

### 👨‍💼 Employee
- Manajemen Data Karyawan

---

# 🏗 ERP Modules

Sistem mengimplementasikan beberapa modul ERP, antara lain:
- Waste Collection Module
- Waste Sorting Module
- Production Module
- Inventory Module
- Sales Module
- Reporting & Analytics Module

---

# 🏛 Business Process
Implementasi sistem mendukung proses bisnis berikut:

```
Pengumpulan Sampah
        │
        ▼
Pemilahan Sampah
        │
        ▼
Pengolahan
        │
        ▼
Inventory
        │
        ▼
Penjualan
        │
        ▼
Reporting & Dashboard
```

---

# 🛠 Tech Stack

### Backend
- Laravel 12
- PHP 8.3

### Frontend
- Blade
- Tailwind CSS
- JavaScript

### Database
- MySQL

### Tools
- Git
- GitHub
- Composer
- NPM
- XAMPP

---

# 📂 Project Structure
```
app/
database/
resources/
routes/
storage/
public/
```

---

# ⚙️ Installation

Clone repository
```bash
git clone https://github.com/asri-sabilla/ecosystem.git
```

Masuk ke project
```bash
cd ecosystem
```

Install dependency
```bash
composer install
npm install
```

Copy file environment
```bash
cp .env.example .env
```

Generate key
```bash
php artisan key:generate
```

Atur database pada file `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecosystem
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan server
```bash
php artisan serve
```

---

# 📷 System Modules
- Login
- Register
- Dashboard Admin
- Dashboard User
- Waste Management
- Product Management
- Cart
- Checkout
- Invoice
- Reports
- Analytics

---

# 👥 Development Team
| Name | Role |
|-------|------|
| **Asri Sabilla Putri** | Project Leader • Backend Developer • System Integration |
| **Latifah Fauzia** | Frontend Developer |
| **Putri Humairah** | Database Designer |

---

# 📚 Academic Project

**Course**
Sistem Business Enterprise

**University**
Universitas Ary Ginanjar

**Year**
2026

---

# 📄 License
© 2026 EcoSystem Team
