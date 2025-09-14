<?php
session_start();
include 'db.php';

$role = $_SESSION['role'] ?? 'guest'; // กันกรณีไม่มี session

$sql = "SELECT r.registration_id, s.first_name AS student_first, s.last_name AS student_last, 
               sub.subject_name, r.semester, r.year
        FROM Registration r
        LEFT JOIN Student s ON r.student_id = s.student_id
        LEFT JOIN Subject sub ON r.subject_id = sub.subject_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายการลงทะเบียนเรียน</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin: 20px 0;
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
        .actions-disabled {
            color: #bbb;
            font-style: italic;
        }
    </style>
</head>
<body>

<h2>🗳️ รายการลงทะเบียนเรียนทั้งหมด</h2>

<table>
    <tr>
        <th>ID</th>
        <th>นักศึกษา</th>
        <th>วิชา</th>
        <th>เทอม</th>
        <th>ปี</th>
        <?php if ($role !== 'student'): ?>
            <th>จัดการ</th>
        <?php endif; ?>
    </tr>

<?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['registration_id'] ?></td>
        <td><?= $row['student_first'] . ' ' . $row['student_last'] ?></td>
        <td><?= $row['subject_name'] ?></td>
        <td><?= $row['semester'] ?></td>
        <td><?= $row['year'] ?></td>
        <?php if ($role !== 'student'): ?>
            <td>
                <a href="edit_registration.php?id=<?= $row['registration_id'] ?>" class="button edit">แก้ไข</a>
                <a href="delete_registration.php?id=<?= $row['registration_id'] ?>" class="button delete"
                   onclick="return confirm('ยืนยันการลบการลงทะเบียน ID <?= $row['registration_id'] ?>?')">ลบ</a>
            </td>
        <?php endif; ?>
    </tr>
<?php endwhile; ?>
</table>

<br><br>
<div style='display: flex; justify-content: center;'>
    <button class="button back" onclick="history.back()" style='margin-right: 50px;'>ย้อนกลับ</button>
    <?php if ($role !== 'student'): ?>
        <button class="button add" onclick="window.location.href='add_registration.php'">เพิ่มการลงทะเบียนใหม่</button>
    <?php endif; ?>
</div>

</body>
</html>
