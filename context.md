# QuizPortal Context

## 1. What This Repository Is

QuizPortal is a Laravel 12 monolith for role-based online quizzes. It has one web app, one relational database, server-rendered Blade views, and a light Alpine.js layer for small interactive UI behavior.

The product has three user roles:

- `admin`: manages users, categories, platform-wide quiz visibility, and reports
- `teacher`: creates quizzes, adds questions/options, publishes/unpublishes quizzes, assigns quizzes to students, and reads attempt results
- `student`: sees only available quizzes, starts attempts, submits answers, views results/history, and sees leaderboards

The app is not an API-first system. There are no custom JSON endpoints, no SPA router, and no custom frontend framework beyond Blade + Tailwind + Alpine.

## 2. Verified Snapshot Of The Current Local Copy

This file describes the repository as inspected on `2026-04-20`.

Verified local runtime:

- Laravel: `12.56.0`
- PHP: `8.2.12`
- Composer: `2.9.5`
- App name: `QuizPortal`
- App environment: `local`
- App timezone: `UTC`
- App locale: `en`
- Current `.env` database driver: `sqlite`
- Current `.env` session driver: `database`
- Current `.env` queue driver: `database`
- Current `.env` cache store: `database`
- Current `.env` mailer: `log`

Verified by running:

- `php artisan about --only=environment`
- `php artisan route:list`
- `php artisan test`
- `php artisan db:show --database=sqlite`

Current tests:

- `32` tests passing
- `83` assertions

Current SQLite content snapshot:

- users: `3`
- categories: `5`
- quizzes: `1`
- questions: `3`
- options: `9`
- attempts: `0`

## 3. Tech Stack And Runtime Model

Backend:

- Laravel 12
- PHP 8.2+
- Eloquent ORM
- Blade templating
- Laravel Breeze auth scaffolding
- Spatie Laravel Permission for roles/permissions

Frontend:

- Vite
- Tailwind CSS
- Alpine.js
- Axios bootstrapped globally

Persistence:

- SQLite in the current local setup
- MySQL is supported through `.env.example`
- Sessions, cache, and queue all use database-backed drivers by default

Background behavior:

- Laravel scheduler runs `attempts:abandon-expired` every 5 minutes

## 4. How The App Is Expected To Run

### Normal setup

1. `composer install`
2. `copy .env.example .env` if needed
3. `php artisan key:generate`
4. create database target
5. `php artisan migrate:fresh --seed`
6. `npm install`
7. `npm run build`
8. `php artisan serve`

### Current local mode

The checked-in local environment is using SQLite, not MySQL:

- `DB_CONNECTION=sqlite`
- database file: `database/database.sqlite`

### Development convenience script

`composer run dev` starts:

- `php artisan serve`
- `php artisan queue:listen --tries=1 --timeout=0`
- `php artisan pail --timeout=0`
- `npm run dev`

Important nuance:

- custom application code does not currently dispatch any jobs
- the queue listener exists because the default Laravel stack and chosen drivers support it

## 5. Source Of Truth Vs Generated Files

Source-of-truth files:

- `app/**`
- `bootstrap/app.php`
- `config/**`
- `database/migrations/**`
- `database/seeders/**`
- `database/factories/**`
- `resources/**`
- `routes/**`
- `tests/**`
- root package/config files

Generated or third-party content that should not be treated as authored product logic:

- `vendor/**`
- `node_modules/**`
- `public/build/**` generated Vite output
- `bootstrap/cache/**` generated framework cache
- `storage/**` runtime artifacts
- `.phpunit.result.cache`

## 6. Repository Map

### Root

- `artisan`: Laravel CLI entrypoint
- `composer.json`: PHP dependencies, scripts, autoloading
- `package.json`: frontend dependencies and Vite scripts
- `phpunit.xml`: test config
- `tailwind.config.js`: Tailwind scan paths and Figtree font config
- `vite.config.js`: Vite + Laravel plugin config
- `postcss.config.js`: Tailwind + Autoprefixer
- `README.md`: setup-oriented project readme
- `context.md`: this reconstruction-grade repository description

### `app/`

- `Console/Commands/AbandonExpiredAttempts.php`: scheduled command that marks expired in-progress attempts as `abandoned`
- `Http/Controllers/HomeController.php`: root page and role-based dashboard redirect
- `Http/Controllers/ProfileController.php`: Breeze profile edit/update/delete flow
- `Http/Controllers/Auth/*`: mostly stock Breeze auth controllers, with registration assigning the `student` role
- `Http/Controllers/Admin/*`: admin dashboard, user CRUD, category create/delete, quiz list/delete, reports
- `Http/Controllers/Teacher/*`: teacher dashboard, quiz CRUD, question CRUD (manual + CSV import), assignment, result viewing
- `Http/Controllers/Student/*`: student dashboard, quiz browsing, attempt lifecycle, history, leaderboard
- `Http/Requests/ProfileUpdateRequest.php`: profile validation
- `Http/Requests/Auth/LoginRequest.php`: login validation + rate limiting + inactive-account block
- `Http/Requests/StoreQuizRequest.php` and `UpdateQuizRequest.php`: quiz validation
- `Http/Requests/StoreQuestionRequest.php` and `UpdateQuestionRequest.php`: question and options validation, including "exactly one correct option"
- `Http/Requests/StoreUserRequest.php` and `UpdateUserRequest.php`: admin user management validation
- `Models/User.php`: auth model with Spatie roles and quiz/attempt relationships
- `Models/Category.php`: quiz category
- `Models/Quiz.php`: quiz aggregate root with scopes and availability checks
- `Models/Question.php`: per-quiz question
- `Models/Option.php`: MCQ option with correctness flag
- `Models/QuizAttempt.php`: attempt state and score record
- `Models/AttemptAnswer.php`: persisted answer chosen per question per attempt
- `Policies/QuizPolicy.php`: quiz ownership/admin access rules plus student assignment visibility
- `Policies/AttemptPolicy.php`: admin, student-owner, or quiz-owner access to attempts
- `Providers/AppServiceProvider.php`: registers quiz and attempt policies on the Gate
- `View/Components/AppLayout.php` and `GuestLayout.php`: Blade component wrappers for layouts

### `bootstrap/`

- `app.php`: Laravel app bootstrap; registers route files and aliases Spatie middleware (`role`, `permission`, `role_or_permission`)
- `providers.php`: provider loading list

### `config/`

- `app.php`: default app metadata; timezone remains `UTC`
- `auth.php`: standard session guard + password broker
- `database.php`: supports sqlite/mysql/mariadb/pgsql/sqlsrv, defaulting to `sqlite`
- `permission.php`: Spatie defaults; teams disabled
- `session.php`, `queue.php`, `mail.php`, `logging.php`, `filesystems.php`, `services.php`: mostly standard Laravel config

### `database/`

- `database.sqlite`: current local SQLite database
- `factories/UserFactory.php`: default test user factory, password `password`, active by default
- `migrations/*`: schema for users, sessions, cache, jobs, roles/permissions, quiz domain tables
- `seeders/RolePermissionSeeder.php`: creates roles and a permission catalog
- `seeders/UserSeeder.php`: seeds admin/teacher/student demo users
- `seeders/CategorySeeder.php`: seeds 5 categories
- `seeders/QuizSeeder.php`: seeds one science quiz with 3 questions and assigns it to the seeded student
- `seeders/DatabaseSeeder.php`: orchestrates all seeders

### `public/`

- `index.php`: front controller
- `favicon.ico`, `robots.txt`
- `build/manifest.json` and `build/assets/*`: compiled Vite assets

### `resources/css`

- `app.css`: only Tailwind layer directives; styling lives in Blade utility classes

### `resources/js`

- `bootstrap.js`: loads axios and default `X-Requested-With`
- `app.js`: starts Alpine

### `resources/views`

Layouts and shared pieces:

- `layouts/app.blade.php`: authenticated shell with nav + flash messages
- `layouts/guest.blade.php`: Breeze guest shell
- `layouts/navigation.blade.php`: role-aware nav bar and mobile menu
- `partials/flash.blade.php`: success/error session banners

Public:

- `welcome.blade.php`: custom marketing-style landing page

Admin screens:

- `admin/dashboard.blade.php`
- `admin/users/index.blade.php`
- `admin/users/form.blade.php`
- `admin/users/create.blade.php`
- `admin/users/edit.blade.php`
- `admin/categories/index.blade.php`
- `admin/quizzes/index.blade.php`
- `admin/reports/index.blade.php`

Teacher screens:

- `teacher/dashboard.blade.php`
- `teacher/quizzes/index.blade.php`
- `teacher/quizzes/form.blade.php`
- `teacher/quizzes/create.blade.php`
- `teacher/quizzes/edit.blade.php`
- `teacher/quizzes/show.blade.php`: includes question management and CSV import panel
- `teacher/assign/show.blade.php`
- `teacher/results/index.blade.php`

Student screens:

- `student/dashboard.blade.php`
- `student/quizzes/index.blade.php`
- `student/quizzes/show.blade.php`
- `student/attempts/show.blade.php`
- `student/attempts/result.blade.php`
- `student/history/index.blade.php`
- `student/leaderboard/show.blade.php`

Auth/profile:

- `auth/*`: premium restyled pages matching site design (previously plain Breeze)
- `profile/*`: mostly stock Breeze profile pages
- `components/*`: stock Breeze Blade UI components

Leftover scaffold view:

- `dashboard.blade.php`: the default Breeze dashboard exists but is not used by the actual routing flow, because `/dashboard` redirects by role via `HomeController`

### `routes/`

- `web.php`: all application web routes
- `auth.php`: Breeze auth routes
- `console.php`: scheduler registration for attempt expiration handling

### `tests/`

- `Feature/RoleAccessTest.php`: route and ownership protection
- `Feature/QuizFlowTest.php`: assigned quiz visibility, start/submit flow, grading, max attempts
- `Feature/ProfileTest.php`: profile edit/delete
- `Feature/Auth/*`: Breeze auth flows plus inactive login block
- `Unit/ExampleTest.php` and `Feature/ExampleTest.php`: scaffold example tests

## 7. Domain Model

The core domain entities are:

- `User`
- `Role` and `Permission` from Spatie
- `Category`
- `Quiz`
- `Question`
- `Option`
- `QuizAttempt`
- `AttemptAnswer`
- `quiz_user` pivot for assignment

High-level relationships:

- one teacher/admin user can create many quizzes
- one category can contain many quizzes
- one quiz contains many questions
- one question contains many options
- one quiz has many attempts
- one student has many attempts
- one attempt stores one answer row per question
- one quiz can be assigned to many students through `quiz_user`

## 8. Exact Database Schema

### `users`

Columns:

- `id`
- `name`
- `email` unique
- `email_verified_at` nullable
- `avatar` nullable
- `is_active` boolean default true
- `password`
- `remember_token`
- timestamps

Notes:

- `avatar` exists in schema/model but is not used in current UI flows
- login blocks inactive users

### `password_reset_tokens`

- standard Laravel password reset table

### `sessions`

- database session storage because `SESSION_DRIVER=database`

### `cache`

- database cache store because `CACHE_STORE=database`

### `cache_locks`

- database cache lock storage

### `jobs`

- database queue jobs table

### `job_batches`

- standard Laravel batch jobs support

### `failed_jobs`

- failed queue jobs table

### Spatie permission tables

- `roles`
- `permissions`
- `model_has_roles`
- `model_has_permissions`
- `role_has_permissions`

Current app roles:

- `admin`
- `teacher`
- `student`

### `categories`

Columns:

- `id`
- `name`
- `slug` unique
- `description` nullable
- timestamps

### `quizzes`

Columns:

- `id`
- `user_id` -> `users.id` cascade delete
- `category_id` -> `categories.id` nullable, set null on delete
- `title`
- `slug` unique
- `description` nullable
- `time_limit` nullable integer minutes
- `total_marks` integer default 0
- `pass_marks` integer default 0
- `max_attempts` integer default 1
- `is_published` boolean default false
- `starts_at` nullable timestamp
- `ends_at` nullable timestamp
- timestamps

Important behavior:

- `total_marks` is denormalized and recalculated from questions by `Teacher\QuestionController`
- availability requires publication + time-window match

### `questions`

Columns:

- `id`
- `quiz_id` -> `quizzes.id` cascade delete
- `question_text`
- `marks` integer default 1
- `order` integer default 0
- timestamps

### `options`

Columns:

- `id`
- `question_id` -> `questions.id` cascade delete
- `option_text`
- `is_correct` boolean default false
- timestamps

Invariant enforced at request-validation level:

- every question must submit 2 to 6 options
- exactly one option must be marked correct

### `quiz_attempts`

Columns:

- `id`
- `quiz_id` -> `quizzes.id` cascade delete
- `user_id` -> `users.id` cascade delete
- `score` nullable integer
- `total_marks` integer default 0
- `status` enum-like string with allowed values:
  - `in_progress`
  - `completed`
  - `abandoned`
- `started_at`
- `submitted_at` nullable
- timestamps

Important behavior:

- one student can have multiple attempts up to `quiz.max_attempts`
- score is set only when an attempt is finalized as `completed`
- the scheduled command may mark overdue attempts `abandoned` without scoring them

### `attempt_answers`

Columns:

- `id`
- `quiz_attempt_id` -> `quiz_attempts.id` cascade delete
- `question_id` -> `questions.id` cascade delete
- `option_id` -> `options.id` nullable, set null on delete
- `is_correct` boolean default false
- timestamps

Constraint:

- unique composite key on `quiz_attempt_id` + `question_id`

### `quiz_user`

Columns:

- `id`
- `quiz_id` -> `quizzes.id` cascade delete
- `user_id` -> `users.id` cascade delete
- timestamps

Constraint:

- unique composite key on `quiz_id` + `user_id`

Semantics:

- empty assignment set means the quiz is open to all eligible students
- non-empty assignment set means only listed students may access it

## 9. Seed Data And Current Sample Content

### Seeded roles and permissions

Defined in `database/seeders/RolePermissionSeeder.php`.

Permissions created:

- `manage users`
- `manage categories`
- `view reports`
- `manage all quizzes`
- `create quizzes`
- `update own quizzes`
- `delete own quizzes`
- `publish own quizzes`
- `manage questions`
- `assign quizzes`
- `view quiz results`
- `take quizzes`
- `view own attempts`
- `view leaderboard`

Role permission bundles:

- `admin`: all listed permissions
- `teacher`: create/update/delete/publish own quizzes, manage questions, assign quizzes, view quiz results
- `student`: take quizzes, view own attempts, view leaderboard

Important note:

- route protection is primarily role-based middleware and policies
- these permission names exist and are assigned, but custom controller code does not directly check named permissions

### Seeded users

Defined in `database/seeders/UserSeeder.php`.

- Admin user
  - name: `Admin User`
  - email: `admin@quizportal.com`
  - password: `password`
  - role: `admin`
- Teacher user
  - name: `Test Teacher`
  - email: `teacher@quizportal.com`
  - password: `password`
  - role: `teacher`
- Student user
  - name: `Test Student`
  - email: `student@quizportal.com`
  - password: `password`
  - role: `student`

All three are:

- active
- email-verified at seed time

### Seeded categories

Defined in `database/seeders/CategorySeeder.php`.

- `Mathematics`
- `Science`
- `History`
- `English`
- `General Knowledge`

Each gets description:

- `"<Category Name> quizzes and exams."`

### Seeded quiz

Defined in `database/seeders/QuizSeeder.php`.

Code-level seeded quiz template:

- slug: `science-basics`
- title: `Science Basics`
- creator: `teacher@quizportal.com`
- category: `Science`
- description: `A short starter quiz covering fundamental science concepts.`
- time limit: `15` minutes
- total marks: `3`
- pass marks: `2`
- max attempts: `1`
- published: `true`
- starts at: `now()->subDay()`
- ends at: `now()->addMonth()`
- assigned to: `student@quizportal.com`

Current observed SQLite values in this repository:

- starts at: `2026-04-12 08:04:30`
- ends at: `2026-05-13 08:04:30`

Current seeded questions:

1. `Which planet is known as the Red Planet?`
   - `Earth`
   - `Mars` correct
   - `Venus`
2. `Water boils at what temperature at sea level?`
   - `80°C`
   - `100°C` correct
   - `120°C`
3. `What gas do plants absorb from the atmosphere?`
   - `Oxygen`
   - `Nitrogen`
   - `Carbon Dioxide` correct

## 10. Route Catalog

There are `60` routes in total, including framework/storage/health routes.

### Public and auth entry routes

- `GET /` -> `home`
- `GET /dashboard` -> role-based redirect after login
- profile:
  - `GET /profile`
  - `PATCH /profile`
  - `DELETE /profile`
- auth:
  - register
  - login
  - logout
  - forgot password
  - password reset
  - email verification
  - confirm password
  - password update

### Admin routes (`auth` + `role:admin`)

- `GET /admin/dashboard`
- `GET /admin/users`
- `GET /admin/users/create`
- `POST /admin/users`
- `GET /admin/users/{user}/edit`
- `PATCH /admin/users/{user}`
- `DELETE /admin/users/{user}`
- `GET /admin/quizzes`
- `DELETE /admin/quizzes/{quiz}`
- `GET /admin/categories`
- `POST /admin/categories`
- `DELETE /admin/categories/{category}`
- `GET /admin/reports`

### Teacher routes (`auth` + `role:teacher|admin`)

- `GET /teacher/dashboard`
- full resource routes for `/teacher/quizzes`
- `PATCH /teacher/quizzes/{quiz}/publish`
- `POST /teacher/quizzes/{quiz}/questions`
- `PATCH /teacher/questions/{question}`
- `DELETE /teacher/questions/{question}`
- `GET /teacher/quizzes/{quiz}/results`
- `GET /teacher/quizzes/{quiz}/assign`
- `POST /teacher/quizzes/{quiz}/assign`
- `POST /teacher/quizzes/{quiz}/questions/import`

Important nuance:

- admins are allowed into the teacher route group by middleware
- the main navigation does not surface teacher links for admins
- `Teacher\QuizController@index` only shows quizzes owned by the authenticated user, so an admin visiting teacher routes sees only quizzes they created themselves

### Student routes (`auth` + `role:student`)

- `GET /student/dashboard`
- `GET /student/quizzes`
- `GET /student/quizzes/{quiz}`
- `POST /student/quizzes/{quiz}/start`
- `GET /student/attempts/{attempt}`
- `POST /student/attempts/{attempt}/submit`
- `GET /student/attempts/{attempt}/result`
- `GET /student/history`
- `GET /student/leaderboard/{quiz}`

## 11. Authorization Rules

### Middleware-level access

- admin area: only `admin`
- teacher area: `teacher` or `admin`
- student area: only `student`
- profile pages: any authenticated user

### `QuizPolicy`

- `viewAny`: admin or teacher
- `view`:
  - admin can view any quiz
  - owner teacher can view own quiz
  - student can view if quiz has no assignments or the student is assigned
- `create`: admin or teacher
- `update`, `delete`, `publish`: admin or owner teacher

### `AttemptPolicy`

Attempt can be viewed by:

- admin
- student who owns the attempt
- quiz owner teacher

### Model-level availability rule

`Quiz::isAvailableFor(User $user)` returns true only when:

- `is_published` is true
- current time is inside schedule window
- and either:
  - no assigned users exist
  - or the given user is in the assignment list

## 12. Validation Rules

### Quiz create/update

- `title`: required, string, max 255
- `description`: nullable string
- `category_id`: nullable, must exist in categories
- `time_limit`: nullable integer, 1..300
- `pass_marks`: required integer, min 0
- `max_attempts`: required integer, 1..10
- `is_published`: nullable boolean
- `starts_at`: nullable date
- `ends_at`: nullable date, must be after `starts_at`

### Question create/update

- `question_text`: required string
- `marks`: required integer, min 1
- `order`: nullable integer, min 1
- `options`: required array, 2..6 entries
- each option text: required string, max 255
- each option correctness flag: required boolean
- post-validation rule: exactly one correct option must exist

### Admin user create

- `name`: required
- `email`: required unique email
- `password`: required, confirmed, Laravel default password rules
- `role`: one of `admin`, `teacher`, `student`
- `is_active`: nullable boolean

### Question CSV Import

- `csv_file`: required, file, mimes:csv,txt, max 2MB
- Row validation:
  - `question_text`: required, non-empty
  - `marks`: required integer ≥ 1
  - `options`: 2-6 pipe-separated values
  - `correct_index`: 1-based index within the options range

### Admin user update

- same as create, except password nullable and email uniqueness ignores current user

### Profile update

- only name and email are editable through the profile screen

## 13. Request And Data Flow By Feature

### Landing and dashboard redirect

1. guest hits `/`
2. if unauthenticated, `welcome.blade.php` renders
3. if authenticated, `HomeController@index()` delegates to `dashboard()`
4. `dashboard()` redirects by first matching role:
   - admin -> `admin.dashboard`
   - teacher -> `teacher.dashboard`
   - otherwise -> `student.dashboard`

### Registration flow

1. guest opens `/register`
2. `RegisteredUserController@store` validates name/email/password
3. user is created with:
   - hashed password
   - `is_active = true`
4. role `student` is created if missing and assigned to the new user
5. `Registered` event is fired
6. user is logged in immediately
7. redirect goes to `/dashboard`

Important nuance:

- email verification exists, but app routes do not require `verified` middleware

### Login flow

1. guest posts email/password to `/login`
2. `LoginRequest@authenticate()` enforces rate limit
3. if matching user exists, password is correct, and `is_active` is false:
   - authentication is blocked
   - error shown: `Your account has been deactivated. Please contact the administrator.`
4. otherwise normal Laravel session login occurs

### Admin user management flow

1. admin lists users with optional name/email search
2. admin can create any role
3. admin can toggle `is_active`
4. admin can change role by `syncRoles`
5. admin cannot delete their own account from admin panel

### Teacher quiz creation flow

1. teacher opens create form
2. submits quiz metadata
3. controller stores quiz with:
   - owner as authenticated user
   - unique slug generated from title
   - `is_published` forced to false unless explicitly set on create
   - `total_marks = 0`
4. teacher is redirected to quiz detail page to add questions

### Teacher question creation/update flow

1. teacher submits question text, marks, order, and options
2. controller wraps the write in a DB transaction
3. question row is created or updated
4. existing options are replaced on update
5. `syncTotalMarks()` recalculates quiz total marks as the sum of question marks

### Teacher question CSV import flow

1. teacher uploads CSV file with `question_text`, `marks`, `options`, `correct_index`
2. controller validates file and then each row sequentially
3. valid rows are processed; invalid rows collect errors
4. all valid rows are created inside a single DB transaction
5. redirect back with success count and row-level error list if applicable

### Teacher publish flow

- `PATCH /teacher/quizzes/{quiz}/publish` simply flips the boolean
- no guard exists requiring at least one question before publishing

### Teacher assignment flow

1. teacher opens assignment page
2. page lists active student users only
3. teacher selects zero or more students
4. controller syncs the pivot table

Interpretation:

- zero selected students means the quiz is open to all students once published and in window
- one or more selected students means access is restricted to those students

### Student quiz discovery flow

Quiz listings for students always filter by:

- `published()`
- `withinSchedule()`
- assigned to current student or no assignments at all

This rule appears in:

- student dashboard
- student quiz index

### Student attempt start flow

1. student opens quiz detail page
2. posts to `/student/quizzes/{quiz}/start`
3. controller checks:
   - quiz available for student
   - attempt count for that student is below `max_attempts`
4. if allowed, a `quiz_attempts` row is created with:
   - status `in_progress`
   - `total_marks` copied from quiz at start time
   - `started_at = now()`
5. redirect to attempt page

### Student attempt page flow

1. attempt page loads quiz with questions and options
2. if attempt is no longer `in_progress`, redirect to result page
3. if `quiz.time_limit` is set:
   - elapsed seconds since `started_at` are computed
   - if expired already, server finalizes immediately with empty answers
   - otherwise remaining seconds are sent to Blade
4. Blade/Alpine countdown ticks once per second
5. when countdown reaches zero, the form auto-submits in the browser

### Student submit and grading flow

1. student posts selected option IDs keyed by question ID
2. `finalizeAttempt()` loads quiz/questions/options
3. inside a DB transaction:
   - old attempt answers are deleted
   - score starts at zero
   - each quiz question is processed
   - chosen option is looked up from that question's options only
   - if chosen option is correct, question marks are added to score
   - an `attempt_answers` row is created for every question, even unanswered ones
   - attempt is updated to:
     - `score`
     - `status = completed`
     - `submitted_at = now()`

Scoring behavior:

- unanswered question -> stored with `option_id = null`, `is_correct = false`
- no negative marking
- score is sum of marks for correct answers only

### Student result flow

The result page:

- computes pass/fail by `score >= pass_marks`
- shows final score box
- shows submission time
- shows each question with:
  - user answer
  - correct answer
  - correctness badge

### Student leaderboard flow

Eligibility to open leaderboard:

- current student can still access if quiz is available now
- or if that student has at least one attempt for the quiz already

Ranking query:

- groups attempts by `user_id`
- uses `MAX(score)` as `best_score`
- uses `MIN(submitted_at)` as `first_submission`
- orders by:
  1. higher best score first
  2. earlier first submission first

This means:

- leaderboard is based on best score, not latest score
- tie-breaker favors the student who reached that completion earlier

## 14. Scheduled And Time-Based Behavior

### `attempts:abandon-expired`

Registered in `routes/console.php` to run every five minutes.

Behavior:

1. fetch all `quiz_attempts` with `status = in_progress`
2. eager-load related quiz
3. skip attempts for quizzes without a time limit
4. compute deadline = `started_at + time_limit minutes`
5. if now is past deadline, update status to `abandoned`

Important difference between timeout paths:

- if the student re-enters an expired attempt page, `Student\AttemptController@show` auto-finalizes it as `completed` with empty answers
- if the scheduler reaches the overdue attempt first, the status becomes `abandoned`

So the same overdue attempt can end in one of two states depending on which path executes first.

## 15. Screen-By-Screen UI Summary

### Public landing page

Visual style:

- dark slate background
- radial gradient effects
- sky-blue accent color
- "QP" square badge logo
- login/register top-right CTA buttons
- hero copy explaining all 3 roles
- side card listing included features

### Authenticated layout

Common behavior:

- top nav built from role
- brand area shows `QuizPortal` plus current role label
- flash messages render above page content
- desktop and mobile nav variants both exist

Nav links by role:

- admin: Dashboard, Users, Quizzes, Categories, Reports, Profile, Log Out
- teacher: Dashboard, My Quizzes, Profile, Log Out
- student: Dashboard, Available Quizzes, History, Profile, Log Out

### Admin dashboard

Cards:

- total users
- total quizzes
- attempts today
- pass rate

Lists:

- latest users
- recent attempts

### Admin users

- searchable table
- role badge
- active/inactive badge
- edit and delete actions
- create/edit pages share one form partial

### Admin categories

- left: create category form
- right: existing category cards with quiz counts and delete button

### Admin quizzes

- paginated table of all quizzes
- admin can delete quiz but not edit it from the admin area

### Admin reports

- student count
- teacher count
- completed attempts
- average score
- recent 7-day attempt trend list
- top quizzes by attempt count

### Teacher dashboard

- my quiz count
- total attempts across owned quizzes
- pass rate across completed attempts on owned quizzes
- recent quiz cards

### Teacher quiz index

- paginated list of owned quizzes
- per-quiz actions:
  - open
  - edit
  - publish/unpublish
  - delete

### Teacher quiz create/edit

Fields:

- title
- description
- category
- time limit
- pass marks
- max attempts
- starts at
- ends at

Notably missing from form:

- no direct input for `total_marks`
- no direct input for `slug`
- no direct input for assignments

### Teacher quiz detail page

Left column:

- quiz summary cards
- add-question form with Alpine-managed dynamic options list
- CSV import panel with drag-and-drop support and format guide

Right column:

- question cards
- options rendered with correct option highlighted
- inline edit form inside `<details>`
- delete question action

### Teacher assignment page

- grid of active student cards with checkboxes
- explanatory note that no selections means open to all students

### Teacher results page

- paginated table of attempts
- columns: student, email, score, status, submitted

### Student dashboard

Left:

- up to 5 available quizzes

Right:

- attempt count card
- most recent attempt summary

### Student quiz index

- card grid
- category badge
- question count
- teacher name
- time limit
- max attempts

### Student quiz detail

- description and summary cards
- attempt usage
- availability window
- start quiz button
- leaderboard button

### Student attempt page

- one question card per question
- radio buttons for option selection
- submit button
- countdown timer badge if timed quiz

### Student result page

- final score hero card
- pass/fail status
- pass marks and submitted-at cards
- per-question correctness breakdown

### Student history page

- paginated table of past attempts
- "View" action links to result page

### Student leaderboard page

- simple ranked list
- ordinal number box
- name
- first qualifying submission time
- best score

### Auth/profile pages

- premium styled matching the site design (gradient panels, custom components)
- `profile/*` pages still retain stock Breeze styling

## 16. Tests And What They Prove

### `RoleAccessTest`

Proves:

- teacher cannot access admin dashboard
- student cannot access teacher dashboard
- teacher cannot update another teacher's quiz

### `QuizFlowTest`

Proves:

- assigned student can view assigned quiz
- unrelated student is forbidden
- student can start and submit a quiz
- grading reaches full score when all correct answers are chosen
- answer rows are created per question
- max attempt cap is enforced

### Auth tests

Prove:

- login/logout work
- registration works and assigns `student` role
- inactive user cannot log in
- password reset works
- password confirmation/update work
- email verification flow works

### `ProfileTest`

Proves:

- profile page loads
- profile info update works
- email change clears verification timestamp
- delete account flow works

## 17. Important Implementation Details And Quirks

1. README says "question bank", but the actual code stores questions only inside quizzes. There is no reusable global question-bank module.
2. email verification exists but is not required anywhere by middleware.
3. admins can technically enter teacher routes because of `role:teacher|admin`, but teacher index is still ownership-scoped.
4. quiz publication does not require any minimum number of questions.
5. time-expired attempts can become either `completed` or `abandoned` depending on whether the request path or scheduler handles them first.
6. `avatar` is stored on the user model but unused in current UI and controllers.
7. the default Breeze `resources/views/dashboard.blade.php` still exists but is not part of the active product flow.
8. sessions, cache, and queue use database storage, so those tables are part of the real operational footprint.
9. `public/build/assets/*` exists and is already compiled, but the real editable source is under `resources/`.
10. the seeded quiz schedule is dynamic in code (`now()->subDay()` and `now()->addMonth()`), so absolute dates change after reseeding even though the current checked-in SQLite snapshot has concrete timestamps.

## 18. Exact Rebuild Checklist

If someone wants to recreate a functionally equivalent copy of this project, they need to preserve all of the following:

- Laravel 12 app structure
- session-auth web app, not token auth
- Breeze auth scaffolding
- Spatie role middleware and `HasRoles` on `User`
- three roles: `admin`, `teacher`, `student`
- role-based route groups exactly as described
- the `Quiz`, `Question`, `Option`, `QuizAttempt`, `AttemptAnswer`, `Category`, and `quiz_user` schema
- teacher-owned quiz model with slug generation
- quiz availability based on publication + schedule + assignment
- per-quiz question editing with 2..6 options and exactly one correct answer
- denormalized `total_marks` synced from question marks
- student attempt lifecycle and server-side grading
- leaderboard based on best score then earliest submission
- inactive-account login block
- scheduled expiration command
- Tailwind-styled Blade UI with separate admin/teacher/student dashboards
- premium restyled auth pages (forgot/reset password)
- CSV question import with per-row validation and drag-and-drop panel
- seeded demo accounts, categories, and the sample science quiz

If someone wants to recreate the current repository state exactly, not just the behavior, they also need to preserve:

- current route names
- current view structure and Blade partial layout
- current nav wording
- current seeded SQLite database file contents
- current compiled Vite assets in `public/build`
- current test suite and passing status
