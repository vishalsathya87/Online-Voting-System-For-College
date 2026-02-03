# 🗳️ Online Voting System

A secure, web-based electronic voting solution built with PHP and MySQL. This system automates the election process, ensuring a "One-Person-One-Vote" policy and providing instant, transparent results.

## 🚀 Features

* **Secure Authentication:** User login and registration system.
* **Role-Based Access:** Distinct panels for Voters and Candidates.
* **Smart Voting Logic:** Includes a security check to prevent users from voting more than once.
* **Real-Time Dashboard:** Voters can view active candidates and their status.
* **Instant Results:** Automated result calculation displaying the winner and vote counts.
* **Responsive Design:** Mobile-friendly interface using Bootstrap.

## 🛠️ Tech Stack

* **Frontend:** HTML5, CSS3, Bootstrap 4
* **Backend:** PHP
* **Database:** MySQL
* **Server:** Apache (via XAMPP)

## ⚙️ Installation Guide

Follow these steps to run the project locally on your machine.

### Prerequisites
* Install [XAMPP](https://www.apachefriends.org/) (or WAMP).

### Step 1: Clone the Repository
1.  Download this repository or clone it using Git:
    ```bash
    git clone [https://github.com/](https://github.com/)[YOUR-USERNAME]/[REPO-NAME].git
    ```
2.  Move the project folder to your XAMPP `htdocs` directory:
    * `C:\xampp\htdocs\voting`

### Step 2: Setup the Database
1.  Open XAMPP Control Panel and start **Apache** and **MySQL**.
2.  Go to `http://localhost/phpmyadmin` in your browser.
3.  Create a new database named **`votingsystem`**.
4.  Click on the database, go to the **SQL** tab, and run the following code to create the table:

    ```sql
    CREATE TABLE userdata (
        id int(11) NOT NULL AUTO_INCREMENT,
        username varchar(100) NOT NULL,
        mobile varchar(20) NOT NULL,
        password varchar(100) NOT NULL,
        photo varchar(100) NOT NULL,
        standard enum('candidate','voter') NOT NULL,
        status int(11) NOT NULL,
        votes int(11) NOT NULL,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ```

### Step 3: Run the Project
1.  Open your browser and visit:
    ```
    http://localhost/voting
    ```
2.  Register a new user (upload a photo) and log in to test the voting process.

## 📂 Project Structure

* `actions/` - Handles backend logic (login, register, voting).
* `partials/` - Contains the Dashboard and Results pages.
* `img/` or `uploads/` - Stores candidate and user images.
* `index.php` - The main login page.

## 📜 License & Credits

* Developed by s.vishal for my college.
* Base logic adapted from open-source educational resources.
