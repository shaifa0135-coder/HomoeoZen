<div align="center">

# HomoeoZen
### Bilingual Homeopathic Reference Platform

**A PHP and MySQL web application with a bilingual reference library, clinical reference aid, doctor workspace, and administrator dashboard.**

[Features](#-key-features) · [Technology](#-technology-stack) · [Installation](#-installation-and-setup) · [Documentation](#-documentation) · [Security](#-security)

</div>

---

## 📖 Project Overview

HomoeoZen is a bilingual (English and বাংলা) web application designed to organize homeopathic reference information and provide role-based workspaces for doctors and administrators.

The platform brings together a searchable medicine reference library, a disease-and-symptom clinical reference aid, doctor tools for bookmarks and private notes, and an administration area for managing accounts and reference catalog data.

The interface includes light and dark themes and supports English/Bangla language switching.

> **Medical-use notice:** HomoeoZen is an educational/reference platform. Its clinical reference feature is not a diagnostic system and does not prescribe treatment. Content marked as demo must be reviewed against reliable, cited sources by qualified professionals before any clinical use.

## ✨ Key Features

### 🌐 Bilingual Interface
- English and বাংলা language switching.
- Light and dark appearance modes.
- Saved language and theme preferences across pages.
- Responsive page layouts.

### 📚 Medicine Reference Library
- Search medicines by English name, Bangla name, or source material.
- Filter entries by plant, mineral, and animal categories.
- Browse paginated medicine results.
- Open detailed reference pages with bilingual descriptions and related information.
- Display traditional indications, precautions, contraindications, safety notes, and source references where available.

### 🩺 Clinical Reference Aid
- Search by condition name or symptom keyword.
- Select multiple symptoms for reference lookup.
- View related conditions and associated reference information.
- Review warning signs and medical notices.

### 👨‍⚕️ Doctor Workspace
- Doctor registration with administrator approval.
- Role-protected doctor dashboard.
- Bookmark medicine references.
- Save, edit, and delete private case notes.
- View recently accessed references and workspace information.
- Manage profile details and change passwords.

### 🛡️ Administrator Dashboard
- Review registered doctor accounts and pending approvals.
- Approve, reject, or remove doctor accounts.
- Manage medicine entries and categories.
- Manage disease and symptom reference entries.
- Attach reference sources and set verification status.
- Review recent activity logs.

### 🔐 Authentication and Application Security
- Password hashing using PHP's password hashing functions.
- PDO database access with prepared statements.
- Session-based authentication and role checks.
- CSRF validation for protected POST requests.
- Same-origin request validation.
- Protected application directories using `.htaccess`.
- Password reset token hashing and expiry handling.

## 🧰 Technology Stack

| Layer | Technologies |
|---|---|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | PHP 8.x |
| Database | MySQL / MariaDB |
| Database access | PDO |
| Local development | XAMPP (Apache, PHP, MySQL) |
| Interface | Responsive layout, bilingual controls, light/dark themes |

## 🗂️ Project Structure

```text
HomoeoZen/
│
├── index.html
├── login.html
├── README.md
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
│
├── pages/
│   ├── register.html
│   ├── forgot-password.html
│   ├── reset-password.html
│   ├── medicines.html
│   ├── medicine-details.html
│   ├── clinical-reference.html
│   ├── dashboard.html
│   └── admin-dashboard.html
│
├── backend/
│   ├── api.php
│   ├── bootstrap.php
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── forgot-password.php
│   ├── reset-password.php
│   ├── seed-admin.php
│   ├── test-connection.php
│   ├── config/
│   ├── helpers/
│   └── endpoints/
│
├── config/
│   ├── app.php
│   └── database.php
│
├── database/
│   └── schema.sql
│
├── includes/
│   ├── header.php
│   ├── navbar.php
│   └── footer.php
│
├── storage/
│   └── logs/
│
└── docs/
    ├── XAMPP_AND_EXECUTION_GUIDE.md
    ├── ADMINISTRATOR_GUIDE.md
    ├── DOCTOR_USER_GUIDE.md
    ├── SECURITY_AND_DEPLOYMENT_GUIDE.md
    └── TROUBLESHOOTING_AND_TESTING_REPORT.md
```

## ⚙️ Installation and Setup

### 1. Requirements

Install the following:

- XAMPP with Apache, MySQL/MariaDB, and PHP 8.x.
- A modern web browser.
- Git (optional, for version control).

### 2. Copy the Project

Copy or extract the `HomoeoZen` folder into your XAMPP web root:

```text
C:\xampp\htdocs\HomoeoZen
```

### 3. Start Apache and MySQL

1. Open the XAMPP Control Panel.
2. Start **Apache**.
3. Start **MySQL**.

### 4. Create the Database

1. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
2. Select **Import**.
3. Choose `database/schema.sql` from the project folder.
4. Start the import.

The SQL script creates the `homoeozen` database, its 14 tables, and demonstration seed records.

### 5. Configure the Database

The default local configuration in `config/database.php` is intended for a standard XAMPP setup:

| Setting | Default |
|---|---|
| Host | `127.0.0.1` |
| Port | `3306` |
| Database | `homoeozen` |
| Username | `root` |
| Password | Empty |

For a different environment, configure these environment variables:

```text
HOMOEOZEN_DB_HOST
HOMOEOZEN_DB_PORT
HOMOEOZEN_DB_NAME
HOMOEOZEN_DB_USER
HOMOEOZEN_DB_PASSWORD
```

Do not use the default local database account settings on a public production server.

### 6. Create the Initial Administrator

Open Command Prompt and run the command from the project directory:

```bat
cd /d C:\xampp\htdocs\HomoeoZen
C:\xampp\php\php.exe backend\seed-admin.php admin@example.com YourStrongPassword123 "System Administrator"
```

Replace the example email and password with credentials you choose. Use a strong, unique password and do not publish it.

The seeding script is CLI-only and creates an administrator account if that email does not already exist.

### 7. Verify the Database Connection

While running locally, open:

```text
http://localhost/HomoeoZen/backend/test-connection.php
```

The connection check should report the database tables as available.

### 8. Open the Application

Visit:

```text
http://localhost/HomoeoZen/index.html
```

To sign in, open:

```text
http://localhost/HomoeoZen/login.html
```

Doctor accounts must be approved by an administrator before they can access protected doctor features.

## 👥 Main User Workflows

### Doctor
1. Register through the registration page.
2. Wait for administrator approval.
3. Sign in after approval.
4. Search and browse medicine references.
5. Use the clinical reference aid as an information lookup tool.
6. Save bookmarks and private notes in the doctor workspace.
7. Update profile details or change the account password.

### Administrator
1. Create the initial administrator account using the CLI seeding script.
2. Sign in through the login page.
3. Review pending doctor registrations.
4. Approve, reject, or remove accounts.
5. Maintain medicine, category, disease, symptom, and source records.
6. Review recent activity logs.

## 🗄️ Database Overview

The schema defines 14 tables:

| Table | Purpose |
|---|---|
| `users` | User accounts, roles, and approval status |
| `doctor_profiles` | Doctor-specific profile and verification information |
| `medicine_categories` | Medicine category records |
| `medicines` | Bilingual medicine reference entries |
| `medicine_indications` | Indication information associated with medicines |
| `diseases` | Disease reference entries |
| `symptoms` | Symptom reference entries |
| `disease_symptoms` | Disease-to-symptom relationships |
| `medicine_diseases` | Medicine-to-disease reference relationships |
| `medicine_sources` | Source and verification information for medicine entries |
| `bookmarks` | Doctor-saved medicine references |
| `private_notes` | Doctor-specific private notes |
| `activity_logs` | Account and catalog activity records |
| `password_resets` | Password reset token records |

The schema uses relational constraints and indexes to support data consistency and common lookups.

## 📚 Documentation

Detailed guides are available in the [`docs/`](docs/) directory:

| Document | Description |
|---|---|
| [XAMPP Setup & Local Execution](docs/XAMPP_AND_EXECUTION_GUIDE.md) | Installation, database import, configuration, and local execution |
| [Doctor User Guide](docs/DOCTOR_USER_GUIDE.md) | Registration, approval, medicine references, bookmarks, and notes |
| [Administrator Guide](docs/ADMINISTRATOR_GUIDE.md) | Doctor approvals and reference catalog administration |
| [Security & Deployment Guide](docs/SECURITY_AND_DEPLOYMENT_GUIDE.md) | Implemented security controls and production deployment considerations |
| [Troubleshooting & Testing Report](docs/TROUBLESHOOTING_AND_TESTING_REPORT.md) | Common issues and the documented QA/testing status |

## 🔒 Security and Deployment Notes

The project includes several application-level security measures, but a local academic project should not be assumed to be production-ready.

Before deploying to a public server:

- Enable HTTPS.
- Set the application environment to production.
- Use a dedicated database user with limited permissions; do not use MySQL `root` with an empty password.
- Configure a real SMTP service for password-reset emails.
- Add rate limiting for authentication and password-reset endpoints.
- Restrict or remove development/testing endpoints as appropriate.
- Review all demonstration content and replace it with reliable, cited, professionally reviewed references.
- Review server permissions, backups, logging, and hosting configuration.

See [Security & Deployment Guide](docs/SECURITY_AND_DEPLOYMENT_GUIDE.md) for the project's deployment checklist.

## 🧪 Testing Status

The included testing report documents static and code-level QA checks, including local-link checks and security-oriented source scans.

**Important:** The report states that full PHP/MySQL/browser runtime testing was not performed in the build sandbox. Run the XAMPP runtime checklist in `docs/TROUBLESHOOTING_AND_TESTING_REPORT.md` before treating the application as fully tested.

## 🚧 Current Scope and Limitations

- The application requires a PHP and MySQL/MariaDB environment; GitHub Pages alone cannot run its PHP backend.
- Password-reset email delivery requires SMTP configuration.
- Some reference content is marked as demonstration data and requires verification.
- The clinical reference feature is not a substitute for professional diagnosis or treatment.
- Production deployment requires the additional hardening described in the security guide.

## 🎓 Project Information

**Project:** HomoeoZen — Bilingual Homeopathic Reference Platform  
**Project type:** Web Development Course Project  
**Repository:** [HomoeoZen on GitHub](https://github.com/shaifa0135-coder/HomoeoZen)

---

<div align="center">

**HomoeoZen**  
*Organizing reference information through a bilingual digital workspace.*

</div>
