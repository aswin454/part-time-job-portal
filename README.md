# Part-Time Job Portal

A comprehensive web-based platform connecting job seekers with employers for part-time opportunities. Built with **PHP** and **MySQL**.

## 🚀 Features

### For Job Seekers (Users)
*   **Registration & Login**: Secure account creation and authentication.
*   **Browse Jobs**: View available part-time job listings with details like salary, location, and description.
*   **Apply for Jobs**: Submit applications directly through the portal.
*   **Track Status**: Monitor application status (Pending, Approved, Rejected).

### For Employers (Admins)
*   **Company Registration**: Register your company to post jobs.
*   **Job Management**: Post new job openings, edit existing ones, and delete outdated listings.
*   **Application Management**: Review incoming applications and accept or reject candidates.
*   **Dashboard**: A central hub to manage all recruitment activities.

## 🛠️ Technology Stack

*   **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
*   **Backend**: PHP (Native)
*   **Database**: MySQL
*   **Server**: Apache (via XAMPP)

## ⚙️ Installation & Setup

1.  **Prerequisites**:
    *   Install [XAMPP](https://www.apachefriends.org/index.html) (or any AMP stack).

2.  **Clone the Repository**:
    ```bash
    git clone https://github.com/aswin454/job-portal.git
    cd job-portal
    ```

3.  **Database Configuration**:
    *   Start **Apache** and **MySQL** in XAMPP.
    *   Open `db.php` and configure your database credentials if they differ from the defaults:
        ```php
        $host = "localhost";
        $user = "root";
        $pass = ""; // Your MySQL password
        $dbname = "job_portal_db";
        $port = 3306; // Default MySQL port
        ```
    *   **Auto-Setup**: Open your browser and go to `http://localhost/job-portal/setup_db.php` to automatically create the database and tables.
    *   **Manual Setup**: Alternatively, import `database.sql` via phpMyAdmin.

4.  **Run the Application**:
    *   Move the project folder to `htdocs` (typically `C:\xampp\htdocs\`).
    *   Access via browser: `http://localhost/job-portal/`.

## 📂 Project Structure

*   `/admin` - Admin-related pages (Login, Dashboard, Job Posting).
*   `/user` - User-related pages (Register, Login).
*   `/css` - Stylesheets.
*   `/js` - JavaScript files.
*   `db.php` - Database connection file.
*   `setup_db.php` - Script to initialize the database.

## 👤 Credits

Developed by [Aswin](https://github.com/aswin454).
