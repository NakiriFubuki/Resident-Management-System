# 🏠 **Resident Management System**

A modern **Resident Management System** built with **PHP**, **MySQL**, **HTML**, **CSS**, and **JavaScript**.
Manage residential visitor access with QR codes — register guests, scan check-in / check-out, and keep a clear visit history for Admin, Security, Residents, and Visitors.

✨ Feel free to explore, contribute, and enhance the project! 🚀

---

## 🎬 **Project Demo Video**

📺 Watch the full system demo (login, QR generation, visitor scan, history & user manual):

👉 **[Watch on Google Drive](https://drive.google.com/file/d/1lwT5SH8-kY4ntOMQg_29c43pu279htqG/view?usp=sharing)**

---

## ✨ **Features**

- 🔐 **Role-based Access** — Admin / Security, Resident, and Visitor dashboards
- 📱 **Visitor QR Codes** — generate QR passes for guests in seconds
- 📷 **Camera QR Scan** — visitors scan with their phone camera to check in / out
- 🧾 **Visit History** — check-in and check-out logs with scanner attribution
- 👥 **Visitor List** — track unit, room, plate number, and visit status
- 🔑 **Forgot Password** — email verification codes via PHPMailer (SMTP)
- 🚪 **Guest Entry** — visitors can enter without a full account
- 📘 **Built-in User Manual** — English step-by-step guide from the top navigation
- 🖥️ **Runs Locally** — XAMPP / Apache + MySQL, ready for cPanel deploy

---

## 🏗️ **Tech Stack**

| **Category** | **Technology** |
| --- | --- |
| 🖥️ **Frontend** | HTML5, CSS3, JavaScript, Bootstrap 5 |
| 🔙 **Backend** | Native PHP (sessions + MySQL) |
| 🗄️ **Database** | MySQL (`resident_management_system`) |
| 📷 **QR Engine** | html5-qrcode |
| 📧 **Email** | PHPMailer (Composer) |
| 🎨 **UI Design** | Custom modern CSS (blue gradient cards) |
| 🌐 **Server** | Apache (XAMPP / cPanel) |

---

## 📋 **Requirements**

- 💻 XAMPP (Apache + MySQL + PHP 8.0+) **or** any PHP + MySQL host
- 🌐 Modern browser (Chrome / Edge / Firefox)
- ⚡ JavaScript enabled
- 🎥 Webcam / phone camera (for visitor QR scanning)
- 📦 Composer (optional — only needed for password-reset email)

---

## 🚀 **Installation**

1. 📁 Place the project in your web root, for example:
   ```text
   C:\xampp\htdocs\Resident management system
   ```
2. ▶️ Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. 🗄️ Import the database:
   - Open phpMyAdmin → Import `database.sql`
   - This creates `resident_management_system` and all tables
4. 🌐 Open the app:
   ```text
   http://localhost/Resident%20management%20system/login.php
   ```
5. 📝 Register an account (Admin / Security, Resident, or Visitor) — or use **Enter as Visitor**.
6. 📘 Click **User Manual** in the top bar for the full guide.

> 💡 After updates, hard refresh with **Ctrl + F5**.

### ☁️ **Deploying to cPanel**

1. 📤 Upload the project folder to `public_html`
2. 🗄️ cPanel → **MySQL Databases** → create a database and user, grant **ALL PRIVILEGES**
3. 🧰 Import `database_tables_only.sql` into that database (phpMyAdmin)
4. 📄 Copy `config.local.sample.php` → `config.local.php` and fill in DB + SMTP settings
5. 📦 Run `composer install` if you need password-reset emails
6. 🌐 Open your domain and register the first Admin account

---

## 🧭 **How to Use**

### 🛡️ **Admin / Security**
1. Register or log in with the **Admin / Security** role
2. Fill visitor details and click **Generate QR Code**
3. Share the QR with the guest
4. Review **Visitor List** and **Visit History**

### 🏡 **Resident**
1. Log in as **Resident**
2. Click **Generate QR Code** for your guest
3. Share the QR so the visitor can scan at the gate

### 🧳 **Visitor**
1. Click **Enter as Visitor** (or register as Visitor)
2. Open **Camera & Scan QR Code**
3. Show the pass page to security after a successful scan

---

## 📁 **Folder Structure**

```text
Resident management system/
├── index.php                      # Redirect → login
├── login.php                      # Login + guest visitor entry
├── register.php                   # Role-based registration
├── forgot_password.php            # Email verification reset
├── scan.php                       # QR scan check-in / check-out
├── user_manual.php                # Built-in English user manual
├── dashboard.php                  # Role router
├── config.php                     # App + DB bootstrap
├── config.local.sample.php        # Copy to config.local.php on host
├── database.sql                   # Full DB (local XAMPP)
├── database_tables_only.sql       # Tables only (cPanel)
├── admin/                         # Admin / Security dashboards
├── resident/                      # Resident QR generation
├── visitor/                       # Visitor camera scan
├── security/                      # Security role entry
├── css/style.css                  # Modern UI styles
├── inc/                           # Shared nav, footer, email helpers
├── docs/screenshots/              # README project screenshots
├── README.md
├── CONTRIBUTING.md
└── LICENSE
```

---

## 🤝 **Contributing**

Contributions are welcome! Please read [CONTRIBUTING.md](CONTRIBUTING.md) before opening a pull request.

💡 To contribute, check the guidelines and open a PR with a clear description of what you changed.

---

## 📝 **License**

This project is licensed under a **MIT Non-Commercial License** — see [LICENSE](LICENSE).

---

## ©️ **Copyright**

**Copyright © 2026 Eng Choon Hao. All Rights Reserved.**

Unauthorized copying or redistribution of this project without permission is prohibited.

---

⭐ If you find this project helpful, don't forget to **star** the repository! 🌟

Happy coding! 💻🎉

---

## 🖼️ **Project Screenshots**

<p align="center">
  <img src="docs/screenshots/01-login.png" alt="Login" width="90%" />
</p>

<p align="center">
  <img src="docs/screenshots/02-register.png" alt="Register" width="90%" />
</p>

<p align="center">
  <img src="docs/screenshots/03-admin-dashboard.png" alt="Admin Dashboard" width="90%" />
</p>

<p align="center">
  <img src="docs/screenshots/04-admin-history.png" alt="Visit History" width="90%" />
</p>

<p align="center">
  <img src="docs/screenshots/05-user-manual.png" alt="User Manual" width="90%" />
</p>

<p align="center">
  <img src="docs/screenshots/06-resident-dashboard.png" alt="Resident Dashboard" width="90%" />
</p>

<p align="center">
  <img src="docs/screenshots/07-visitor-scan.png" alt="Visitor QR Scan" width="90%" />
</p>
