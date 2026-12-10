# TaskFlow - Personal To-Do List Manager

A beginner-friendly single-person PHP/MySQL project using HTML, CSS and JavaScript.

## Features
- User registration and login
- Password hashing and PHP sessions
- Create, read, update and delete tasks (CRUD)
- Mark tasks as pending/completed
- Filter tasks by status
- Optional due dates and descriptions
- Responsive dashboard and task counts
- Each user can only access their own tasks

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8+ recommended
- A modern web browser

## Installation (XAMPP)
1. Extract the `todo_list_manager` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database.sql` from this project, then click **Import** / **Go**.
5. If your MySQL username or password differs from XAMPP defaults, update `config.php`.
6. Open `http://localhost/todo_list_manager/` in your browser.
7. Choose **Create an account**, register, and start adding tasks.

## Project structure
- `index.php` - redirects to login/dashboard
- `register.php`, `login.php`, `logout.php` - authentication
- `dashboard.php` - task list and filters
- `task_form.php` - add/edit task form
- `toggle_task.php` - mark task complete/pending
- `delete_task.php` - delete task
- `config.php` - PDO database connection
- `auth.php` - login protection and HTML escaping helper
- `database.sql` - database and table creation
- `style.css` - responsive design
- `script.js` - client-side validation

## Suggested project explanation
**Objective:** Build a simple web application that helps an individual organize daily activities.

**CRUD operations:**
- Create: add a task
- Read: display tasks
- Update: edit task details or change its status
- Delete: remove a task

**Database tables:**
- `users`: stores account name, email and hashed password
- `tasks`: stores each task, its description, due date and status; linked to a user by `user_id`

## Notes
- The project uses prepared PDO statements and `password_hash()` / `password_verify()`.
- This is a learning project. Before public deployment, add CSRF protection, stronger rate limiting, HTTPS, and more robust date validation.
