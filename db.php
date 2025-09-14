<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "university_db";

// เชื่อมต่อ MySQL โดยยังไม่เลือก database
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// สร้าง Database ถ้ายังไม่มี
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn->query($sql) === TRUE) {
    // echo "Database checked/created successfully<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// เลือก Database
$conn->select_db($dbname);

// สร้างตารางถ้ายังไม่มี
$tables = [];

// ตาราง Teacher
$tables[] = "CREATE TABLE IF NOT EXISTS Teacher (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    email VARCHAR(100),
    phone VARCHAR(20),
    department VARCHAR(100)
)";

// ตาราง Student
$tables[] = "CREATE TABLE IF NOT EXISTS Student (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    birth DATE,
    email VARCHAR(100),
    phone VARCHAR(20),
    address VARCHAR(255),
    teacher_id INT,
    FOREIGN KEY (teacher_id) REFERENCES Teacher(teacher_id)
)";

// ตาราง Subject
$tables[] = "CREATE TABLE IF NOT EXISTS Subject (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100),
    credits INT,
    teacher_id INT,
    FOREIGN KEY (teacher_id) REFERENCES Teacher(teacher_id)
)";

// ตาราง Registration
$tables[] = "CREATE TABLE IF NOT EXISTS Registration (
    registration_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject_id INT,
    semester VARCHAR(20),
    year INT,
    FOREIGN KEY (student_id) REFERENCES Student(student_id),
    FOREIGN KEY (subject_id) REFERENCES Subject(subject_id)
)";

// รันสร้างทุกตาราง
foreach ($tables as $sql) {
    if ($conn->query($sql) !== TRUE) {
        die("Error creating table: " . $conn->error);
    }
}

// echo "All tables checked/created successfully";
?>
