# Courses Management System - Laravel

A simple **Courses Management System** built using **Laravel**.
This project allows administrators and instructors to manage courses and enables students to browse and enroll in available courses.

The system demonstrates how to build a basic **Learning Management System (LMS)** using Laravel and modern web development practices.

---

## 📌 Features

* User Authentication (Login / Register)
* Course Management (Create, Update, Delete)
* Student Enrollment
* Admin Dashboard
* Course Listing Page
* Responsive Design
* Laravel MVC Architecture

---

## 🛠️ Technologies Used

* **Laravel**
* **PHP**
* **MySQL**
* **Blade Template Engine**
* **HTML5**
* **CSS3**
* **Bootstrap**
* **JavaScript**

---

## 📂 Project Structure

```
courses-management-laravel
│
├── app/                # Application logic (Models, Controllers)
├── bootstrap/          # Framework bootstrap files
├── config/             # Configuration files
├── database/           # Migrations & Seeders
├── public/             # Public assets
├── resources/          # Blade views & frontend files
├── routes/             # Web and API routes
├── storage/            # Logs and compiled files
└── tests/              # Application tests
```

---

## ⚙️ Installation

Follow these steps to run the project locally.

### 1️⃣ Clone the repository

```
git clone https://github.com/ahmedabulkher7-lab/courses-management-laravel.git
```

### 2️⃣ Navigate to the project directory

```
cd courses-management-laravel
```

### 3️⃣ Install dependencies

```
composer install
```

### 4️⃣ Create environment file

```
cp .env.example .env
```

### 5️⃣ Generate application key

```
php artisan key:generate
```

### 6️⃣ Configure database

Open the `.env` file and update your database settings:

```
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 7️⃣ Run migrations

```
php artisan migrate
```

### 8️⃣ Run the application

```
php artisan serve
```

Then open in your browser:

```
http://127.0.0.1:8000
```

---

## 📸 Screenshots

You can add screenshots here:

* Home Page
* Courses List
* Course Details
* Admin Dashboard

---

## 👨‍💻 Author

Ahmed Abulkher

GitHub:
https://github.com/ahmedabulkher7-lab

---

## 📄 License

This project is open-source and available for learning purposes.
