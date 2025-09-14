<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header('Location: list_teacher.php');
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = $_POST['first_name'] ?? '';
    $last = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $dept = $_POST['department'] ?? '';

    $stmt = $conn->prepare('UPDATE Teacher SET first_name = ?, last_name = ?, email = ?, phone = ?, department = ? WHERE teacher_id = ?');
    $stmt->bind_param('sssssi', $first, $last, $email, $phone, $dept, $id);
    $stmt->execute();

    header('Location: list_teacher.php');
    exit();
}

$stmt = $conn->prepare('SELECT * FROM Teacher WHERE teacher_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>แก้ไขข้อมูลอาจารย์</title>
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

        form {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
        }

        .form-group label {
            width: 150px;
            font-weight: bold;
            color: #555;
            margin-right: 10px;
        }

        .form-group input {
            flex: 1;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .button {
            padding: 10px 20px;
            margin: 10px 5px 0 5px;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .save { background-color: #4CAF50; }
        .back { background-color: #777; }

        .button:hover {
            opacity: 0.9;
            transform: scale(1.03);
        }

        .actions {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h2>👨‍🏫 แก้ไขข้อมูลอาจารย์</h2>

<form method="post">
    <div class="form-group">
        <label for="first_name">ชื่อ:</label>
        <input type="text" name="first_name" id="first_name" value="<?= htmlspecialchars($teacher['first_name']) ?>" required>
    </div>

    <div class="form-group">
        <label for="last_name">นามสกุล:</label>
        <input type="text" name="last_name" id="last_name" value="<?= htmlspecialchars($teacher['last_name']) ?>" required>
    </div>

    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($teacher['email']) ?>">
    </div>

    <div class="form-group">
        <label for="phone">เบอร์โทร:</label>
        <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($teacher['phone']) ?>">
    </div>

    <div class="form-group">
        <label for="department">แผนก/ภาควิชา:</label>
        <input type="text" name="department" id="department" value="<?= htmlspecialchars($teacher['department']) ?>">
    </div>

    <div class="actions">
        <button type="button" class="button back" onclick="history.back()">ย้อนกลับ</button>
        <button type="submit" class="button save">บันทึก</button>
    </div>
</form>

</body>
</html>
