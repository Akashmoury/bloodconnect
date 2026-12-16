# 🩸 BloodConnect – Emergency Blood Network
### BCA Final Year Capstone Project

---

## 📌 Project Overview

**BloodConnect** is a full-stack emergency blood network platform built as a MCA Final Year capstone project. It connects voluntary blood donors with patients and hospitals during emergencies using a role-based PHP/MySQL backend, real-time inventory management, Chart.js analytics dashboards, and FPDF-powered PDF report exports.

---

## 🛠️ Technology Stack

| Layer         | Technology           | Purpose                                       |
|---------------|----------------------|-----------------------------------------------|
| **Frontend**  | HTML5, CSS3          | UI structure and styling                      |
| **Frontend**  | JavaScript (ES6+)    | Validation, eligibility checks, interactions  |
| **Backend**   | PHP 8.x              | Business logic, role-based workflows, routing |
| **Database**  | MySQL 8.x            | Persistent data storage                       |
| **Server**    | XAMPP (Apache+MySQL) | Local hosting and runtime environment         |
| **Data Access**| mysqli              | Database connectivity and query execution     |
| **Charts**    | Chart.js             | Dashboard analytics and visual reporting      |
| **PDF**       | FPDF                 | Report and result export in PDF format        |

---

## 📂 Project Structure

```
bloodconnect/
├── index.php               # Homepage (live stats, modules overview)
├── login.php               # Authentication (Module: Auth)
├── register.php            # Donor registration (Module 1)
├── logout.php              # Session destroy
├── search.php              # Blood donor search (Module 2)
├── inventory.php           # Blood inventory public view (Module 4)
├── contact.php             # Contact form → saved to DB
├── about.php               # About page
│
├── includes/
│   ├── config.php          # DB config, session, helpers (mysqli)
│   ├── header.php          # Shared header/nav
│   └── footer.php          # Shared footer
│
├── modules/
│   ├── admin/
│   │   ├── dashboard.php   # Admin overview + Chart.js (Module 6)
│   │   ├── reports.php     # Analytics + FPDF export (Module 5)
│   │   ├── manage_users.php
│   │   ├── manage_donors.php
│   │   ├── manage_requests.php
│   │   ├── manage_inventory.php
│   │   └── messages.php
│   │
│   ├── donor/
│   │   └── dashboard.php   # Donor profile + donation log (Module 1)
│   │
│   └── patient/
│       └── dashboard.php   # Blood request portal (Module 3)
│
├── css/
│   ├── style.css           # Base styles
│   └── app.css             # Extended component styles
│
├── js/
│   └── script.js           # Navigation toggle, validation
│
├── vendor/
│   └── fpdf/
│       └── fpdf.php        # FPDF library (manual download)
│
├── uploads/                # Profile photos (created manually)
├── database.sql            # Full DB schema + seed data
└── README.md               # This file
```

---

## 🚀 Installation & Setup

### Prerequisites
- **XAMPP** (v8.x or higher) — [Download](https://www.apachefriends.org)
- **PHP 8.x** (included with XAMPP)
- **MySQL 8.x** (included with XAMPP)

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL** modules

### Step 2: Place Project Files
```
Copy the `bloodconnect/` folder to:
C:\xampp\htdocs\bloodconnect\      (Windows)
/Applications/XAMPP/htdocs/bloodconnect/  (Mac)
/opt/lampp/htdocs/bloodconnect/    (Linux)
```

### Step 3: Set Up Database
1. Open browser → `http://localhost/phpmyadmin`
2. Click **New** → Create database named `bloodconnect`
3. Select `bloodconnect` database
4. Click **Import** → Choose `database.sql` → Click **Go**

### Step 4: Install FPDF (for PDF export)
**Option A – Manual (Recommended):**
1. Download `fpdf.php` from [fpdf.org](http://www.fpdf.org)
2. Create folder: `bloodconnect/vendor/fpdf/`
3. Place `fpdf.php` inside it

**Option B – Composer:**
```bash
cd C:\xampp\htdocs\bloodconnect
composer require setasign/fpdf
```
Then update the path in `modules/admin/reports.php`:
```php
$fpdfPath = __DIR__ . '/../../vendor/setasign/fpdf/fpdf.php';
```

### Step 5: Update CSS Link
In `includes/header.php`, add the extended CSS:
```html
<link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css" />
<link rel="stylesheet" href="<?= SITE_URL ?>/css/app.css" />
```

### Step 6: Access the Application
Open: **`http://localhost/bloodconnect/`**

---

## 👤 Demo Login Credentials

| Role    | Email                        | Password   |
|---------|------------------------------|------------|
| Admin   | admin@bloodconnect.com       | password   |
| Donor   | aarav@example.com            | password   |
| Patient | meera@example.com            | password   |

> **Note:** Passwords in DB use `password_hash()` (PHP default). The seeded hash corresponds to the string `password`.

---

## 📦 Modules

### Module 1 – Donor Management
- Donor registration with full eligibility validation
- 90-day rule: enforced on both frontend (JS) and backend (PHP)
- Profile management: update availability, weight, city
- Donation logging with certificate number generation
- Donation history table with dates, centers, certificates

### Module 2 – Blood Search & Matching
- Search by blood group + city/state
- **Blood compatibility matrix** built in PHP (e.g., O- compatible with all)
- Results show eligibility badge, availability, days since last donation
- Contact donor directly via phone link

### Module 3 – Blood Request Portal
- Patients/hospitals submit blood requests with urgency levels (Normal / Urgent / Critical)
- Requests stored in DB with status tracking (Pending → Fulfilled)
- Patient dashboard shows all their submitted requests
- Admin can update status and assign donors

### Module 4 – Blood Inventory Management
- Admin-managed real-time blood bank inventory
- Low stock alerts (< 10 units) highlighted in red
- Public inventory page with Chart.js bar chart
- Blood compatibility reference table for all 8 groups

### Module 5 – Reports & Analytics
- **Chart.js** visualizations:
  - Donations over time (line chart)
  - Donors by blood group (pie chart)
  - Requests by urgency (doughnut chart)
  - Inventory levels (bar chart)
- **FPDF** PDF export for:
  - Blood Requests Report
  - Blood Inventory Report
  - Donation History Report
- All PDFs include branded header/footer with page numbers

### Module 6 – Admin Control Panel
- Role-based access: admin, donor, patient, hospital
- User management (activate/deactivate, role assignment)
- Donor management (approve, edit, view history)
- Blood request management (update status, assign donors)
- Inventory management (update unit counts per blood group)
- Contact messages inbox with read/unread tracking
- Dashboard with live stats and Charts

---

## 🔐 Security Features

- **Password hashing** with `password_hash()` (bcrypt)
- **Prepared statements** (mysqli) — prevents SQL injection
- **`htmlspecialchars()`** on all output — prevents XSS
- **Session-based authentication** with role checking
- **`requireRole()`** guard on every protected page
- Input validation both client-side (JS) and server-side (PHP)

---

## 📊 Database Schema Summary

| Table               | Purpose                                   |
|---------------------|-------------------------------------------|
| `users`             | All users (admin, donor, hospital, patient)|
| `donors`            | Donor profiles (blood group, eligibility) |
| `blood_requests`    | Emergency blood requests                  |
| `donations`         | Donation history log with certificates    |
| `blood_inventory`   | Blood bank stock by group                 |
| `contact_messages`  | Contact form submissions                  |
| `notifications`     | System notifications per user             |

---

## 🎓 Academic Details

- **Project Name:** BloodConnect – Emergency Blood Network
- **Course:** Master of Computer Applications (MCA) – Sem 1
- **Year:** 2026
- **Technologies:** HTML5, CSS3, JavaScript, PHP 8, MySQL, XAMPP, Chart.js, FPDF, mysqli

---

## 📝 Notes

- This is a **frontend/backend prototype**. No real patient data is used.
- All donor phone numbers shown in search results are **sample data**.
- For production, add HTTPS, email verification, and rate limiting.
- The `image.png` hero background is the uploaded blood donation illustration.

---

*BloodConnect © 2026 – MCA Capstone Project*
