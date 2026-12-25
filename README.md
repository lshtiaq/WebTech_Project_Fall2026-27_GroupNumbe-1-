# AIUB Placement Hub

**A Student–Alumni Networking and Job Placement Platform**

AIUB Placement Hub is a web-based platform developed to connect students and alumni of the American International University-Bangladesh (AIUB). It provides a centralized environment where students can explore career opportunities, connect with alumni, and apply for jobs, while alumni can share professional experiences, support students, and publish job opportunities.

**Course:** Web Technologies  
**Semester:** Fall 2026-27  
**Group:** 1

---

## Project Overview

The project consists of two interconnected portals:

- **Student Portal:** Allows students to create accounts, manage their profiles, explore alumni networks, browse job opportunities, and submit job applications.
- **Alumni Portal:** Allows alumni to manage professional profiles, connect with students, explore directories, publish job opportunities, and manage applications.

Both portals share a common MySQL database, allowing information to be exchanged between students and alumni.

## Features

### Student Portal
- Student registration and login.
- Personalized student dashboard.
- Profile creation and management.
- Academic information and skills management.
- Alumni directory.
- Job listings and job details.
- Job application with PDF CV upload.
- Session-based authentication.

### Alumni Portal
- Alumni registration and login.
- Alumni dashboard with activity statistics.
- Professional profile management.
- Profile photo upload.
- Student directory with search and filtering.
- Alumni directory.
- Job posting and management.
- Job application management.
- Company directory.
- Notifications and career support.

### Shared Functionality
- Shared MySQL database.
- Student and alumni information integration.
- Job posting and application management.
- Role-based portal access.
- Password hashing and verification.

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Page structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Client-side interactivity |
| PHP | Server-side development |
| MySQL | Database management |
| AJAX | Asynchronous data communication |
| XAMPP | Local development environment |
| Git & GitHub | Version control and collaboration |

## Project Structure

```text
WebTech_Project/
│
├── Final Term/
│   ├── index.html
│   ├── style.css
│   │
│   ├── student/
│   │   ├── Controller/
│   │   ├── Model/
│   │   └── View/
│   │
│   ├── alumni/
│   │   ├── Controller/
│   │   ├── Model/
│   │   ├── View/
│   │   └── storage/
│   │
│   ├── Admin/
│   └── recruiter/
│
├── Mid Term/
│
└── README.md
```

**Directory Description:**
- `Final Term/` – Main final project containing the Student and Alumni portals.
- `Mid Term/` – Earlier mid-term project version retained for reference.
- `Admin/` and `recruiter/` – Static interface mockups retained for reference in the final project.

## Database Integration

Both portals communicate through the shared `placement_hub` MySQL database.

The database handles:
- Student accounts and profiles.
- Alumni accounts and profiles.
- Job opportunities.
- Job applications.
- Company information.
- Related platform activities.

This integration allows students and alumni to interact through a common platform.

## Installation & Setup

Follow these steps to run the project locally.

**1. Clone the repository**

```bash
git clone https://github.com/lshtiaq/WebTech_Project_Fall2026-27_GroupNumbe-1-.git
```

**2. Move the project into XAMPP**

Copy the project folder into:

```text
C:\xampp\htdocs\
```

**3. Start XAMPP**

- Start Apache.
- Start MySQL.

**4. Configure the database**

- Open phpMyAdmin.
- Make sure the `placement_hub` database exists.
- Configure database credentials in:

```text
Final Term/student/Model/db.php
Final Term/alumni/Model/db.php
```

Default configuration:

```text
Host: localhost
Username: root
Password: (empty)
Database: placement_hub
```

**Note:** The database SQL file is not included in this repository. The database must be configured separately.

**5. Run the application**

Open the following URL in your browser:

```text
http://localhost/WebTech_Project/Final%20Term/index.html
```

## Security

- Passwords are securely hashed using PHP password hashing functions.
- Password verification is handled using `password_verify()`.
- Session-based authentication protects restricted pages.
- File uploads have size and file-type restrictions.
- User-provided output is handled with HTML escaping where applicable.

## Version Control

Git and GitHub are used to manage project development and collaboration.

The repository maintains separate development branches and a combined final project.

---

**Developed as an academic project for the Web Technologies course at American International University-Bangladesh (AIUB).**
