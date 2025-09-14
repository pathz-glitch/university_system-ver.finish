<?php
$servername = "localhost";
$username = "root";   // ค่า default ของ XAMPP
$password = "";       // ถ้า MySQL ตั้งรหัสผ่านไว้ ให้ใส่ตรงนี้
$dbname = "university_db";

// สร้าง connection
$conn = new mysqli($servername, $username, $password);

// ตรวจสอบ connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// สร้าง database ถ้ายังไม่มี
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database '$dbname' created or already exists.<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// ใช้ database
$conn->select_db($dbname);

/* ---------------- สร้างตาราง users ---------------- */
$sql = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','teacher','student') NOT NULL
)";
$conn->query($sql);

/* ---------------- สร้างตาราง Teacher ---------------- */
$sql = "CREATE TABLE IF NOT EXISTS Teacher (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    email VARCHAR(100),
    phone VARCHAR(20),
    department VARCHAR(100)
)";
$conn->query($sql);

/* ---------------- สร้างตาราง Student ---------------- */
$sql = "CREATE TABLE IF NOT EXISTS Student (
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
$conn->query($sql);

/* ---------------- สร้างตาราง Subject ---------------- */
$sql = "CREATE TABLE IF NOT EXISTS Subject (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100),
    credits INT,
    teacher_id INT,
    FOREIGN KEY (teacher_id) REFERENCES Teacher(teacher_id)
)";
$conn->query($sql);

/* ---------------- สร้างตาราง Registration ---------------- */
$sql = "CREATE TABLE IF NOT EXISTS Registration (
    registration_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject_id INT,
    semester VARCHAR(20),
    year INT,
    FOREIGN KEY (student_id) REFERENCES Student(student_id),
    FOREIGN KEY (subject_id) REFERENCES Subject(subject_id)
)";
$conn->query($sql);

/* ---------------- Insert users เริ่มต้น ---------------- */
$sql = "INSERT IGNORE INTO users (user_id, username, password, role) VALUES
(1, 'admin', 'admin123', 'admin'),
(2, 'teacher01', 'teach123', 'teacher'),
(3, 'student01', 'stud123', 'student')";
$conn->query($sql);

echo "All tables created and default data inserted.<br>";

$conn->close();
?>
