# COMP 016 - Web Development

A collection of laboratory activities for **COMP 016 (Web Development)** at the Polytechnic University of the Philippines (PUP), covering frontend fundamentals, PHP backend scripting, database integration, asynchronous JSON/Fetch API communication, and website security (SQLi & XSS).

## Repository Structure

| Activity | Path | Description |
| :--- | :--- | :--- |
| **Lab Activity 1** | `Lab Activity 1/` | Introduction to Web Development - Case study on website value, frontend vs. backend technologies, team roles, and User-Centered Design (UCD) personas (submission PDF) |
| **Lab Activity 2** | `Lab Activity 2/` | Semantic HTML5 & Forms - Student IT Association webpage with navigation, embedded media, and an HTML5 registration form (includes activity sheet and submission PDFs) |
| **Lab Activity 3** | `Lab Activity 3/` | CSS3 & Bootstrap 5 - Responsive 2026 Tech Symposium Registration page with custom hero styling, Bootstrap grid cards, and registration form (includes activity sheet and submission PDFs) |
| **Lab Activity 4** | `Lab Activity 4/Lab4_Conguis/` | JavaScript DOM Manipulation & Event Listeners - BSIT Student Status Board with dynamic enrollment status updates and dark mode toggle (includes activity sheet and submission PDFs) |
| **Lab Activity 5** | `Lab Activity 5/Lab5_Conguis/` & `Lab Activity 5/setup.sql` | PHP & Database Integration - Modular PHP student registration form with MySQL integration and `setup.sql` schema/seed script (includes activity sheet and submission PDFs) |
| **Lab Activity 6** | `Lab Activity 6/` | Live Student Verification Widget - JSON & JavaScript Fetch API with PHP backend (includes activity sheet and submission PDFs) |
| **Lab Activity 7** | `Lab Activity 7/SecurityLab_Conguis/` | Website Security - SQL Injection (SQLi) & Cross-Site Scripting (XSS) exploits and patches using MySQLi Prepared Statements and `htmlspecialchars()` |

## Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript (ES6+ / Fetch API)
- **Backend:** PHP
- **Database:** MySQL / MariaDB (via XAMPP)

## How to Run Locally (XAMPP)

1. Clone this repository into your XAMPP `htdocs` directory:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/francisconguis/pup-comp016-web-dev.git
   ```
2. Open the **XAMPP Control Panel** and start **Apache** (and **MySQL** for database-backed activities like Lab Activities 5 and 7).
3. For **Lab Activity 5**, import `Lab Activity 5/setup.sql` in **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. For **Lab Activity 7**, create the `security_lab` database with a `users` table (`id`, `username`, `password`) and seed a test user (e.g., `admin` / `secret123`), then update the MySQL host/port in `db_connect.php` if needed.
5. Open the desired lab in your browser via `http://localhost/pup-comp016-web-dev/...`.

## Author

**Francis Conguis**

## License

This repository is licensed under the [MIT License](LICENSE).
