# 🔐 Password Reset System

A secure **Password Reset System** built using core PHP and MySQL.
This project implements a complete **forgot password flow with token-based authentication**, ensuring safe password recovery.

---

## 🚀 Features

* Forgot Password functionality
* Secure token generation using `random_bytes()`
* Token expiration (1 hour validity)
* Reset password via unique link
* Password hashing using `password_hash()`
* SQL Injection prevention using prepared statements

---

## 🛠️ Tech Stack

* PHP (Core PHP)
* MySQL
* HTML

---

## 📂 Project Structure

```
password-reset/
│── config.php
│── forgot-password.php
│── send-reset.php
│── reset-password.php
│── update-password.php
│── database.sql
```

---

## ⚙️ Installation & Setup

1. Clone the repository:

```
git clone https://github.com/yogeshkumarsaini/password-reset.git
```

2. Import the database:

* Open phpMyAdmin
* Create a database (e.g., `test`)
* Import `database.sql`

3. Configure database:

* Open `config.php`
* Update DB credentials:

```
$conn = new mysqli("localhost", "root", "", "test");
```

4. Run the project:

```
http://localhost/password-reset/forgot-password.php
```

---

## 🔄 How It Works

1. User enters email in **Forgot Password form**
2. System generates a secure token
3. Token is stored in database with expiry time
4. Reset link is generated and sent (simulated)
5. User clicks the link and sets a new password
6. Password is updated and token is invalidated

---

## 🔐 Security Practices

* Passwords are hashed using `BCRYPT`
* Tokens generated using cryptographically secure methods
* Token expiration prevents misuse
* Prepared statements protect against SQL Injection

---

## 📈 Future Improvements

* Email integration using SMTP (PHPMailer)
* Add OTP verification
* UI enhancement with Bootstrap
* REST API version
* Laravel implementation

---

## 📌 Use Cases

* Authentication systems
* Login/Register applications
* Production-ready security module

