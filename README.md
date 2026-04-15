# Premium Admin Dashboard

A modern, premium admin dashboard template built with Laravel, Tailwind CSS, and Alpine.js.

## ✨ Features

- **📊 Dashboard** — KPI cards, revenue charts, recent activity feed, and top services table
- **🔧 Services** — Service management page with status indicators, search, and action buttons
- **👤 My Profile** — Profile page with avatar display (via ui-avatars API), personal info form, and account details
- **⚙️ Settings** — Notification toggles, privacy controls, preferences (language, timezone, currency), and appearance settings
- **🚪 Logout** — Logout functionality in sidebar and profile dropdown
- **📱 Responsive Sidebar** — Collapsible gradient sidebar with mobile support
- **🌙 Dark Mode** — Full dark mode support with persistent toggle

## 🛠️ Tech Stack

- **Laravel** — PHP framework
- **Tailwind CSS v4** — Utility-first CSS framework
- **Alpine.js** — Lightweight JavaScript framework for interactivity
- **Vite** — Build tool for frontend assets

## 📁 Project Structure

```
app/Http/Controllers/
├── DashboardController.php
├── ServicesController.php
├── ProfileController.php
└── SettingsController.php

resources/views/
├── layouts/app.blade.php          # Main layout with top nav
├── components/sidebar.blade.php   # Responsive sidebar
├── dashboard/index.blade.php      # Dashboard page
├── services/index.blade.php       # Services page
├── profile/index.blade.php        # Profile page
└── settings/index.blade.php       # Settings page

routes/
└── web.php                        # All route definitions
```

## 🚀 Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- npm

### Installation

```bash
# Clone the repository
git clone https://github.com/ayush19631/premium-admin-dashboard.git
cd premium-admin-dashboard

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Set up environment
cp .env.example .env
php artisan key:generate

# Run database migrations
php artisan migrate

# Build frontend assets
npm run build

# Start the development server
php artisan serve
```

### Development

```bash
# Run Vite dev server (hot reload)
npm run dev

# In another terminal, run Laravel server
php artisan serve
```

Visit `http://localhost:8000` to see the dashboard.

## 🎨 Customization

- **Colors** — Edit `resources/css/app.css` and Tailwind utility classes in blade templates
- **Sidebar Items** — Edit `resources/views/components/sidebar.blade.php` to add or remove navigation items
- **User Data** — Update controllers in `app/Http/Controllers/` to connect to your database
- **Dark Mode** — Controlled via Alpine.js with `localStorage` persistence

## 📄 Routes

| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | `/` | dashboard | DashboardController@index |
| GET | `/services` | services | ServicesController@index |
| GET | `/profile` | profile | ProfileController@index |
| GET | `/settings` | settings | SettingsController@index |
| POST | `/logout` | logout | Closure (redirect) |

## 📜 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
