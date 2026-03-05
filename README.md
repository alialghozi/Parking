# 🚗 Parking Management System

<p align="center">
  <img src="https://img.shields.io/badge/Language-PHP-blue?style=for-the-badge&logo=php">
  <img src="https://img.shields.io/badge/Database-MySQL-orange?style=for-the-badge&logo=mysql">
  <img src="https://img.shields.io/badge/Frontend-HTML5-red?style=for-the-badge&logo=html5">
  <img src="https://img.shields.io/badge/Style-CSS3-blue?style=for-the-badge&logo=css3">
  <img src="https://img.shields.io/badge/Script-JavaScript-yellow?style=for-the-badge&logo=javascript">
</p>

<p align="center">
A web-based system designed to manage parking spaces, vehicle entries, and user bookings efficiently.
</p>

---

# ⭐ Overview

The **Parking Management System** helps manage parking facilities by allowing users to:

- View available parking areas
- Check available slots
- Book parking spaces
- Register as users or employees
- Manage vehicle entry and exit

This system simplifies **parking management operations** and provides better organization for parking facilities.

---

# 🚀 Features

## 👤 User Features
- User registration and login
- View available parking areas
- Check available parking slots
- Book a parking slot
- Manage personal booking information

## 👨‍💼 Employee Features
- Register as employee
- Manage parking operations
- Monitor vehicle entry and exit
- Update parking slot availability

## 🛠 Admin Features
- Manage parking areas
- Monitor parking usage
- Manage users and employees
- View system activity

---

# 🧠 System Architecture

```
Client (Browser)
        │
        ▼
Frontend
HTML / CSS / JavaScript
        │
        ▼
Backend
PHP
        │
        ▼
Database
MySQL
```

The system uses **PHP backend logic** to manage parking operations and stores all data inside a **MySQL database**.

---

# 📂 Project Structure

```
parking_management_system/
│
├── index.php
├── login.php
├── register.php
│
├── parking_areas.php
├── parking_slots.php
├── booking.php
│
├── employee_dashboard.php
├── admin_dashboard.php
│
├── manage_slots.php
├── manage_users.php
│
├── connection.php
│
├── css/
├── images/
│
└── parking_db.sql
```

---

# ⚙️ Installation Guide

## 1️⃣ Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/parking_management_system.git
```

---

## 2️⃣ Setup Database

Open **phpMyAdmin** and create a database:

```
parking_management
```

Import the SQL file:

```
parking_db.sql
```

---

## 3️⃣ Configure Database Connection

Open:

```
connection.php
```

Update database credentials:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "parking_management";
```

---

## 4️⃣ Run the System

Move the project folder to:

```
xampp/htdocs/
```

Start:

- Apache
- MySQL

Open in browser:

```
http://localhost/parking_management_system
```

---

# 📊 Database Tables

| Table | Description |
|------|-------------|
| users | stores user accounts |
| employees | employee information |
| parking_areas | parking locations |
| parking_slots | available slots |
| bookings | slot reservations |
| vehicles | vehicle records |

---

# 🔐 Security

- Session-based authentication
- Role-based access control
- Input validation
- Protected admin pages

---

# 🧩 Future Improvements

- Automatic parking slot detection
- Online payment integration
- QR code parking tickets
- Mobile application integration
- Real-time parking availability
- Smart parking analytics

---

# 👨‍💻 Author

**Ali Alghozi**  
Computer Science Student  

---

# ⭐ Support

If you found this project helpful:

```
⭐ Star this repository
```

---
