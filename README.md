# KIU Student & Lecturer Management System

This is a localhost-ready PHP/MySQL starter for a KIU student and lecturer management system designed for Laragon.

## What is included

- Role-based login for `admin`, `lecturer`, and `student`
- KIU-themed dashboard with summary cards
- Student registration
- Lecturer registration
- User account management
- Academic setup for faculties, departments, programs, and units
- Student unit enrollment
- Timetable setup
- Attendance sessions
- Attendance record entry
- Results and grading entry
- Fees and finance pages
- Exam scheduling
- Communication / announcements
- Document upload page
- Library and hostel starter workflows
- Reports page
- Setup wizard for database install

## Step-by-step setup with Laragon

1. Copy the `MANAGMENET` folder into your Laragon web root if it is not there already.
2. Start `Apache` and `MySQL` in Laragon.
3. Open Laragon `Database` or phpMyAdmin and create a database named `campuscore_db`.
4. Open `config/app.php` and confirm the MySQL values.
5. Open `http://localhost/MANAGMENET/setup.php`
6. Click `Create tables and seed admin`
7. Open `http://localhost/MANAGMENET/login.php`
8. Sign in with the demo KIU accounts:
   - Admin: `admin@campuscore.test` / `admin123`
   - Lecturer: `lecturer@campuscore.test` / `lecturer123`
   - Student: `student@campuscore.test` / `student123`

## Recommended next upgrades

1. Add file upload handling for student and lecturer documents.
2. Add edit and delete actions for each CRUD table.
3. Add CSRF tokens and stronger server-side validation.
4. Add PDF generation for transcripts, result slips, receipts, and reports.
5. Add SMS and email provider integration.
6. Add QR code attendance and online fee payment.
