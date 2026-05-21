# 💰 Finance System — Company Financial Management System

![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4-orange?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-8.2-blue?style=for-the-badge)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Database-blue?style=for-the-badge)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-purple?style=for-the-badge)
![Chart.js](https://img.shields.io/badge/Chart.js-Analytics-yellow?style=for-the-badge)
![DomPDF](https://img.shields.io/badge/DomPDF-PDF-red?style=for-the-badge)
![PhpSpreadsheet](https://img.shields.io/badge/PhpSpreadsheet-Excel-green?style=for-the-badge)

A company financial management system built with **CodeIgniter 4** for managing income and expense transactions, generating financial reports, exporting reports to PDF/Excel, and monitoring financial analytics through interactive dashboards.

---

# 🚀 Main Features

✅ Authentication Login & Logout  
✅ Role Management (Admin & Owner)  
✅ Dashboard Financial Analytics  
✅ Interactive Financial Charts  
✅ Category Management  
✅ Transaction Management  
✅ User Management  
✅ Financial Reports with Date Filter  
✅ Export PDF Report  
✅ Export Excel Report  
✅ Search & Pagination  
✅ Form Validation  
✅ Responsive UI Design  

---

# ✨ Highlights

- Modern financial dashboard
- Role-based access control
- Interactive analytics using Chart.js
- Professional PDF export
- Excel export using PhpSpreadsheet
- Clean & responsive UI using Bootstrap 5
- Scalable MVC structure using CodeIgniter 4

---

# 🔐 Role Access

## Admin
Can access:

- Dashboard
- Category Management
- Transaction Management
- User Management
- Financial Reports
- Export PDF
- Export Excel

## Owner
Can access:

- Dashboard
- Financial Reports
- Export PDF
- Export Excel

Restricted from:

- Category Management
- Transaction Management
- User Management

---

# 🧰 Technologies Used

- PHP 8.2
- CodeIgniter 4
- PostgreSQL
- Bootstrap 5
- Chart.js
- DomPDF
- PhpSpreadsheet

---

# ⚙️ Installation Guide

## 1. Clone Repository

```bash
git clone https://github.com/mfian16/finance-system.git
cd finance-system
```

---

## 2. Install Dependencies

```bash
composer install
```

---

## 3. Setup Environment File

Copy:

```bash
cp .env.example .env
```

Or manually rename:

```text
.env.example → .env
```

---

## 4. Configure Database

Create PostgreSQL database:

```text
finance_system
```

Edit `.env`:

```env
database.default.hostname = localhost
database.default.database = finance_system
database.default.username = postgres
database.default.password = your_password
database.default.DBDriver = Postgre
database.default.port = 5432
```

---

## 5. Run Migration

```bash
php spark migrate
```

---

## 6. Run Seeder

```bash
php spark db:seed DatabaseSeeder
```

---

## 7. Run Application

```bash
php spark serve
```

Open browser:

```text
http://localhost:8080
```

---

# 🔑 Demo Account

## Admin

```text
Email    : admin@gmail.com
Password : password
```

## Owner

```text
Email    : owner@gmail.com
Password : password
```

---

# 🌐 System Features

| Feature | Description |
|--------|-------------|
| Dashboard Analytics | Financial monitoring dashboard |
| Category Management | Manage transaction categories |
| Transaction Management | Manage income & expenses |
| User Management | Manage system users |
| Financial Reports | Filter reports by date |
| Export PDF | Export financial reports as PDF |
| Export Excel | Export financial reports as Excel |
| Search System | Search data easily |
| Pagination | Better data navigation |

---

# 📂 Project Structure

```text
finance-system/
│
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Models/
│   ├── Views/
│
├── public/
│   ├── css/
│   ├── js/
│   └── screenshots/
│
├── writable/
├── tests/
├── .env.example
├── composer.json
└── README.md
```

---

# 🧠 System Workflow

1. Admin logs into the system
2. Admin manages categories
3. Admin records income and expenses
4. Dashboard displays analytics
5. Owner monitors financial reports
6. Reports can be exported to PDF & Excel

---

# 📸 Screenshots

## Login Page

![Login](public/screenshots/login.png)

---

## Dashboard (Admin)

![Dashboard Admin](public/screenshots/admin-dashboard1.png)

---

## Dashboard (Owner)

![Dashboard Owner](public/screenshots/owner-dashboard1.png)

---

## Category Management

![Category](public/screenshots/categories.png)

---

## Transaction Management

![Transaction](public/screenshots/transactions1.png)
![Transaction](public/screenshots/transaction2.png)

---

## User Management

![User](public/screenshots/users.png)

---

## Financial Reports

![Reports](public/screenshots/reports1.png)
![Reports](public/screenshots/reports2.png)

---

## Export PDF

![PDF](public/screenshots/export-pdf.png)

---

## Export Excel

![Excel](public/screenshots/export-excel.png)

---

# 🧩 Use Case Diagram

![Use Case](public/screenshots/use-case-diagram.png)

---

# 🗄️ Entity Relationship Diagram (ERD)

![ERD](public/screenshots/erd.png)

---

# 👨‍💻 Author

**Muhammad Fiqih Irfiansyah**

Junior Web Developer Enthusiast

GitHub:  
https://github.com/mfian16
