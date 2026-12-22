# AIUB Placement Hub — Final Project

Web Technologies (Fall 2026-27) — Group 1

This is the merged final project built from the `student` and `alumni` branches.
Both portals are PHP + MySQL applications (MVC layout) that share the
`placement_hub` database.

## Project structure

```text
Final Term/
├── index.html                  # Role selection landing page (Student / Alumni)
├── README.md                   # This file
├── style.css                   # Landing page styles
├── database/
│   └── placement_hub.sql       # Complete database schema + seed companies
├── student/                    # Student Portal (PHP, MVC)
│   ├── Controller/             # Login, registration, dashboard, profile, jobs, alumni, apply job
│   ├── Model/db.php            # Database class for the student portal
│   └── View/
│       ├── Assets/  Design/  JS/
│       └── Pages/              # login, register, dashboard, profile, editProfile, alumni, jobs, applyJob, logout
├── alumni/                     # Alumni Portal (PHP, MVC)
│   ├── Controller/             # Login, registration, dashboard, profile, directory, jobs, applications, notifications
│   ├── Model/db.php            # Database class for the alumni portal
│   ├── storage/                # Uploaded profile images/CVs + activity log
│   └── View/
│       ├── Assets/  Design/  JS/  Includes/ (header, sidebar, footer)
│       └── Pages/              # alumni-login, alumni-register, alumni-dashboard, alumni-profile, edit-profile,
│                               # alumni-directory, student-list, student-details, find-jobs, job-details,
│                               # apply-job, my-applications, post-job, manage-jobs, companies, notifications,
│                               # career-support, logout
├── Admin/                      # Static Admin mockup pages (kept for reference)
└── recruiter/                  # Static Recruiter mockup pages (kept for reference)
```

Older static mid-term versions are kept separately in `Mid Term/`.

## Features

### Student Portal
- Register and login with AIUB student ID and password (hashed with `password_hash`)
- Dashboard: open jobs, alumni count, submitted applications, latest jobs
- View and edit profile (department, CGPA, graduation year, skills, LinkedIn, bio)
- Alumni list loaded from the shared `alumni_users` table
- Job listings (approved jobs with a future deadline) and job application with PDF CV upload
- Session-protected pages and logout

### Alumni Portal
- Register and login with email and password, logout
- Dashboard with statistics, recent activity and quick links
- View and edit profile (with optional profile photo and password change)
- Alumni directory and student directory (search / filter, detail pages)
- Find jobs, job details, apply to jobs with PDF CV, and view own applications
- Post and manage jobs (available when employment status is **Employed**)
- Companies page (seeded from the SQL file), notifications and career support

### How the two portals connect
- Both portals use the same `placement_hub` database (`Final Term/database/placement_hub.sql`).
- Students appear in the alumni portal's **Student Directory** (`students` table).
- Alumni appear in the student portal's **Alumni List** (`alumni_users` table).
- A job posted by an employed alumnus is stored in `jobs` (`status = 'Approved'`) and appears in the student **Job Listings**.
- Student applications are stored in `job_applications` with `student_user_id`;
  alumni applications use `alumni_user_id`.
- The role selection page (`index.html`) links to the Student Login and Alumni Login pages, and each login page links back to the role selection page.

## Setup with XAMPP

1. Copy the project folder into your XAMPP `htdocs` directory, for example:
   `C:\xampp\htdocs\WebTech_Project`
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Import the database:
   - phpMyAdmin → Import → choose `Final Term/database/placement_hub.sql`, or
   - command line:
     ```powershell
     C:\xampp\mysql\bin\mysql.exe -u root < "Final Term\database\placement_hub.sql"
     ```
   The script is safe to run again: it creates missing tables with
   `CREATE TABLE IF NOT EXISTS` and adds the default companies with `INSERT IGNORE`.
4. Database credentials are configured in both:
   - `Final Term/student/Model/db.php`
   - `Final Term/alumni/Model/db.php`

   Defaults: host `localhost`, user `root`, password `""`, database `placement_hub`.
   Change them if your MySQL setup is different.
5. Make sure `Final Term/alumni/storage/` is writable by Apache (needed for profile photos, CVs and `activity.json`).
6. Open the landing page in a browser:
   `http://localhost/WebTech_Project/Final%20Term/index.html`
7. Quick demo flow:
   - Register an alumni account and choose **Employed** as employment status.
   - Login as alumni → **Post a Job** (status Approved, deadline in the future).
   - Register a student account, login as student → **Job Listings** → apply with a PDF CV.
   - The alumni's **Manage Job Posts / My Applications** and the student's **Alumni List** show the shared data.

## Notes
- Passwords are stored hashed (`password_hash` / `password_verify`).
- Uploaded files are limited to 5 MB; CVs are PDF-only and profile photos accept jpg/png/gif/webp.
- `Admin/` and `recruiter/` contain earlier static mockup pages and are not connected to the database.
