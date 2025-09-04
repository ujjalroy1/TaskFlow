## TaskFlow

A simple Task Manager web application that allows users to manage their tasks with the ability to add, update, and delete tasks. The app also includes features marking tasks as complete, and managing tasks in a user-friendly interface.

This project is built with PHP and uses a MySQL database for data storage. The front-end is styled with Tailwind CSS, and user interactions are managed with PHP sessions.

## Features

### User Authentication:

Sign up, log in, and log out functionality.

Passwords are securely hashed using password_hash().

### Task Management:

Add, update, and delete tasks.

Mark tasks as completed.

User-Specific Data:

Tasks are tied to a user. Each user can only see and manage their own tasks.

### Responsive Design:

Fully responsive user interface built with Tailwind CSS.

Database Integration:

Uses MySQL to store user credentials and tasks.

## Tech Stack

### Frontend: HTML, Tailwind CSS

### Backend: PHP

### Database: MySQL

### Authentication: PHP Sessions
## Getting Started
### 1. Clone the Repository
git clone https://github.com/ujjalroy1/TaskFlow.git

### 2. Setup Database

CREATE DATABASE task_manager;

USE task_manager;

-- Create 'users' table

CREATE TABLE users (

    id INT AUTO_INCREMENT PRIMARY KEY,
    
    username VARCHAR(255) NOT NULL UNIQUE,
    
    email VARCHAR(255) NOT NULL UNIQUE,
    
    password VARCHAR(255) NOT NULL
    
);

-- Create 'tasks' table

CREATE TABLE tasks (

    id INT AUTO_INCREMENT PRIMARY KEY,
    
    task VARCHAR(255) NOT NULL,
    
    description TEXT NOT NULL,
    
    status ENUM('pending', 'completed') DEFAULT 'pending',
    
    user_id INT NOT NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    
);

### 3. Configure Database Connection
In the includes/db.php file, set your database credentials:

<?php


$host = 'localhost'; // or your DB host


$dbname = 'task_manager';


$username = 'root'; // your DB username


$password = ''; // your DB password



try {

    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
} catch (PDOException $e) {


    die("Connection failed: " . $e->getMessage());
    
}

?>
