# Task Manager Application

A Laravel-based task management application with category organization and completion tracking.

## Setup Instructions

### Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js and npm
- SQLite or MySQL database

### Installation Steps

1. **Install PHP Dependencies**
   ```bash
   composer install
   ```

2. **Install JavaScript Dependencies**
   ```bash
   npm install
   ```

3. **Configure Environment**
   - Copy the example environment file:
     ```bash
     cp .env.example .env
     ```
   - Generate application key:
     ```bash
     php artisan key:generate
     ```
   - Update database credentials in `.env` if using MySQL

4. **Run Database Migrations**
   ```bash
   php artisan migrate
   ```

5. **Seed the Database (Optional)**
   - Populate initial categories:
     ```bash
     php artisan db:seed
     ```
   - This will create sample categories: Work, Personal, and Study

6. **Build Frontend Assets**
   ```bash
   npm run build
   ```

7. **Start the Development Server**
   ```bash
   php artisan serve
   ```
   - The application will be available at `http://localhost:8000`

## Database Summary

### Tables Overview

#### Categories Table
- Stores task categories for organization
- Fields: `id`, `name`, `created_at`, `updated_at`

#### Tasks Table
- Stores individual tasks with their details
- Fields: 
  - `id` - Primary key
  - `title` - Task title (required)
  - `description` - Detailed task description (optional)
  - `category_id` - Foreign key linking to categories table (required)
  - `due_date` - Task deadline (required)
  - `is_completed` - Boolean flag for completion status (default: false)
  - `created_at` - Timestamp of creation
  - `updated_at` - Timestamp of last update

### Relationship
The **Tasks** table connects to the **Categories** table through the `category_id` foreign key with:
- **ON DELETE CASCADE**: When a category is deleted, all its associated tasks are automatically deleted
- **One-to-Many**: One category can have multiple tasks, but each task belongs to exactly one category

## Features

- ✅ Create, read, update, and delete tasks
- ✅ Organize tasks by categories
- ✅ Mark tasks as completed or pending
- ✅ Filter tasks by completion status
- ✅ Sort tasks by due date
- ✅ Form validation for all inputs

## Application Routes

| Method | Route | Controller Method | Purpose |
|--------|-------|-------------------|---------|
| GET | `/` | TaskController@index | Display all tasks |
| GET | `/tasks/create` | TaskController@create | Show create task form |
| POST | `/tasks` | TaskController@store | Store new task |
| GET | `/tasks/{task}/edit` | TaskController@edit | Show edit task form |
| PUT | `/tasks/{task}` | TaskController@update | Update task |
| DELETE | `/tasks/{task}` | TaskController@destroy | Delete task |
| PATCH | `/tasks/{task}/toggle` | TaskController@toggle | Toggle completion status |

## Project Structure

```
task-manager/
├── app/
│   ├── Http/Controllers/TaskController.php    # Main task controller
│   └── Models/
│       ├── Task.php                           # Task model with relationships
│       ├── Category.php                       # Category model
│       └── User.php                           # User model
├── database/
│   ├── migrations/
│   │   ├── create_categories_table.php        # Categories table schema
│   │   └── create_tasks_table.php             # Tasks table schema
│   └── seeders/
│       ├── DatabaseSeeder.php                 # Main seeder
│       └── CategorySeeder.php                 # Category seeder
├── routes/web.php                            # Web routes
└── resources/
    └── views/tasks/                          # Task views
```
