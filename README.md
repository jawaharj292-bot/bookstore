# 📚 Bookstore Management System

A full-stack online bookstore web application developed using PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap.

## 📖 About the Project

This project is an online bookstore that allows users to browse books, search and filter products, add books to a shopping cart, and place orders.

The system also includes an admin panel for managing books, categories, orders, discounts, and new arrivals.

## ✨ Features

### 👤 User Features

- User registration and login
- Browse available books
- Search books
- Filter books by category
- Sort books
- View book details
- Add books to cart
- Update cart quantity
- Checkout and place orders
- View order information
- Change password

### 🔐 Admin Features

- Admin login
- Admin dashboard
- Add books
- Edit books
- Delete books
- Manage categories
- Manage orders
- Update order status
- Manage new arrivals
- Manage discounts
- Backup database
- Admin authentication

## 🛠️ Technologies Used

### Frontend
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- Bootstrap Icons

### Backend
- PHP 8+
- MySQL

### Development Tools
- Visual Studio Code
- XAMPP
- Git
- GitHub

## 🗄️ Database

The project uses **MySQL** as the database.

The database structure and required tables are provided in:

`database_setup.sql`

## ⚙️ Installation

### 1. Install XAMPP

Install XAMPP and start:

- Apache
- MySQL

### 2. Clone the Repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL 

3. Move the Project
Place the project folder inside:
C:\xampp\htdocs\
For example:
C:\xampp\htdocs\myproject\
4. Create the Database
Open phpMyAdmin:
http://localhost/phpmyadmin
Create the required database.
Then import:
database_setup.sql
5. Configure Database Connection
Open:
config.php
Make sure the database name, username, password, and host match your local MySQL configuration.
6. Run the Application
Open your browser and visit:
http://localhost/myproject/
The bookstore application should now be running.
📁 Project Structure
myproject/
│
├── admin.php
├── admin-login.php
├── admin-orders.php
├── admin-new-arrivals.php
├── add-book.php
├── add-to-cart.php
├── book-details.php
├── booklist.php
├── cart.php
├── categories.php
├── checkout.php
├── config.php
├── create-admin.php
├── database_setup.sql
├── delete-book.php
├── delete.php
├── login.php
├── logout.php
├── register.php
├── shop.php
│
├── Images
│
├── README.md
└── ...
🎯 Project Objectives
The main objectives of this project are:
Develop a functional online bookstore
Implement CRUD operations using PHP and MySQL
Create a user-friendly shopping interface
Implement user authentication
Develop an admin management system
Implement shopping cart functionality
Manage books and orders using a database
Practice full-stack web development
🔄 Main Workflow
User
  │
  ▼
Register / Login
  │
  ▼
Browse Books
  │
  ├── Search
  ├── Filter
  └── View Details
  │
  ▼
Add to Cart
  │
  ▼
Checkout
  │
  ▼
Place Order
  │
  ▼
Order Management
🔐 Security
The project includes basic security practices such as:
User authentication
Admin authentication
Password hashing
Session-based authentication
Prepared SQL statements for database operations
🚀 Future Improvements
Possible future improvements include:
Online payment integration
Wishlist functionality
Book reviews and ratings
Email order notifications
Advanced search
User order history
Improved security
Responsive design improvements
👨‍💻 Developer
Jawahar
B.Sc. Computer Science Graduate
⭐ Project
This project was developed as a practical full-stack web development project using PHP and MySQL.
If you find this project useful, consider giving the repository a ⭐ on GitHub.

