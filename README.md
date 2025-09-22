# 🚀 Laravel + Oracle Project Setup

Panduan lengkap untuk menjalankan project Laravel yang menggunakan database **Oracle**.

---

## 📂 1. Clone Repository
Clone project dari GitHub:
```bash
git clone https://github.com/Ariffadillahh/pbl_sinergi.git
cd pbl_sinergi
```

## 📦 Install Dependencies
```bash
composer install
```

```bash
npm install
```

```bash
composer require yajra/laravel-oci8:^12
```

## ⚙️ Konfigurasi Environment
```bash
cp .env.example .env

//Lalu ubah menjadi
DB_CONNECTION=oracle
DB_HOST=localhost
DB_PORT=1521
DB_SERVICE_NAME=FREEPDB1
DB_USERNAME=SINERGI
DB_PASSWORD=arif123
```

```bash
php artisan key:generate
```

## ▶️ Menjalankan Aplikas
```bash
//untuk BE
php artisan serve

//untuk FE
npm run dev
```


