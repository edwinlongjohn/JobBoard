# 💼 JobBoard

A full-stack job marketplace that connects job seekers with employers, featuring a robust admin panel for platform management.

---

## 🛠 Tech Stack

### Backend — Laravel 11
Laravel is a PHP framework that provides the full server-side foundation of this application including routing, database access, file handling, and authentication. It follows the MVC pattern, keeping business logic cleanly separated from the presentation layer.

- **Eloquent ORM** — Maps database tables to PHP models (`Job`, `User`, `Application`, `Category`), making database queries expressive and safe.
- **Artisan CLI** — Used for running migrations, generating boilerplate, and managing the environment.
- **MySQL** — Relational database storing all users, jobs, applications, categories, and content.

### Frontend — Vue 3 + Inertia.js
Rather than building a separate API, **Inertia.js** acts as the bridge between Laravel controllers and Vue components. The server returns page components with typed props instead of raw JSON, eliminating the need for a REST API layer while keeping a true SPA feel.

- **Vue 3 (Composition API)** — Reactive, component-based UI with `script setup` syntax.
- **`useForm`** — Inertia's form helper handles form state, submission, error binding, and loading spinners with minimal boilerplate.

### Styling — Bootstrap 5 + Bootstrap Icons
Bootstrap 5 provides the responsive grid, utility classes, and pre-built components (cards, modals, tables, badges). Bootstrap Icons supplies the icon set used throughout the UI.

### Auth — Laravel Breeze
Breeze scaffolds the complete authentication system — login, registration, password reset, and email verification — integrated with Inertia and Vue out of the box.

### File Storage — Laravel Storage (Public Disk)
Uploaded resumes are stored on the **public disk** (`storage/app/public/resumes`) and served via a symlink at `public/storage`. This keeps uploaded files accessible via browser URL while keeping them outside the web root by default.

---

## 🔐 Security

### Authentication
All protected routes sit behind Laravel's `auth` middleware. Unauthenticated users are redirected to the login page. Sessions are managed server-side using Laravel's encrypted, signed session cookies.

### Authorization — Role-Based Access Control (RBAC)
Three roles (`seeker`, `employer`, `admin`) are stored on the `users` table. Each controller method checks the role explicitly before performing any action:

```php
// Example — abort if not admin
if (auth()->user()->role !== 'admin') abort(403);

// Example — abort if not the owner (or admin)
if ($job->employer_id !== auth()->id() && auth()->user()->role !== 'admin') abort(403);
```

This means even if a URL is guessed, unauthorized access returns a `403 Forbidden` rather than leaking data.

### Middleware Guards
- **`auth` + `verified`** — Wraps all logged-in routes; requires email verification.
- **`ApprovedEmployer`** — Blocks unapproved employer accounts from accessing job management routes. Admins bypass this check entirely.

### CSRF Protection
Laravel automatically generates and validates a **CSRF token** on every state-changing request (POST, PATCH, DELETE). Inertia.js automatically attaches the token to all its requests via the `X-XSRF-TOKEN` header, so no manual handling is needed.

### XSS Protection
- **Blade templates** escape all output by default with `{{ }}`.
- **Vue** also escapes interpolated values (`{{ }}`) by default, preventing injected scripts from executing.
- Inertia page props are JSON-serialized server-side — they are never written raw into the HTML.

### SQL Injection Prevention
All database queries use **Eloquent** or the **Query Builder** with parameterized bindings. Raw user input is never interpolated directly into SQL strings.

### File Upload Validation
Resume uploads are validated before being stored:

```php
'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048'
```

- Only `pdf`, `doc`, and `docx` MIME types are accepted.
- Files are capped at **2 MB**.
- Laravel auto-generates a random filename, preventing path traversal or filename-based attacks.

### Ownership Checks on Sensitive Operations
Every action that modifies data (edit job, update application status, delete job) verifies that the authenticated user owns the resource — not just that they are logged in:

```php
// Seeker can only edit their own application
if ($application->user_id !== auth()->id()) abort(403);

// Application can only be edited while still pending
if ($application->status !== 'pending') abort(403);
```

---

## 👥 User Roles

| Role | Capabilities |
|---|---|
| **Seeker** | Browse & search jobs, apply with cover letter & resume, track application status, edit pending applications |
| **Employer** | Post & manage job listings, review applicants, update status, send feedback |
| **Admin** | Full platform control — post jobs, manage users, moderate all applications, categories, FAQs, reviews & messages |

> Employer accounts require admin approval before they can post jobs.  
> Admin-posted jobs are published immediately.

---

## ✨ Features

- **Job Listings** — filter by location, type, category, keyword
- **Application System** — cover letter + resume upload, status tracking (Pending → Reviewed → Accepted / Rejected)
- **Employer Dashboard** — CRUD for jobs, applicant review, feedback messaging
- **Admin Panel** — user role management, employer approval, job moderation, full application oversight
- **Role-aware UI** — navigation and views adapt automatically per user role

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL

### Installation

```bash
# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Copy environment file and configure your DB credentials
cp .env.example .env

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Create the storage symlink (for resume file access)
php artisan storage:link
```

### Running Locally

```bash
# Start the Laravel dev server
php artisan serve

# Start the Vite dev server (in a separate terminal)
npm run dev
```

The app will be available at `http://localhost:8000`.

---

## 📁 Project Structure

```
app/
  Http/
    Controllers/
      AuthJobController.php     # Employer & Admin job CRUD
      ApplicationController.php # Application store, edit, status
      AdminController.php       # Admin panel logic
      JobController.php         # Public job browsing
  Models/
    Job.php, Application.php, User.php, Category.php

resources/js/
  Pages/
    Jobs/          # Public job listing & detail
    Employer/      # Employer job & application management
    Seeker/        # Seeker application tracking
    Admin/         # Admin panel pages
  Layouts/
    AuthenticatedLayout.vue
    GuestLayout.vue
```

---

## 🔐 Default Roles

Assign roles via the `role` column on the `users` table:

| Value | Role |
|---|---|
| `seeker` | Job Seeker (default) |
| `employer` | Employer (requires `is_approved = true`) |
| `admin` | Administrator |
