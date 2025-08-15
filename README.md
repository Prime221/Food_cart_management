# Food Cart Management Project

## 📌 Overview
This is a **web-based food ordering system** built with **PHP, JavaScript, HTML, and CSS**.  
It allows users to register, log in, browse a digital food menu with images, and place orders online.  
The system provides a simple digital solution for restaurant or cafeteria management.

## ✨ Features
- User registration and login
- Digital menu with food images
- Place and manage food orders
- Responsive design with CSS
- Database connectivity via PHP (`config.php`)

## 🛠️ Technologies Used
- **Frontend:** HTML, CSS, JavaScript  
- **Backend:** PHP  
- **Database:** MySQL  

## 📂 Project Structure
```
sadproject1/
│-- about.php
│-- index.php
│-- login.php
│-- logout.php
│-- register.php
│-- order.php
│-- order_menu.php
│-- config.php
│-- setup.php
│-- app.js
│-- style.css
│-- images/ (food and logo images)
```

## 🚀 Installation & Setup
Follow these steps to run the project locally:

1. Install [XAMPP](https://www.apachefriends.org/) or any PHP server with MySQL.  
2. Copy the **sadproject1** folder into the `htdocs` directory of XAMPP.  
   - Example path: `C:/xampp/htdocs/sadproject1`
3. Start **Apache** and **MySQL** from the XAMPP control panel.  
4. Open **phpMyAdmin** (http://localhost/phpmyadmin) and create a new database.  
5. Import the SQL file (if provided) to set up the database.  
6. Open the `config.php` file and update the database credentials (DB name, user, password).  
7. Open a browser and visit:  
   ```
   http://localhost/sadproject1/
   ```

## 📸 Screenshots
- **Homepage / Menu Preview**  
  ![Menu](images/mainmenu.jpg)

- **Login Page**  
  ![Login](images/logo.png)

- **Sample Food Item**  
  ![Food Item](images/ChickenChowMein.jpg)

## 📜 License
This project is created for **educational purposes**. Free to modify and use.
