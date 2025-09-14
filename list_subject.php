<?php 
session_start();
include 'db.php';

$sql = "SELECT sub.subject_id, sub.subject_name, sub.credits, 
               t.first_name AS teacher_first, t.last_name AS teacher_last
        FROM Subject sub
        LEFT JOIN Teacher t ON sub.teacher_id = t.teacher_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายวิชาที่เปิดสอน</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        h1, h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        /* ปุ่มทั้งหมด */
        a.button, button.button {
            padding: 8px 14px;
            margin: 3px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
            display: inline-block;
            transition: all 0.2s;
        }
        /* สีตามฟังก์ชัน */
        a.edit, button.edit {
            background: #2196F3;
        }
        a.delete, button.delete {
            background: #f44336;
        }
        a.add, button.add {
            background: #4CAF50;
        }
        a.back, button.back {
            background: #777;
        }
        /* เอฟเฟกต์ hover */
        a.button:hover, button.button:hover {
            opacity: 0.85;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<h2 style="text-align: center; 
           background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
           color: white; padding: 20px; 
           border-radius: 12px; 
           box-shadow: 0 4px 20px rgba(0,0,0,0.1); 
           margin: 20px 0;">📖 รายวิชาที่เปิดสอน</h2>

<table>
    <tr>
        <th>ID</th>
        <th>ชื่อวิชา</th>
        <th>หน่วยกิต</th>
        <th>อาจารย์ผู้สอน</th>
        <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'teacher'): ?>
            <th>จัดการ</th>
        <?php endif; ?>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['subject_id'] ?></td>
            <td><?= $row['subject_name'] ?></td>
            <td><?= $row['credits'] ?></td>
            <td><?= $row['teacher_first'] ?> <?= $row['teacher_last'] ?></td>
            <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'teacher'): ?>
                <td>
                    <a class="button edit" href="edit_subject.php?id=<?= $row['subject_id'] ?>">แก้ไข</a>
                    <a class="button delete" href="delete_subject.php?id=<?= $row['subject_id'] ?>" 
                       onclick="return confirm('ยืนยันการลบรายวิชา ID <?= $row['subject_id'] ?>?')">ลบ</a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endwhile; ?>
</table>

<br>
<div style="display: flex; justify-content: center;"> 
    <button class="button back" onclick="history.back()" style="margin-right: 50px;">ย้อนกลับ</button> 
    <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'teacher'): ?>
        <button class="button add" onclick="window.location.href='add_subject.php'">เพิ่มรายวิชาใหม่</button> 
    <?php endif; ?>
</div>

</body>
</html>
