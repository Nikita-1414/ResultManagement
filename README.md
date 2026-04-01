
# 🎓 University Result Management System

A comprehensive web-based result management system for educational institutions, enabling students to view their academic results, download transcripts, and manage class-wise performance tracking.

**Originally created as:** Assignment II — Web Technologies (CIE-356T)  
**Institution:** Maharaja Agrasen Institute of Technology (MAIT), Delhi  
**Class:** 6AIML-VIII ABC

---

## 📋 Table of Contents
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Project Structure](#-file-structure)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Usage](#-usage)
- [Demo Credentials](#-login-credentials-demo)
- [Security](#-security-measures)
- [Troubleshooting](#-troubleshooting)
- [License](#-license)

---

## ✨ Features

| Feature                          | Status |
|----------------------------------|--------|
| 🔐 Student Login & Authentication | ✅     |
| 📊 Individual Result Viewing      | ✅     |
| 📅 Semester-wise Filtering        | ✅     |
| 📥 Result PDF Download            | ✅     |
| 👥 Class Results View             | ✅     |
| 📊 Excel Export (PhpSpreadsheet)  | ✅     |
| 📤 Admin PDF Upload & Parsing     | ✅     |
| 🛡️ SQL Injection Prevention       | ✅     |
| 🔒 Password Hashing               | ✅     |
| 🎭 Privacy Control (Name Blur)    | ✅     |
| 📱 Session Management             | ✅     |

---

## 💻 Tech Stack

- **Backend:** PHP 7.4+
- **Database:** MySQL/MariaDB
- **Frontend:** HTML5, CSS3
- **Libraries:**
  - PHPOffice/PhpSpreadsheet (Excel export)
  - Smalot/PdfParser (PDF parsing)
- **Server:** Apache (via XAMPP)
- **Authentication:** Session-based with bcrypt hashing

---

## 📁 File Structure

```
ResultManagement/
├── db.php                 → Database connection configuration
├── schema.sql             → MySQL database schema & sample data
├── login.php              → Student login authentication page
├── result.php             → Individual student result view
├── download_result.php    → PDF result download handler
├── class_results.php      → Class results & Excel export
├── upload.php             → Admin PDF upload & processing
├── logout.php             → Session termination
└── README.md              → This documentation
```

---

## ⚙️ Installation

### Prerequisites
- XAMPP or Apache/PHP/MySQL stack
- Composer (for PHP dependencies)
- Modern web browser

### Step 1: Install XAMPP
Download and install from: https://www.apachefriends.org
- Start **Apache** and **MySQL** services

### Step 2: Clone/Place Project
```bash
# Clone this repository or place folder in htdocs
git clone https://github.com/YourUsername/ResultManagement.git C:/xampp/htdocs/ResultManagement
```

### Step 3: Set Up Database
1. Go to: `http://localhost/phpmyadmin`
2. Click on the **"SQL"** tab
3. Copy & paste the entire content of `schema.sql`
4. Click **Execute**
5. ✅ Database and sample data are ready!

### Step 4: Install Dependencies (Optional but recommended)
```bash
cd C:/xampp/htdocs/ResultManagement
composer install
```

Or install individually:
```bash
composer require phpoffice/phpspreadsheet
composer require smalot/pdfparser
```

> No Composer? Download from: https://getcomposer.org/download/

### Step 5: Access the Application
Open in your browser:
```
http://localhost/ResultManagement/login.php
```

---

## 🔧 Configuration

### Database Configuration (db.php)
Update the database credentials if needed:
```php
$host = "127.0.0.1";      // MySQL host
$user = "root";            // MySQL username
$pass = "";                // MySQL password
$dbname = "resultmanagement"; // Database name
$port = 3307;             // MySQL port (XAMPP default)
```

### For Production Deployments
1. Change default MySQL password
2. Use environment variables for sensitive data
3. Enable HTTPS
4. Implement additional access controls
5. Update file upload paths to secure locations

---

## 🔑 Login Credentials (Demo)

| Student ID | Password | Class     |
|------------|----------|-----------|
| STU001     | pass123  | 6AIML-A   |
| STU002     | pass123  | 6AIML-A   |
| STU003     | pass123  | 6AIML-B   |
| STU004     | pass123  | 6AIML-B   |

> **⚠️ Change these credentials immediately in production!**

---

## 📖 Usage

### For Students
1. **Login** with your Student ID and password
2. **View Results** - See individual semester results
3. **Filter by Semester** - Navigate between semesters
4. **Download PDF** - Export results as PDF transcript
5. **View Class Results** - See class-wise standings (anonymized)
6. **Export Excel** - Download full class data in spreadsheet format
7. **Logout** - Safely exit the application

### For Administrators
- Upload student result PDFs in bulk
- System parses and stores data automatically
- Manage database directly through admin functions

---

## 🔒 Security Measures

✅ **SQL Injection Prevention**
- Prepared statements used in all queries

✅ **Password Security**
- Bcrypt hashing with `password_hash()`
- Verification with `password_verify()`

✅ **Session Security**
- Session-based authentication
- Automatic session validation on each page

✅ **File Security**
- Upload type validation (PDF only)
- File size restrictions
- Secure storage outside web root (recommended)

✅ **Data Privacy**
- Students see full names only for their own results
- Other students' names are blurred/anonymized
- Class-level access restrictions enforced

✅ **Input Validation**
- Server-side validation on all inputs
- HTML entity encoding for output

---

## 🐛 Troubleshooting

### Database Connection Error
```
❌ Database connection failed
```
**Solution:**
- Verify MySQL is running
- Check credentials in `db.php`
- Ensure port number is correct (default 3307 for XAMPP)

### Composer Dependencies Not Found
```
Fatal error: Class not found: PHPExcel
```
**Solution:**
```bash
composer install
# or individually:
composer require phpoffice/phpspreadsheet
```

### File Upload Issues
- Ensure `upload` folder exists and is writable
- Check PHP `upload_max_filesize` setting in `php.ini`
- Verify file permissions: `chmod 755 upload/`

### Session Issues
- Clear browser cookies and cache
- Verify PHP session storage directory is writable
- Check PHP `session.save_path` configuration

### Port Conflicts
If port 3307 is in use:
1. Change `$port` in `db.php`
2. Update XAMPP MySQL configuration
3. Restart services

---

## 📝 License

This project is provided as-is for educational purposes. Feel free to modify and distribute as needed.

---

## 👤 Author

Created for Web Technologies Course (CIE-356T)  
Maharaja Agrasen Institute of Technology, Delhi

---

## 🤝 Contributing

This is an educational project. For improvements or bug fixes, feel free to:
1. Fork the repository
2. Create a feature branch
3. Submit a pull request

---

## 📧 Support

For issues, questions, or suggestions, please open an issue in the repository.

---

**Last Updated:** April 2026  
**Version:** 1.0.0

