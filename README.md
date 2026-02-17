# FengshuiKu CMS

A powerful Admin Panel for FengshuiKu built with Laravel, AdminLTE, and Vite.

## 🚀 Installation & Setup

Follow these steps to get the project running locally:

### 1. Clone the Repository

```bash
git clone <repository-url>
cd FengshuiKu-CMS
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Configure your database connection in the `.env` file.

### 4. Database Setup

```bash
# Run migrations and seeders
php artisan migrate --seed
```

### 5. Frontend Compilation

```bash
# For development
npm run dev

# For production
npm run build
```

---

## 🛠 Features & Development

This project includes custom tools to speed up development.

### 🔐 Managing Permissions (RBAC)

Permissions are managed based on route names (Shield-like).

**Sync Permissions from Routes:**

```bash
php artisan rbac:generate --purge
```

**Assign Super Admin Role:**

```bash
php artisan rbac:super-admin user@example.com
```

---

## 📚 Documentation

- [Knowledge Vector Sync Guide](./VECTOR_SYNC_GUIDE.md)

---

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
