<head>
    <meta charset="UTF-8">
    <title>รายชื่อนักศึกษา</title>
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
<?php
include 'db.php';

$sql = "SELECT s.student_id, s.first_name, s.last_name, s.email, t.first_name AS teacher_first, t.last_name AS teacher_last
        FROM Student s
        LEFT JOIN Teacher t ON s.teacher_id = t.teacher_id";
$result = $conn->query($sql);

echo "<h2 style='text-align: center; 
                 background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                 color: white; padding: 20px; 
                 border-radius: 12px; 
                 box-shadow: 0 4px 20px rgba(0,0,0,0.1); 
                 margin: 20px 0;'>👥 รายชื่อนักศึกษา</h2>";

echo "<table border='1' cellpadding='5'>
        <tr>
            <th>ID</th>
            <th>ชื่อ</th>
            <th>นามสกุล</th>
            <th>Email</th>
            <th>อาจารย์ที่ปรึกษา</th>
            <th>จัดการ</th>
        </tr>";

while ($row = $result->fetch_assoc()) {
    $id = $row['student_id'];
    echo "<tr>
            <td>{$row['student_id']}</td>
            <td>{$row['first_name']}</td>
            <td>{$row['last_name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['teacher_first']} {$row['teacher_last']}</td>
            <td>
                <a href='edit_student.php?id={$id}' class='button edit'>แก้ไข</a>
                <a href='delete_student.php?id={$id}' class='button delete' onclick=\"return confirm('ยืนยันการลบนักศึกษา ID {$id}?')\">ลบ</a>
            </td>
          </tr>";
}
echo "</table><br>";

echo "<div style='display: flex; justify-content: center;'>"; 
echo "<button class='button back' onclick=\"history.back()\">ย้อนกลับ</button>"; 
echo "<button class='button add' onclick=\"window.location.href='add_registration.php'\">เพิ่มการลงทะเบียนนักเรียนใหม่</button>"; 
echo "</div>";
?>
