# 🐾 Pet Adoption and Foster Network

A database-driven web application designed to support **pet adoption, foster care coordination, and pet medical record management**. Built as a DBMS project using PHP and MySQL, with a web interface created using HTML, CSS, and JavaScript.

## 📌 Project Overview

The Pet Adoption and Foster Network brings pet-related information and workflows into one application. It provides pages for users to explore pets and interact with adoption and foster-related features, while supporting administrative management of application data.

## ✨ Key Features

- **User accounts:** Registration and login workflows.
- **Pet information:** Pages for viewing and managing pet details.
- **Adoption management:** Adoption-related workflows backed by the database.
- **Foster care:** Foster-related pages and data management.
- **Medical records:** Pet medical information management.
- **Administration:** Admin-facing functionality for managing records.

> Feature availability and access depend on the application's implemented roles and pages.

## 🛠️ Tech Stack

| Layer | Technologies |
| --- | --- |
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Local development | XAMPP |

## 🗃️ Database Concepts

The project demonstrates relational database design and SQL operations, including:

- Primary and foreign keys
- Relational constraints
- SQL joins and subqueries
- Database-backed forms and record management

## 🚀 Run Locally

### Prerequisites

- XAMPP with Apache and MySQL
- A web browser

### Setup

1. Download or clone this repository.
2. Copy the project folder into your XAMPP `htdocs` directory. For example:
   `C:\xampp\htdocs\Pet-Adoption-and-Foster-Network`
3. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
4. Open `http://localhost/phpmyadmin/`.
5. Create a database named **`paw_network`**.
6. Import the included **`paw_network.sql`** file into that database.
7. Verify the local database settings in `conn.php`:

   ```php
   $conn = mysqli_connect("localhost", "root", "", "paw_network");
   ```

   This example assumes XAMPP's local MySQL configuration has an empty password. **Do not use this configuration for production deployment.**

8. Visit `http://localhost/Pet-Adoption-and-Foster-Network/` and open the appropriate entry page (for example, `home.php` or `login.php`).

> If your local folder name differs, adjust the URL accordingly.

## 📁 Selected Project Files

- `conn.php` — MySQL connection configuration
- `login.php`, `signup.php`, `logout.php` — account-related pages
- `adopt.php`, `foster.php` — adoption and foster pages
- `medical.php`, `post_pet.php` — pet records and posting
- `admin.php` — administration page
- `main.css`, `pages.css` — styling
- `paw_network.sql` — database SQL file

## 📷 Screenshots

Screenshots can be added here to demonstrate the user interface, such as:

- Home page
- Pet listings and adoption page
- Foster care page
- Admin dashboard

## 🔒 Security Note

This repository is intended as a **local academic project**. Before publishing or deploying, review SQL exports for personal information and avoid committing passwords, API keys, or other secrets. Use a restricted database account and external configuration for production environments.

## 👩‍💻 Project Information

**Project:** Pet Adoption and Foster Network  
**Category:** Database Management Systems (DBMS)  
**GitHub:** https://github.com/praneethagrandhi/Pet-Adoption-and-Foster-Network

## 📄 License

No license has been specified. Contact the project contributors before reusing or redistributing the code.
