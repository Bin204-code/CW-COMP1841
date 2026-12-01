# GREENWICH GOURMET HUB
> **A Data-Driven Culinary Recipe Sharing & Chef Community Platform**  
> **Course:** COMP1841 Web Programming 1 (2026/27)  
> **Module Leader:** Matt Prichard  
> **Theme:** Recipe Sharing Hub (CRUD Platform)  

---

## 🚀 Quick Setup & Installation Guide (XAMPP)

### Prerequisites
- **XAMPP Server** (Apache + MySQL / MariaDB, PHP 8.x)
- Modern Web Browser (Chrome, Edge, Firefox)

### Step 1: Deploy Project Folder
1. Ensure the `post-web` folder is inside your XAMPP `htdocs` directory:
   `C:\xampp\htdocs\post-web\`

### Step 2: Import MySQL Database
1. Open XAMPP Control Panel and start **Apache** and **MySQL**.
2. Navigate to phpMyAdmin in your web browser: `http://localhost/phpmyadmin/`.
3. Click the top **Import** tab.
4. Click **Choose File** and select:
   `post-web/database/recipe_hub_db.sql`
5. Click **Import** (or **Go**).  
   *(The SQL script automatically creates the isolated database **`recipe_hub_db`** without touching any other projects).*

### Step 3: Run the Web Application
1. Open your web browser and navigate to:
   `http://localhost/post-web/`

---

## 🔑 Demo Test Credentials

| Access Level | Email Address | Password | Role & Permissions |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@greenwichgourmet.ac.uk` | `password` | Full CRUD, Admin Console (`admin_nav`), Cuisines, Courses, Users, Inquiries Inbox |
| **Student Chef** | `chef.alex@greenwich.edu.vn` | `password` | Personal Kitchen Workspace (`user/profile/3`), Add/Edit/Delete owned recipes |
| **Consultant Chef** | `ramsay@greenwichgourmet.ac.uk` | `password` | Contributor Chef profile and recipes |
| **Public Visitor** | *(Guest)* | *(None)* | Browse recipes, search, filter by cuisine/course, scale servings, contact admin |

---

## 🏗️ Technical Architecture Overview

- **Architecture:** Object-Oriented PHP Model-View-Controller (MVC) with Repository Pattern using PHP PDO.
- **Front Controller:** `public/index.php` and `app/Core/App.php` routing clean URLs (`/controller/action/id`).
- **Database Connection:** `app/Core/Database.php` using PDO Singleton with prepared statements protecting against SQL Injection.
- **Relational Schema (`recipe_hub_db`):** 5 linked tables (`users`, `categories`, `courses`, `recipes`, `contact_messages`) enforcing foreign keys and demonstrating relational table joins.
- **Security:** Passwords hashed with `PASSWORD_BCRYPT`, CSRF tokens on all state-altering forms, XSS protection via `Helper::escape()`, role-based authorization checks in controllers.
- **Front-End & UI:** Responsive layout with Bootstrap 5, Dark/Light mode switcher, interactive JavaScript serving portion recalculation, and instant 1-click cuisine filter chips.

---

## 📄 Coursework Documentation
The written coursework report with ERD, site map, UK GDPR evaluation, and black-box test schedule is located in the project documentation directory.
