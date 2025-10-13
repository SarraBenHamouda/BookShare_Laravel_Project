<p align="center">
<img src="https://via.placeholder.com/800x400/4F46E5/FFFFFF?text=BookShare+Community+Platform" alt="BookShare - Community Platform for Book Lovers">
</p>

# BookShare - Community Book Sharing Platform

**BookShare** is a Laravel 12.x based community platform for book enthusiasts to share physical books, organize reading groups, and connect with fellow readers. It provides a solid foundation for book sharing reviews.

## 🎯 Project Overview

BookShare enables users to:

- **Share physical books** with community members
- **Manage personal libraries** and wishlist
- **Organize reading groups** and discussions
- **Coordinate book exchanges** and meetups
- **Track book conditions** and quality audits

## 🚀 Quick Start

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite (default) or MySQL

### Installation

1. **Clone the repository**

    ```bash
    git clone https://github.com/your-username/BookShare.git
    cd BookShare
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Setup environment**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Setup database (SQLite by default)**

    ```bash
    touch database/database.sqlite
    php artisan migrate
    php artisan db:seed
    ```

5. **Install frontend dependencies**

    ```bash
    npm install
    npm run build
    ```

6. **Start development server**
    ```bash
    php artisan serve
    ```

### Default Login Credentials

- **Admin:** super@admin.com / secret
- **Regular User:** user@user.com / secret

## 📋 Core Modules

### Phase 1 Modules (Current)

- User Authentication & Authorization
- Book Management with Categories
- User Profiles with Avatars
- Admin Dashboard with moderation tools

### Phase 2 Modules (Planned)

- Borrowing System Management
- Review & Rating System
- Wishlist & Exchange System
- Location & Meetup Management
- Book Condition & Quality Assurance

## 🛠️ Technology Stack

- **Backend:** Laravel 12.x, PHP 8.2+
- **Frontend:** Tailwind CSS, Bootstrap 5, Livewire
- **Database:** SQLite (development), MySQL (production)
- **Authentication:** Laravel Breeze with role-based permissions
- **Modules:** Custom module system for extensibility

## 👥 Development Team

This project is developed by ESPRIT students as part of learning the framework Laravel.

**Team Members**

- Sara MAAMAR - Module Developer
- Sarra BEN HAMOUDA - Module Developer
- Mariem TLILI - Module Developer
- Zaineb GUESMI - Module Developer
- Dhirar ZOGHLAMI - Module Developer

## 📁 Project Structure

```
BookShare/
├── app/                 # Core application code
├── Modules/             # Feature modules (extensible)
├── database/            # Migrations, seeders, and database
├── resources/           # Views, assets, and frontend resources
├── routes/              # Application routes
├── tests/               # Test cases
└── public/              # Publicly accessible files
```

## 🔧 Custom Commands

**Module Management**

```bash
# Create new module
php artisan module:build MODULE_NAME

# Force create module (overwrite existing)
php artisan module:build MODULE_NAME --force
```

**Development Utilities**

```bash
# Clear all caches
composer clear-all

# Code style fixing
composer pint

# Blade template formatting
npm run format
```

## 🤝 Contributing

Please read our CONTRIBUTING.md before submitting pull requests.

## 📄 License

BookShare is open-sourced software licensed under the **GPL-3.0** license.

## 🐛 Reporting Issues

If you discover any security-related issues or bugs, please see `SECURITY.md` for reporting procedures.

---

BookShare - Connecting readers, one book at a time. 📚
