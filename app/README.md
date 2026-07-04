# Align CRM

A full-stack CRM application built with Laravel, Blade, PostgreSQL, Tailwind CSS, and Alpine.js — built as a portfolio project demonstrating full-stack and frontend web development skills.

![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-4169E1?logo=postgresql)
![TailwindCSS](https://img.shields.io/badge/Tailwind-3-06B6D4?logo=tailwindcss)

## Features

- **Leads** — capture and qualify prospects, convert to customers
- **Customers** — full account records with linked deals, tasks, and notes
- **Deals** — sales pipeline tracking with stage (New → Proposal → Negotiation → Won/Lost)
- **Kanban Pipeline Board** — drag-and-drop deal stage management
- **Tasks** — due dates, completion tracking, bulk actions (complete/incomplete/delete)
- **Notes** — polymorphic notes attachable to any Lead, Customer, or Deal
- **Dashboard** — pipeline value, open deals, upcoming tasks at a glance
- **Authorization** — per-user data ownership via Laravel Policies
- **Responsive UI** — mobile-friendly sidebar navigation, card-based mobile layouts
- **Custom design system** — Space Grotesk / Inter / JetBrains Mono typography, branded color palette

## Tech Stack

- **Backend:** Laravel 11, PHP 8.5
- **Frontend:** Blade templates, Tailwind CSS, Alpine.js
- **Database:** PostgreSQL
- **Auth:** Laravel Breeze

## Screenshots

*(Add screenshots here — see "Adding Screenshots" section below)*

## Local Setup

1. Clone the repository
```bash
   git clone https://github.com/YOUR_USERNAME/align-crm.git
   cd align-crm
```

2. Install PHP dependencies
```bash
   composer install
```

3. Install JS dependencies
```bash
   npm install
```

4. Copy the environment file and generate an app key
```bash
   cp .env.example .env
   php artisan key:generate
```

5. Configure your database in `.env` (PostgreSQL by default)

6. Run migrations and seed sample data
```bash
   php artisan migrate --seed
```

7. Build frontend assets
```bash
   npm run build
```

8. Start the dev server
```bash
   php artisan serve
```

9. Visit `http://127.0.0.1:8000` — log in with the seeded demo account:
   - **Email:** `demo@crm.test`
   - **Password:** `password`

## Project Structure

app/
├── Http/Controllers/    # Lead, Customer, Deal, Task, Note, Dashboard controllers
├── Models/              # Eloquent models with relationships
├── Policies/            # Per-model authorization (ownership-based)
resources/views/
├── layouts/             # App shell (sidebar nav) + Breeze auth layout
├── components/          # Reusable Blade components (logo, notes-panel, tasks-panel, stage-badge)
├── leads/ customers/ deals/ tasks/   # CRUD views per resource
database/
├── migrations/          # Schema for leads, customers, deals, tasks, notes
├── seeders/             # CrmSeeder with realistic sample data



## License

This project is open-sourced for portfolio/demonstration purposes.
