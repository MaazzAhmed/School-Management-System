# 🎓 School Management System (Laravel)

A complete **School Management System** built with Laravel, featuring multiple user roles and powerful modules to automate academic and administrative tasks.

---

## 🚀 Features

### 🔑 User Roles
1. **Super Admin**
   - View total schools and total admins
   - Create multiple schools
   - Create and assign Admins to schools

2. **Admin**
   - Manage Students (add, edit, delete)
   - Manage Faculty and Employees
   - Manage Classes (faculty/session-wise)
   - Create Subjects with class & faculty
   - Create Timetables (class, teacher, venue, schedule)
   - Create Exam Schedules (Mid, Final with class, subject, date, venue)
   - Manage Expenses
   - Manage Library (add, borrow books)
   - Manage Dress Code for all roles
   - Manage Notice Board, Reports, and Holidays

3. **Faculty**
   - View/Download ID card
   - Assignments (add/view class & subject wise)
   - Attendance (mark, edit by date/class)
   - Create Mark Sheets
   - View Notice Board, Reports, and Dress Code

4. **Student**
   - View/Download ID card
   - View Exam Schedule
   - View Fee Vouchers
   - View Assignments
   - View Dress Code
   - View Notice Board & Reports
   - View Borrowed Books

5. **Employee**
   - Limited role (future scope: payroll/attendance)

---

## 🛠️ Tech Stack
- **Framework:** Laravel
- **Database:** MySQL
- **Frontend:** Blade Templates, Bootstrap
- **Authentication:** Laravel Breeze/Auth

---

## 🔑 Demo Accounts

Use the following credentials to login:

- **Super Admin**  
  `Email: superadmin@gmail.com`  
  `Password: 12345678`

- **Admin**  
  `Email: admin@gmail.com`  
  `Password: 12345678`

- **Student**  
  `Email: student@gmail.com`  
  `Password: 12345678`

- **Faculty**  
  `Email: faculty@gmail.com`  
  `Password: 12345678`

- **Employee**  
  `Email: employee@gmail.com`  
  `Password: 12345678`

---

## 📂 Installation Guide

1. Clone the repository:
   ```bash
   git clone https://github.com/MaazzAhmed/School-Management-System.git
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install
   npm run dev
   ```

3. Configure environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Setup database:
   ```bash
   php artisan migrate --seed
   ```

5. Run server:
   ```bash
   php artisan serve
   ```

6. Open in browser:  
   ```
   http://127.0.0.1:8000
   ```

---

## 📌 Screenshots (Optional)
_Add screenshots of dashboards for better visualization._

---

## 🏆 Project Highlights
✔️ Multi-role authentication  
✔️ School-level segregation (per Admin)  
✔️ Complete academic & administrative workflow  
✔️ Clean and scalable Laravel codebase  

---

## 📧 Contact
For any queries or collaboration, reach out at: **your-email@example.com**
