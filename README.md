<h1 align="center">🏋️ Nuansa Gym</h1>
<p align="center">
  Website modern untuk fitness center <b>Nuansa Gym</b> dengan fitur membership, artikel, galeri, dan login admin.  
  Dibangun menggunakan <b>Laravel 12</b>, <b>Bootstrap 5</b>, <b>PHP</b>, dan <b>MySQL</b>.
</p>

---

## 🚀 Fitur Utama

- 🏠 **Landing Page** → Menu: *Home, Tentang Kami, Membership, Galeri, Testimoni, Artikel, Kontak*.
- 📰 **Artikel** → Admin bisa menambah, mengedit, dan menghapus artikel.
- 👤 **Login Admin** → Autentikasi khusus admin untuk mengelola konten.
- 💳 **Membership** → 3 paket membership, pendaftaran diarahkan ke WhatsApp.
- 📷 **Galeri Foto** → Menampilkan fasilitas gym.
- 📱 **Responsive** → Desain dengan Bootstrap agar nyaman di semua perangkat.

---

## 🛠️ Teknologi

- **Backend**: Laravel 12 (PHP 8.2)
- **Frontend**: Bootstrap 5
- **Database**: MySQL
- **Server**: Apache (Laragon/XAMPP)
- **Auth**: Custom login untuk admin

---

## ⚡ Instalasi

Salin perintah berikut langsung di terminal:

```bash
# Clone project
git clone https://github.com/username/nuansa-gym.git
cd nuansa-gym

# Install dependency
composer install

# Copy konfigurasi
cp .env.example .env

# Edit file .env (sesuaikan database)
# DB_DATABASE=nuansa_gym
# DB_USERNAME=root
# DB_PASSWORD=

# Generate key & migrasi database
php artisan key:generate
php artisan migrate --seed

# Jalankan server
php artisan serve
