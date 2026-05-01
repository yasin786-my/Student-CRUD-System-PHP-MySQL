# Student CRUD System (PHP & MySQL)

This is a fully functional **CRUD (Create, Read, Update, Delete)** application built using procedural PHP and MySQL. I developed this project from scratch to master the fundamentals of server-side logic and database management.

## 🛠️ Project Concept
The application allows a user to manage a student database. It handles:
1. **Connecting** to a MySQL server via PHP.
2. **Capturing** user input via HTML forms.
3. **Executing** SQL queries to perform database operations.
4. **Redirecting** the user based on the outcome of the logic.

## 📊 Database Schema

To run this project, create a database named `crud_db` in **phpMyAdmin**. Then, run the following SQL code to create the `users` table:
```sql
CREATE TABLE users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    PRIMARY KEY (id)
);
```

## ⚙️ How to Install & Configure

### 1. Local Environment
Make sure you have **XAMPP**, **MAMP**, or **WAMP** installed and running (Apache and MySQL must be active).

### 2. Connection Settings
This project uses hardcoded values for the database connection. Open your files and check this line:
```php
$con = mysqli_connect("localhost", "root", "YOUR_PASSWORD", "crud_db");
```
* **XAMPP**: Usually leave the password empty (`""`).
* **MAMP**: Usually set the password to `"root"`.

### 3. Run the Project
1. Place the project folder in your `htdocs` directory.
2. Open your browser and go to `http://localhost/your-folder-name/index.php`.

## 📂 File Description
| File | Purpose |
| :--- | :--- |
| **index.php** | The dashboard. Fetches and displays all students in a table. |
| **add.php** | Contains the HTML form and the INSERT logic for new records. |
| **edit.php** | Fetches a student by ID and performs the UPDATE query. |
| **delete.php** | Deletes a record based on the ID passed in the URL. |

## 🚀 Lessons Learned
* Understanding the flow between **HTML forms** and **PHP variables**.
* Using `while` loops to display data from `mysqli_fetch_array`.
* Managing data transitions using `GET` and `POST` methods.
* Building a responsive UI using the **Bootstrap 5** framework.

## 📜 License
Copyright (c) 2024

Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the "Software"), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.

---

### 📝 Note
This project was built for educational purposes to understand the "behind the scenes" of web development before moving on to more advanced frameworks.
