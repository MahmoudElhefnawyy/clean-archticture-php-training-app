# Clinic Appointment System (PHP MVC) 🏥

A fully functional Clinic and Doctor Appointment Management System built with a custom zero-dependency **PHP MVC Architecture** adhering to clean code and pure Object-Oriented Programming (OOP) principles.

## Features ✨

### Authentication System
- Secure Registration and Login with password hashing (`password_hash`).
- Role-based Access Control (Patient vs. Doctor).
- Protected Routes (Middleware-like session validation).

### Patient Dashboard 🧑‍⚕️
- **Manage Profile:** Update your contact number and medical history.
- **Book Appointments:** Choose a doctor, pick a date & time, and leave medical notes.
- **View Appointments:** Live tracking of all booked appointments.
- **Cancel Appointments:** Instantly cancel any pending or confirmed appointments.

### Doctor Dashboard 🩺
- **Appointments Management:** View all scheduled appointments with patients' notes.
- **Status Updates:** Update appointment status to Pending, Confirmed, Completed, or Cancelled.
- **Patient Database:** View all registered patients along with their medical history.
- **Data Deletion:** Delete patients or single appointments from the database (Cascading deletes automatically clear old appointments of deleted patients).

## Technology Stack 💻
- **Backend:** Pure PHP 8+
- **Architecture:** Custom MVC (Model View Controller) Pattern
- **Database:** MySQL (using PDO for secure, prepared statements)
- **Frontend:** HTML5, CSS3, Bootstrap 5 (via CDN)

## Automated Database Setup 🗄️

1. Export the included `init.sql` file.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
3. Use the **SQL** tab and paste the contents, or import the file directly.
4. The database `clinic_db` and all associated tables (`users`, `patients`, `appointments`) will be set up automatically.

## Running Locally 🚀

1. Ensure you have **XAMPP**, WAMP, or any Apache/MySQL server running.
2. Clone this repository into your `htdocs` directory (if using XAMPP).
3. Ensure the database credentials in `app/config/config.php` match your local setup (usually `root` and an empty password).
4. Navigate to the `public/` directory via your browser (e.g. `http://localhost/clean-archticture-php-training-app/public/`).
