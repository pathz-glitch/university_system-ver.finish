<?php
session_start();
if ($_SESSION['role'] == 'student') {
    die("คุณไม่มีสิทธิ์เข้าถึงหน้านี้");
}

include 'db.php';

// ตรวจสอบว่ามี id วิชาหรือไม่
if (!isset($_GET['id'])) {
    header('Location: list_subject.php');
    exit();
}

$id = intval($_GET['id']);

// ถ้าผู้ใช้กดยืนยันการลบ (method = POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('DELETE FROM Subject WHERE subject_id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();

    header('Location: list_subject.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ยืนยันการลบวิชา</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff3f3;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #d32f2f;
        }
        .confirm-box {
            max-width: 400px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        button {
            padding: 10px 16px;
            margin: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .delete-btn {
            background: #f44336;
            color: white;
        }
        .cancel-btn {
            background: #9e9e9e;
            color: white;
        }
    </style>
</head>
<body>

<h1>⚠️ ยืนยันการลบรายวิชา</h1>
<div class="confirm-box">
    <p>คุณแน่ใจหรือไม่ว่าต้องการลบวิชานี้?</p>
    <form method="post">
        <button type="submit" class="delete-btn">ลบข้อมูล</button>
        <button type="button" onclick="window.location.href='list_subject.php'" class="cancel-btn">ยกเลิก</button>
    </form>
</div>

</body>
</html>
