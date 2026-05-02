# QuizPortal

QuizPortal is a Laravel 12 web application for online quizzes and examinations. It includes:

- Admin, Teacher, and Student roles
- Quiz creation and publishing
- Question bank with MCQ options
- Quiz assignment to students
- Timed attempts with auto-submit
- Auto-grading and result review
- Attempt history and leaderboard

## Tech Stack

- Laravel 12
- PHP 8.2+
- Blade
- Tailwind CSS
- Alpine.js
- Laravel Breeze
- Spatie Laravel Permission

## Prerequisites

Install these before running the project:

- PHP 8.2 or higher
- Composer 2.x
- Node.js 20.x and npm
- SQLite or MySQL 8+

Required PHP extensions:

- `pdo`
- `pdo_sqlite` for SQLite, or `pdo_mysql` for MySQL
- `mbstring`
- `openssl`
- `tokenizer`
- `xml`
- `ctype`
- `json`
- `bcmath`

## Getting Started - Complete Setup Guide

This section provides a complete step-by-step guide to set up QuizPortal with all test data seeded and ready for immediate testing of all functionality.

### Step 1: Clone Repository & Navigate

```powershell
cd /path/to/QuizPortal
```

### Step 2: Install PHP Dependencies

```powershell
composer install
```

### Step 3: Install Node.js Dependencies

```powershell
npm install
```

### Step 4: Create Environment File

If `.env` already exists, skip this step.

```powershell
Copy-Item .env.example .env
```

### Step 5: Generate Application Key

```powershell
php artisan key:generate
```

### Step 6: Create SQLite Database (SQLite Only)

If using SQLite, create the database file (if `database\database.sqlite` already exists, skip this):

```powershell
New-Item database\database.sqlite -ItemType File
```

**For MySQL**: Update `.env` with your database credentials (see [MySQL Setup](#mysql-setup) section below).

### Step 7: Run Database Migrations & Seeders

This creates all tables and populates them with comprehensive test data:

```powershell
php artisan migrate:fresh --seed
```

This command will:

- Create all database tables
- Create 3 core users: Admin, Teacher, Student (+ 2 additional student accounts for testing)
- Create 5 quiz categories
- Create 10 realistic quizzes with 3 questions each (4 options per question)
- Create 10 completed quiz attempts with full answer history and scores
- Set up all roles (admin, teacher, student) and permissions (14 permissions total)

### Step 8: Build Frontend Assets

Build optimized frontend assets:

```powershell
npm run build
```

Or run in development mode (auto-rebuilds on file changes):

```powershell
npm run dev
```

### Step 9: Start the Application

In a new terminal, start the Laravel development server:

```powershell
php artisan serve
```

The app will be available at **http://127.0.0.1:8000**

---

## Testing Immediately After Setup

After seeding, the database contains:

**5 Test User Accounts:**
| Email | Password | Role |
|-------|----------|------|
| `admin@quizportal.com` | `password` | Admin |
| `teacher@quizportal.com` | `password` | Teacher |
| `student@quizportal.com` | `password` | Student |
| `john@quizportal.com` | `password` | Student |
| `jane@quizportal.com` | `password` | Student |

**10 Sample Quizzes with:**

- 30 total questions (3 per quiz)
- 120 total options (4 per question)
- Mix of published/draft/scheduled quizzes
- Assigned to student accounts for testing access control

**10 Completed Quiz Attempts with:**

- Full answer history tracked
- Mix of passed/failed scores
- Realistic attempt durations
- Student result and leaderboard data

**Testing Scenarios Available:**

1. **Login as different roles** — Test role-based access control
2. **View assigned quizzes** — Students see only their assigned quizzes
3. **Review attempt history** — Students see their past attempts with scores/answers
4. **Check leaderboard** — See scoring across multiple attempts
5. **Create new quiz** — Teacher can create additional quizzes
6. **Attempt a quiz** — Take a quiz, get auto-scored based on answers
7. **Admin reporting** — View global stats and user management

---

## Development Mode

To run all services together (Laravel server, queue, logs, Vite dev server):

```powershell
composer run dev
```

Or run services manually in separate terminals:

**Terminal 1 - Laravel Server:**

```powershell
php artisan serve
```

**Terminal 2 - Queue Listener:**

```powershell
php artisan queue:listen --tries=1 --timeout=0
```

**Terminal 3 - Application Logs:**

```powershell
php artisan pail
```

**Terminal 4 - Frontend Dev Server:**

```powershell
npm run dev
```

---

## Quick Start With SQLite

This is the fastest way to run the application locally because the current `.env` is already configured for SQLite.

### 1. Open terminal in the project

```powershell
cd /QuizPortal
```

### 2. Install PHP dependencies

```powershell
composer install
```

### 3. Install frontend dependencies

If normal `npm` works on your system:

```powershell
npm install
```

### 4. Create environment file

If `.env` already exists, you can skip this.

```powershell
Copy-Item .env.example .env
```

### 5. Generate application key

```powershell
php artisan key:generate
```

### 6. Create SQLite database file

If `database\database.sqlite` already exists, you can skip this.

```powershell
New-Item database\database.sqlite -ItemType File
```

### 7. Run migrations and seeders

```powershell
php artisan migrate:fresh --seed
```

### 8. Build frontend assets

```powershell
npm run build
```

### 9. Start the Laravel server

```powershell
php artisan serve
```

The app will be available at:

```text
http://127.0.0.1:8000
```

## Start Development Mode

If you want Laravel server, queue listener, logs, and Vite dev server together:

```powershell
composer run dev
```

If PowerShell blocks `npm.ps1`, you can also run services manually in separate terminals:

Terminal 1:

```powershell
php artisan serve
```

Terminal 2:

```powershell
php artisan queue:listen --tries=1 --timeout=0
```

Terminal 3:

```powershell
php artisan pail
```

Terminal 4:

```powershell
npm run dev
```

## MySQL Setup

Use this if you want to run the project exactly as documented with MySQL.

### 1. Create the database

Example SQL:

```sql
CREATE DATABASE quizportal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Update `.env`

Set the database section like this:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quizportal
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Clear old config cache

```powershell
php artisan config:clear
```

### 4. Run migrations and seeders

```powershell
php artisan migrate:fresh --seed
```

### 5. Start the application

```powershell
php artisan serve
```

## Default Login Accounts

These accounts are created by the seeders:

- Admin
    - Email: `admin@quizportal.com`
    - Password: `password`
- Teacher
    - Email: `teacher@quizportal.com`
    - Password: `password`
- Student
    - Email: `student@quizportal.com`
    - Password: `password`

## Important Commands

Run tests:

```powershell
php artisan test
```

Rebuild database and reseed:

```powershell
php artisan migrate:fresh --seed
```

Show all routes:

```powershell
php artisan route:list
```

Build production assets:

```powershell
npm run build
```

Cache Blade views:

```powershell
php artisan view:cache
```

Clear application caches:

```powershell
php artisan optimize:clear
```

## Application Flow

### Admin

- Manage users
- Manage categories
- View all quizzes
- View global reports

### Teacher

- Create quizzes
- Add questions and options
- Publish or unpublish quizzes
- Assign quizzes to students
- View quiz results

### Student

- View available quizzes
- Start assigned quizzes
- Take timed quizzes
- Submit and see results
- Review history
- View leaderboard

## Scheduled Command

QuizPortal includes a scheduled command that marks expired in-progress attempts as abandoned:

```powershell
php artisan attempts:abandon-expired
```

It is registered in:

```text
routes/console.php
```

To run Laravel scheduler locally:

```powershell
php artisan schedule:work
```

## Troubleshooting

### `npm` is blocked in PowerShell

Use `npm` instead of `npm`.

Example:

```powershell
npm install
npm run build
```

### Database connection error

Check:

- `.env` has correct DB values
- MySQL service is running if you use MySQL
- Required PHP extension is enabled
- Run `php artisan config:clear` after changing `.env`

### Roles or seed data missing

Run:

```powershell
php artisan migrate:fresh --seed
```

### Frontend changes not showing

Run:

```powershell
npm run build
```

For development hot reload:

```powershell
npm run dev
```

## Verified Commands

These were successfully run during setup in this project:

- `php artisan migrate:fresh --seed`
- `php artisan test`
- `php artisan route:list`
- `php artisan view:cache`
- `npm run build`

## Notes

- Current local runtime is ready with SQLite.
- `.env.example` is prepared for MySQL-style setup if you prefer the documented database target.
- If you switch database drivers, always run `php artisan config:clear` before migrating.
