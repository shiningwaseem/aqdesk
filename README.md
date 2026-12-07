# AQDesk – Community & Collaboration Platform

A role-based community platform for tech learning, knowledge sharing, events and project collaboration.

**Live:** https://aqdesk.site

## Tech stack

Laravel 12 · PHP 8.2 · MySQL · Tailwind CSS 4 · Bootstrap 5 · Vite

## Features

- Q&A with answers, voting, categories and tags
- Events with registration, podcasts and announcements
- Opportunities board with applications, and consultation requests with status updates
- Project collaboration: invitations, members, file sharing and feedback
- Admin panel: users and roles, content moderation, SEO settings, SMTP and branding settings, newsletter and contact inbox

## Run locally

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed   # set ADMIN_SEED_PASSWORD first
npm run build && php artisan serve
```

## Security note

All passwords, API keys, tokens and signing keys have been removed from this public copy. Copy `.env.example` (where present) and add your own values before running.

---

Built by **Muhammad Waseem Akhtar** · Full Stack Developer · [mwaseemakhtar.com](https://mwaseemakhtar.com) · [LinkedIn](https://www.linkedin.com/in/shiningwaseem)
