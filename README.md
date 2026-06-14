\# 📋 Smart Attendance Portal (PHP + MySQL)



A web-based Smart Attendance Management System with role-based portals for \*\*Admin\*\*, \*\*Professors\*\*, and \*\*Students\*\* to manage and track attendance digitally.



\## ✨ Features



\- 🔐 Role-based Login (Admin / Professor / Student)

\- 📊 Admin Dashboard — manage users, oversee attendance records

\- 👨‍🏫 Professor Dashboard — mark/manage student attendance

\- 🧑‍🎓 Student Dashboard — view personal attendance reports

\- 📄 Attendance Report Generation

\- 🎨 Custom styled UI (CSS)



\## 🛠️ Tech Stack



\- \*\*Backend:\*\* PHP

\- \*\*Database:\*\* MySQL

\- \*\*Frontend:\*\* HTML, CSS

\- \*\*Server:\*\* XAMPP / Apache



\## 📁 Project Structure

smart-attendance-portal/



├── images/



├── admin\_dashboard.php



├── db.php



├── fix\_admin.php



├── index.php



├── login\_admin.php



├── login\_prof.php



├── login\_student.php



├── logout.php



├── prof\_dashboard.php



├── setup.php



├── student\_dashboard.php



├── student\_report.php



└── style.css



\## ⚙️ Setup Instructions



1\. Install \[XAMPP](https://www.apachefriends.org/)

2\. Clone this repo into `htdocs/`:

git clone https://github.com/yourusername/smart-attendance-portal.git

3\. Start Apache + MySQL in XAMPP Control Panel

4\. Open phpMyAdmin → Create database named `sms\_db`

5\. Run `setup.php` to initialize tables

6\. Open `http://localhost/smart-attendance-portal/` in browser



\## 🔑 Default DB Config (XAMPP)

\- Host: `localhost`

\- Username: `root`

\- Password: \*(empty)\*

\- Database: `sms\_db`



\## 👥 User Roles



| Role | Login Page | Dashboard |

|------|-----------|-----------|

| Admin | `login\_admin.php` | `admin\_dashboard.php` |

| Professor | `login\_prof.php` | `prof\_dashboard.php` |

| Student | `login\_student.php` | `student\_dashboard.php` |



\## 👨‍💻 Author



WASIK KHURSHID — CSE Student



\## 📄 License



MIT License

