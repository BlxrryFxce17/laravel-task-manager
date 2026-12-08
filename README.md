<div align="center">
  <h1>Laravel Task Manager</h1>
  <p>A single-user task manager for creating, prioritizing, filtering, and completing tasks. Built for the Techpath intern assessment.</p>
  <p>
    <a href="#getting-started"><img src="https://img.shields.io/badge/Getting_Started-D14732?style=for-the-badge" alt="Getting Started"></a>
    <a href="app/Http/Controllers/TaskController.php"><img src="https://img.shields.io/badge/Task_Controller-181717?style=for-the-badge&amp;logo=github&amp;logoColor=white" alt="Task Controller"></a>
    <a href="#database-design"><img src="https://img.shields.io/badge/Database_Design-334155?style=for-the-badge" alt="Database Design"></a>
  </p>
  <p>
    <img src="https://img.shields.io/badge/Laravel_12-D63C35?style=for-the-badge&amp;logo=laravel&amp;logoColor=white" alt="Laravel 12">
    <img src="https://img.shields.io/badge/PHP_8.2%2B-777BB4?style=for-the-badge&amp;logo=php&amp;logoColor=white" alt="PHP 8.2+">
    <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&amp;logo=mysql&amp;logoColor=white" alt="MySQL">
    <img src="https://img.shields.io/badge/Bootstrap_5-7952B3?style=for-the-badge&amp;logo=bootstrap&amp;logoColor=white" alt="Bootstrap 5">
  </p>
</div>

---

## Features

- Create, view, edit, and delete tasks.  
- Mark tasks as **completed** from the list view.  
- Task fields:
  - Title (required)  
  - Description (optional)  
  - Priority: `low`, `medium`, `high`  
  - Status: `pending`, `completed`  
- Task listing with:
  - Status filter (All / Pending / Completed)  
  - Priority and status badges  
  - Created date display  
  - Pagination for long lists  
- Clean MVC structure, resource routing, and Laravel form validation.

## Tech Stack

- PHP 8.2+ (CLI)  
- Laravel 12  
- MySQL (via XAMPP)  
- Blade templates + Bootstrap 5 for UI  
- Git/GitHub for version control and submission.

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

This design matches the assessment description for allowed priorities and statuses and keeps data consistent. 

## Getting Started

### Prerequisites

- PHP 8.2 or newer with the PDO MySQL extension  
- Composer  
- MySQL (e.g. XAMPP MySQL)  
- Git (for cloning). 

### 1. Clone the repository

```bash
git clone https://github.com/BlxrryFxce17/laravel-task-manager.git
cd laravel-task-manager
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Environment configuration

1. Copy the example env file:

```bash
cp .env.example .env
# PowerShell: Copy-Item .env.example .env
```

2. Generate application key:

```bash
php artisan key:generate
```

3. Create a MySQL database (for example using phpMyAdmin):

- Database name: `task_manager`. 

4. Update `.env` with your DB credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=your_local_mysql_user
DB_PASSWORD=your_local_mysql_password
```

Use your local database credentials. The example environment defaults to SQLite, so set `DB_CONNECTION=mysql` for this setup.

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

The root URL redirects to the task list. The task views load Bootstrap from a CDN, so you do not need to build frontend assets to use them.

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
  - `priority` and `status` are enums to strictly follow the allowed values from the assessment (low/medium/high and pending/completed). 

- **UX Enhancements (Bonus)**  
  - The list shows status and priority badges, puts pending tasks first, and paginates after eight rows.
