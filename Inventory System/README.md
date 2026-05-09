# 📦 Inventory Pro: Secure Management System

**Inventory Pro** is a modern, high-security web application designed for streamlined inventory tracking. Built with a focus on protection against common web vulnerabilities, it provides a robust platform for different user tiers to manage assets effectively.

---

## 🚀 Key Features

### 👥 User Roles & Permissions

- **Super Admin:** Full system control, manages Admin accounts, and handles password resets.
- **Admin:** Manages items (Add/Update/Archive), restores archived data, approves regular user entries, and manages regular users.
- **Regular User:** Basic access to view and search inventory. Can submit items for Admin approval.

### 🛡️ Web Security Implementation

This project follows strict security protocols to satisfy requirements:

- **SQL Injection Prevention:** Utilizes MySQLi Prepared Statements for all database interactions.
- **XSS Protection:** Implements output escaping to prevent malicious script injection.
- **CSRF Protection:** Every form submission is validated with unique, per-session tokens.
- **Password Security:** Industry-standard `bcrypt` hashing for user credentials.
- **ID Masking:** Item and User IDs are hashed (SHA-256) in URLs and forms to prevent ID enumeration/guesswork.
- **Action Logging:** A comprehensive audit trail records every user action, including timestamps and IP addresses.

---

## 🛠️ Tech Stack

- **Frontend:** Tailwind CSS (Custom Modern UI), Bootstrap Icons.
- **Backend:** PHP 8.x (Modular structure).
- **Database:** MySQL (Relational Schema).
- **Authentication:** Custom RBAC (Role-Based Access Control) system.

---

## 📂 Project Structure

```text
inventory_system/
├── config/             # Database connection & .env loader
├── core/               # Security, Logging, and Auth engines
├── modules/            # Backend logic (Processors)
├── public/             # Publicly accessible pages (Routes)
│                       # CSS/JS and UI components
├── schema.sql          # Database schema
└── .env                # Environment variables (Ignored by Git)
```
