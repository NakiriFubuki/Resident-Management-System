# 🤝 Contributing to Resident Management System

Thank you for considering contributing to the **Resident Management System**! Your help makes residential visitor access better for everyone. 💖

## 🧾 Table of Contents

- [How to Contribute](#-how-to-contribute)
- [Contribution Guidelines](#-contribution-guidelines)
- [Pull Request Process](#-pull-request-process)
- [Reporting Issues](#-reporting-issues)
- [License](#-license)
- [Copyright Notice](#️-copyright-notice)

---

## 🛠️ How to Contribute

1. **Fork the repository** 📚
2. **Clone your fork**
   ```bash
   git clone https://github.com/YOUR_USERNAME/Resident-Management-System.git
   cd Resident-Management-System
   ```
3. **Create a new branch** 🌿
   ```bash
   git checkout -b feature/your-feature-name
   ```
4. **Run locally with XAMPP**
   - Place the project under `C:\xampp\htdocs\Resident management system`
   - Start **Apache** and **MySQL**
   - Import `database.sql` (first time only)
   - Open `http://localhost/Resident%20management%20system/login.php`
5. **Make your changes** ✨
6. **Test carefully** 🧪
   - Login / Register for each role
   - Admin visitor QR generation
   - Resident QR generation
   - Visitor camera scan (check-in / check-out)
   - Visit History
   - User Manual page
7. **Commit your changes** 💾
   ```bash
   git commit -m "Add: a meaningful commit message"
   ```
8. **Push your branch** 🚀
   ```bash
   git push origin feature/your-feature-name
   ```
9. **Open a Pull Request** 🛠️

---

## 📋 Contribution Guidelines

- Follow the existing PHP / JS / CSS style and naming conventions.
- Prefer **prepared statements** / escaped SQL for all database writes.
- Escape output with `htmlspecialchars` to prevent XSS.
- Keep the User Manual in **English** and in sync with new features.
- Write clear, concise commit messages (`Add:`, `Fix:`, `Update:`).
- Add short comments for non-obvious QR / scan logic.
- Do **not** commit secrets, `config.local.php`, SMTP passwords, or local XAMPP credentials.

---

## ✅ Pull Request Process

- Branch from `main` (or the current default branch).
- Keep PRs focused — one feature or fix per PR when possible.
- Describe **what** changed and **how to test** it.
- Link related issues if applicable.
- Wait for maintainer review before merge.

---

## 🐛 Reporting Issues

Found a bug or have a feature request? Open an [Issue](https://github.com/NakiriFubuki/Resident-Management-System/issues) and include:

- Browser + OS
- Role used (Admin / Security / Resident / Visitor)
- Steps to reproduce
- Screenshot if useful

---

## ©️ Copyright Notice

This project and its UI are **copyrighted**.

You **may not** copy, redistribute, or sell the UI / codebase as your own commercial product without permission from the copyright holder.

**Copyright © 2026 Eng Choon Hao. All Rights Reserved.**

---

## 📝 License

This project is licensed under the [MIT Non-Commercial License](LICENSE).

Happy Coding! 💻🎉
