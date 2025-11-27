# 🌟 Aura

<p align="center">
  <img src="public/favicon.svg" width="120" alt="Aura Logo">
</p>

<p align="center">
  <strong>Share Your Moments - A Clean & Creative Social Platform</strong>
</p>

<p align="center">
  Built with Laravel 11 | Tailwind CSS | Alpine.js
</p>

---

## ✨ About Aura

**Aura** is a modern, clean, and calm social media platform where users can share their unique energy through posts, stories, and meaningful interactions. Inspired by a minimalist design philosophy, Aura focuses on quality content and authentic connections.

### 🎯 Key Features

- **📝 Posts & Stories**: Share your moments with text, images, and videos
- **💬 Real-time Messaging**: Direct messaging with conversation threads
- **👥 Social Interactions**: Follow, like, comment, bookmark, and mention users
- **🔔 Smart Notifications**: Stay updated with real-time notifications
- **🔍 Advanced Search**: Search users, posts, and hashtags
- **🌓 Dark Mode**: Beautiful light and dark themes with smooth transitions
- **👤 User Profiles**: Customizable profiles with avatar support
- **🛡️ Admin Panel**: Complete admin dashboard for user, post, and comment management
# Aura

![Aura logo](public/favicon.svg)

Aura is a clean, calm, and modern social platform focused on quality content and meaningful interactions. This repository contains the Laravel 11 (Breeze) application used to build the Aura prototype.

This README is written to be portfolio-ready. It explains the project, how to run it locally (PowerShell instructions included), and where to look for key application pieces.

---

## Quick summary

- Project: Aura — a minimalist social platform
- Stack: Laravel 11, Tailwind CSS, Alpine.js, Vite, MySQL
- License: MIT (see `LICENSE`)

---

## Highlights / features

- Account registration & authentication (Laravel Breeze)
- Posts with images and video support
- Stories (ephemeral content visible for 24 hours)
- Direct messaging
- Mentions & basic notification creation
- Dark mode support across the app
- Admin panel for user/post/comment moderation

---

## Tech stack

- PHP 8.x + Laravel 11
- Blade + Tailwind CSS + Alpine.js
- Vite for dev & production asset bundling
- MySQL or MariaDB

---

## Local development (Windows / PowerShell)

Follow these steps to run the project locally on Windows (PowerShell):

1. Clone the repository

```powershell
git clone https://github.com/Nyxaria-27/aura-social.git
cd aura-social
```

2. Install PHP dependencies

```powershell
composer install
```

3. Install JS dependencies and build assets for development

```powershell
npm install
npm run dev
```

4. Prepare the environment

```powershell
copy .env.example .env
php artisan key:generate
# Edit .env and set DB_DATABASE, DB_USERNAME, DB_PASSWORD, and other env values
```

5. Database migration & seeding

```powershell
php artisan migrate --seed
```

Note: a simple admin seeder may create an initial admin user for convenience — please change the seeded password.

6. Serve the app

```powershell
php artisan serve --host=127.0.0.1 --port=8000
# Open http://127.0.0.1:8000
```

---

## Important files & locations

- `resources/views/welcome.blade.php` — landing page
- `resources/views/stories/create.blade.php` — story creation view (dark mode supported)
- `resources/views/components/aura-logo.blade.php` — logo component (`<x-aura-logo />`)
- `public/favicon.svg` — project favicon / logo
- `app/Http/Controllers` — core controllers (follow, message, admin controllers)
- `app/Http/Middleware` — `IsAdmin`, `CheckBannedUser` and other middleware
- `database/migrations`, `database/seeders` — database setup and seeds

---

## Tests

Run PHPUnit tests (scaffolding included):

```powershell
./vendor/bin/phpunit
```

Consider adding feature tests for: admin actions, banning/unbanning flows, story lifecycle, follow/unfollow, and messaging.

---

## Deployment notes

- Build production assets:

```powershell
npm run build
```

- Set `APP_ENV=production` in your server `.env`, configure your database, and run `php artisan migrate --force`.
- Use your preferred deployment method (Forge, Docker, Vapor, etc.).

---

## Contributing & next steps

- If you plan to include this in your portfolio, I can help add:
  - a GitHub Actions workflow to run tests and build assets on push
  - a small demo script or Docker Compose for easier local setup
  - a polished set of screenshots or a short demo GIF to include in the README

If you'd like any of the above, tell me which and I will add them.

---

## License

This project is licensed under the MIT License — see `LICENSE`.

---

## Author

**Dwi Wahyu Ramadhan**  
GitHub: [@Nyxaria-27](https://github.com/Nyxaria-27)  
Repository: [aura-social](https://github.com/Nyxaria-27/aura-social)

---

_Note: Screenshots and demo URL will be added in future updates as the project evolves._
