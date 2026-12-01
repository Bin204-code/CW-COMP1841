# Database Synchronization & Isolation Guide
**Project:** Greenwich Gourmet Hub (COMP1841 Web Programming 1)  
**Database Name:** `recipe_hub_db`  
**Character Set:** `utf8mb4` | **Collation:** `utf8mb4_unicode_ci`  

---

## 🔒 1. Complete Database Isolation
This database is configured and isolated under the unique name **`recipe_hub_db`**.  
It **WILL NOT** collide with, overwrite, or modify any other databases on your XAMPP installation (such as `post_dabase`, `festival_ops_db`, or `mysql`).

All SQL scripts explicitly use:
```sql
CREATE DATABASE IF NOT EXISTS `recipe_hub_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `recipe_hub_db`;
```

---

## 📁 2. Database Files in this Folder

| File | Description | Purpose |
| :--- | :--- | :--- |
| **`recipe_hub_db.sql`** | **Active Project Database** (Official) | Contains the complete schema + initial seed data (users, cuisines, meal courses, authentic recipes, and inquiry messages). |
| **`legacy_archive_post_dabase.sql`** | *Archived Legacy Lab Backup* | Kept safely for historical reference from the original Q&A lab codebase. Do not import this unless working on the old project. |

---

## 📥 3. How to Import on XAMPP

### Option A: Via phpMyAdmin (Recommended Web UI)
1. Open XAMPP Control Panel and start **Apache** and **MySQL**.
2. Open your web browser and go to: `http://localhost/phpmyadmin/`.
3. In phpMyAdmin, click the top **Import** tab (you do **not** need to create the database manually; the SQL script creates `recipe_hub_db` automatically).
4. Click **Choose File** and select:
   `post-web/database/recipe_hub_db.sql`
5. Scroll to the bottom and click **Import** (or **Go**).

### Option B: Via Command Line (Quick 1-Click Import)
Open PowerShell or Command Prompt and run:
```bash
C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\post-web\database\recipe_hub_db.sql
```

---

## 🔑 4. Seeded User Accounts (All Passwords: `password`)

| Role | Name | Email | Username | Key Functionality |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Executive Chef Marcus | `admin@greenwichgourmet.ac.uk` | `admin` | Full CRUD, Admin Console, Cuisines, Courses, Users, Inquiries Inbox |
| **Chef (Student)** | Chef Alex Vance | `chef.alex@greenwich.edu.vn` | `alexvance` | Student workspace ("My Kitchen"), Add/Edit/Delete owned recipes |
| **Chef** | Gordon Ramsay | `ramsay@greenwichgourmet.ac.uk` | `gramsay` | Consultant chef profile and recipes |
| **Chef** | Sofia Bianchi | `sofia@greenwichgourmet.ac.uk` | `sbianchi` | Italian and dessert specialist |
| **Chef** | Kenji Takahashi | `kenji@greenwichgourmet.ac.uk` | `ktakahashi` | Japanese and ramen specialist |
