<div align="center">

# 🎓 University Management System

A web application to manage departments, teachers, courses, students and results, built with Laravel and MySQL.

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white)

[Features](#-features) · [Screenshots](#-screenshots) · [How it works](#-how-it-works) · [Database](#-database-design) · [Installation](#-installation)

</div>

---

## 📸 Screenshots

### Login
![Login page](docs/screenshots/login.png)

### Dashboard
![Dashboard](docs/screenshots/dashboard.png)

<details>
<summary><b>Students list</b> (click to open)</summary>

![Students list](docs/screenshots/students.png)
</details>

<details>
<summary><b>Student profile, marks and CGPA</b></summary>

![Student profile](docs/screenshots/student-profile.png)
</details>

<details>
<summary><b>Courses</b></summary>

![Courses](docs/screenshots/courses.png)
</details>

<details>
<summary><b>MySQL database</b></summary>

![Database in phpMyAdmin](docs/screenshots/database.png)
</details>

## ✨ Features

| Module | What you can do |
|---|---|
| Authentication | Log in, log out, "remember me", login rate limiting |
| Dashboard | Totals, students per department, recent admissions |
| Students | Add, view, edit, delete, search, filter by department |
| Teachers | Add, edit, delete, search |
| Courses | Add, edit, delete, search, assign a teacher |
| Departments | Add, edit, delete |
| Results | Enroll in courses, enter marks, letter grade and CGPA |

**Data safety:** all forms are validated. A department that still has students, teachers or courses cannot be deleted, and neither can a course with enrolled students.

### User roles

| Action | Admin | Staff |
|---|:---:|:---:|
| View, add and edit records | ✅ | ✅ |
| Enroll students and enter marks | ✅ | ✅ |
| Delete records or drop a course | ✅ | ❌ |

## 🧭 How it works

```mermaid
flowchart LR
    A([User]) --> B[Route]
    B --> C{Logged in?}
    C -- No --> L[Login page]
    C -- Yes --> D[Controller]
    D --> E[Model]
    E <--> F[(MySQL)]
    D --> G[Blade view]
    G --> A
```

### Typical workflow

```mermaid
flowchart TD
    D[Create department] --> T[Add teachers]
    D --> C[Add courses]
    T --> C
    D --> S[Admit students]
    S --> E[Enroll in courses]
    C --> E
    E --> M[Enter marks]
    M --> G[Grade and CGPA are calculated]
```

## 🗄 Database design

```mermaid
erDiagram
    DEPARTMENTS ||--o{ STUDENTS : has
    DEPARTMENTS ||--o{ TEACHERS : has
    DEPARTMENTS ||--o{ COURSES : offers
    TEACHERS |o--o{ COURSES : teaches
    STUDENTS ||--o{ ENROLLMENTS : takes
    COURSES ||--o{ ENROLLMENTS : includes

    DEPARTMENTS {
        bigint id PK
        string name
        string code
    }
    TEACHERS {
        bigint id PK
        bigint department_id FK
        string name
        string email
        string designation
    }
    COURSES {
        bigint id PK
        bigint department_id FK
        bigint teacher_id FK
        string code
        string title
        int credit
    }
    STUDENTS {
        bigint id PK
        bigint department_id FK
        string student_id
        string name
        string email
        string phone
        date admission_date
    }
    ENROLLMENTS {
        bigint id PK
        bigint student_id FK
        bigint course_id FK
        int marks
    }
```

A separate `users` table stores login accounts and their role.

## 📊 Grading system

`CGPA = Σ(grade point × credit) ÷ Σ(credit)`, using graded courses only.

<details>
<summary>Show grade table</summary>

| Marks | Grade | Point |
|---|:---:|:---:|
| 80 – 100 | A+ | 4.00 |
| 75 – 79 | A | 3.75 |
| 70 – 74 | A- | 3.50 |
| 65 – 69 | B+ | 3.25 |
| 60 – 64 | B | 3.00 |
| 55 – 59 | B- | 2.75 |
| 50 – 54 | C+ | 2.50 |
| 45 – 49 | C | 2.25 |
| 40 – 44 | D | 2.00 |
| 0 – 39 | F | 0.00 |

The rules live in `config/university.php`.
</details>

## 🛠 Technology used

| Layer | Technology |
|---|---|
| Backend | PHP, Laravel 13 |
| Database | MySQL (Eloquent ORM) |
| Frontend | Blade templates, custom CSS (no build step) |
| Local server | XAMPP (MySQL), `php artisan serve` |

**Laravel concepts used:** routing, resource controllers, middleware, Form Request validation, Eloquent relationships, migrations, factories, seeders, Blade components, pagination and feature tests.

## 📁 Project structure

```text
app/
├── Http/
│   ├── Controllers/   # Application logic
│   ├── Middleware/    # Admin-only access
│   └── Requests/      # Form validation
└── Models/            # Database models and relationships
config/university.php  # University name and grading rules
database/
├── factories/         # Sample data generators
├── migrations/        # Table definitions
└── seeders/           # Demo data
public/css/app.css     # Design
resources/views/       # Pages
routes/web.php         # URLs
tests/Feature/         # Automated tests
```

## 🚀 Installation

**You need:** PHP 8.3+, Composer, MySQL (for example from XAMPP) and Git.

1. Clone the project

   ```bash
   git clone https://github.com/AkashRoy22480542/University-Management-System-with-Laravel-Framework.git
   cd University-Management-System-with-Laravel-Framework
   composer install
   ```

2. Create the environment file

   ```bash
   cp .env.example .env      # Windows: copy .env.example .env
   php artisan key:generate
   ```

3. Start MySQL, create a database named `university_db`, then set these in `.env`

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=university_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Create the tables with demo data, then run

   ```bash
   php artisan migrate --seed
   php artisan serve
   ```

5. Open http://127.0.0.1:8000

### Demo accounts (local use only)

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Staff | staff@example.com | password |

## 🧪 Tests

```bash
php artisan test
```

## 🔮 Possible improvements

- Student and teacher logins
- Attendance tracking
- Semester-wise results and PDF transcripts

## 👤 Author

**Akash Roy** · [GitHub](https://github.com/AkashRoy22480542)
