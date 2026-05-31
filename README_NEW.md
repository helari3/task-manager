# Task Manager Application

A fully functional Laravel task management dashboard application with real-time task management, categorization, and status tracking.

## Features

- **Dashboard View**: A modern, responsive dashboard displaying tasks split by their status (Pending vs. Completed)
- **Task Management**: Full CRUD operations for creating, reading, updating, and deleting tasks
- **Task Categorization**: Organize tasks into categories (Work, Personal, Study) via database relationships
- **Status Toggling**: Single-click toggle between Pending and Completed states
- **Due Date Tracking**: Visual indicators for overdue tasks
- **Input Validation**: Comprehensive validation ensuring data integrity
- **Responsive Design**: Modern, clean UI with Tailwind CSS styling

## Setup Instructions

### Prerequisites
- PHP 8.1+
- Composer
- Node.js 18+
- MySQL or SQLite
- Laravel 11+

### Step 1: Install PHP Dependencies
```bash
composer install
```

### Step 2: Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and configure your database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

### Step 3: Run Database Migrations
```bash
php artisan migrate
```

### Step 4: Seed Initial Categories
```bash
php artisan db:seed
```

This will populate the database with three default categories:
- Work
- Personal
- Study

### Step 5: Install Frontend Dependencies
```bash
npm install
```

### Step 6: Build Assets
```bash
npm run build
```

Or for development with hot reload:
```bash
npm run dev
```

### Step 7: Start the Development Server
```bash
php artisan serve
```

The application will be available at `http://127.0.0.1:8000`

## Database Summary

### Tables Structure

#### Categories Table
- `id`: Primary key
- `name`: Category name (Work, Personal, Study)
- `created_at`, `updated_at`: Timestamps

#### Tasks Table
- `id`: Primary key
- `title`: Task title (required)
- `description`: Task description (optional)
- `category_id`: Foreign key linking to categories table
- `due_date`: Task deadline (required, must be future date)
- `is_completed`: Boolean flag for task status (default: false)
- `created_at`, `updated_at`: Timestamps

### Relationship

The tasks table connects to the categories table through a **one-to-many relationship**:
- One category can have many tasks
- Each task belongs to exactly one category

This is defined in the models:
```php
// Task Model
public function category()
{
    return $this->belongsTo(Category::class);
}

// Category Model
public function tasks()
{
    return $this->hasMany(Task::class);
}
```

## Project Objectives

### Manage Data States
- Dynamically switch task status between "Pending" and "Completed"
- Visual indicators for task state changes

### Implement Database Relationships
- Tasks are linked to Categories using Eloquent relationships
- Foreign key constraints ensure data integrity

### Apply Conditional Blade Logic
- Dashboard displays tasks filtered by completion status
- Strikethrough text for completed tasks
- Highlight overdue tasks with visual indicators

### Utilize Request Queries
- Filter tasks by status (All, Pending, Completed)
- Sort tasks by due date
- Search and manage tasks efficiently

## File Structure

```
app/
├── Http/Controllers/TaskController.php
├── Models/
│   ├── Task.php
│   └── Category.php
└── Providers/AppServiceProvider.php

database/
├── migrations/
│   ├── create_categories_table.php
│   └── create_tasks_table.php
└── seeders/
    ├── CategorySeeder.php
    └── DatabaseSeeder.php

resources/
├── css/app.css
├── js/app.js
└── views/
    ├── layouts/dashboard.blade.php
    └── tasks/
        ├── index.blade.php
        ├── create.blade.php
        └── edit.blade.php

routes/
└── web.php
```

## Available Routes

- `GET /` - View all tasks (dashboard)
- `GET /tasks/create` - Show create task form
- `POST /tasks` - Store new task
- `GET /tasks/{task}/edit` - Show edit task form
- `PUT /tasks/{task}` - Update task
- `PATCH /tasks/{task}/toggle` - Toggle task status
- `DELETE /tasks/{task}` - Delete task

## Validation Rules

When creating or updating tasks:
- **Title**: Required, maximum 255 characters
- **Description**: Optional text
- **Category**: Required, must exist in categories table
- **Due Date**: Required, must be today or in the future

## License

This project is open-source software.
