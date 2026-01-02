# Simple Task Management System

A **single‑user** task management web application built with Laravel 11 and MySQL. It allows creating, viewing, updating, completing, and deleting tasks with priorities and statuses as specified in the Techpath intern assessment. [file:1]

## Features

- Create, view, edit, and delete tasks.  
- Mark tasks as **completed** from the list view.  
- Task fields:
  - Title (required)  
  - Description (optional)  
  - Priority: `low`, `medium`, `high`  
  - Status: `pending`, `completed` [file:1]  
- Task listing with:
  - Status filter (All / Pending / Completed)  
  - Priority and status badges  
  - Created date display  
  - Pagination for long lists  
- Clean MVC structure, resource routing, and Laravel form validation. [file:1]

## Tech Stack

- PHP 8.2 (CLI)  
- Laravel 11  
- MySQL (via XAMPP)  
- Blade templates + Bootstrap 5 for UI  
- Git/GitHub for version control and submission. [file:1]

## Project Structure (Key Parts)

- `app/Models/Task.php`  
  - Eloquent model for tasks with fillable fields: `title`, `description`, `priority`, `status`.  
- `app/Http/Controllers/TaskController.php`  
  - Resource controller handling all CRUD operations and “mark as completed”.  
- `database/migrations/*_create_tasks_table.php`  
  - Migration defining the `tasks` table with enums for `priority` and `status`.  
- `routes/web.php`  
  - Resource routes for `tasks` plus a custom `tasks.complete` route and `/` redirect to tasks index.  
- `resources/views/tasks/*.blade.php`  
  - Blade views for listing, creating, and editing tasks.  
- `resources/views/layouts/app.blade.php`  
  - Base layout with Bootstrap, navbar, flash messages, and centered content.

## Database Design

**Table: `tasks`**

- `id` – primary key  
- `title` – string, required  
- `description` – text, nullable  
- `priority` – enum: `low`, `medium`, `high` (default: `low`)  
- `status` – enum: `pending`, `completed` (default: `pending`)  
- `created_at`, `updated_at` – timestamps  

This design matches the assessment description for allowed priorities and statuses and keeps data consistent. [file:1]

## Setup Instructions

### Prerequisites

- PHP 8.1+ (PHP 8.2 recommended)  
- Composer  
- MySQL (e.g. XAMPP MySQL)  
- Git (for cloning). [file:1]

### 1. Clone the repository

```bash
git clone <your-repo-url>.git
cd task-manager
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Environment configuration

1. Copy the example env file:

```bash
cp .env.example .env
```

2. Generate application key:

```bash
php artisan key:generate
```

3. Create a MySQL database (for example using phpMyAdmin):

- Database name: `task_manager`. [file:1]

4. Update `.env` with your DB credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

(Adjust `DB_USERNAME` and `DB_PASSWORD` if your MySQL setup is different.)

### 4. Run migrations

```bash
php artisan migrate
```

This will create the default Laravel tables and the `tasks` table.

### 5. Run the development server

```bash
php artisan serve
```

Open the app in your browser:

- `http://127.0.0.1:8000`

The root URL redirects to the task list page.

## Usage

- **Create Task**  
  - Click “Add Task”, fill in title, optional description, and priority, then save.  

- **View Tasks**  
  - The main table shows title, priority, status, and created time.  

- **Filter Tasks**  
  - Use the status dropdown to view All, Pending, or Completed tasks.  

- **Edit Task**  
  - Click “Edit” to change title, description, priority, or status.  

- **Mark as Completed**  
  - Click “Mark Completed” to set status to `completed`.  

- **Delete Task**  
  - Click “Delete” and confirm to remove a task.

Form requests are validated server‑side, so required fields (like title) are enforced and invalid input shows clear error messages.

## Design & Implementation Notes

- **MVC & Resource Routing**  
  - Uses Laravel’s resource controller and `Route::resource('tasks', TaskController::class)` to keep routes RESTful and organized.  

- **Validation**  
  - All create and update actions validate title, priority, and status to prevent invalid combinations.  

- **Enums for Priority/Status**  
  - `priority` and `status` are enums to strictly follow the allowed values from the assessment (low/medium/high and pending/completed). [file:1]  

- **UX Enhancements (Bonus)**  
  - Status filter, colored badges, row highlighting, and pagination provide a better user experience than just a basic CRUD table, showing attention to detail beyond the minimum requirements. [file:1]

## License
