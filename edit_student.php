<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header('Location: list_student.php');
    exit();
}

$id = intval($_GET['id']);

// get teachers for select
$teachers = $conn->query('SELECT teacher_id, first_name, last_name FROM Teacher');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = $_POST['first_name'] ?? '';
    $last = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $teacher_id = intval($_POST['teacher_id'] ?? 0);

    $stmt = $conn->prepare('UPDATE Student SET first_name = ?, last_name = ?, email = ?, teacher_id = ? WHERE student_id = ?');
    $stmt->bind_param('sssii', $first, $last, $email, $teacher_id, $id);
    $stmt->execute();

    header('Location: list_student.php');
    exit();
}

$stmt = $conn->prepare('SELECT * FROM Student WHERE student_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>แก้ไขข้อมูลนักศึกษา</title>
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

        .form-group input,
        .form-group select {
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

<h2>👨‍🎓 แก้ไขข้อมูลนักศึกษา</h2>

<form method="post">
    <div class="form-group">
        <label for="first_name">ชื่อ:</label>
        <input type="text" name="first_name" id="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" required>
    </div>

    <div class="form-group">
        <label for="last_name">นามสกุล:</label>
        <input type="text" name="last_name" id="last_name" value="<?= htmlspecialchars($student['last_name']) ?>" required>
    </div>

    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($student['email']) ?>">
    </div>

    <div class="form-group">
        <label for="teacher_id">อาจารย์ที่ปรึกษา:</label>
        <select name="teacher_id" id="teacher_id">
            <option value="0">-- เลือก --</option>
            <?php while ($t = $teachers->fetch_assoc()): ?>
                <option value="<?= $t['teacher_id'] ?>" <?= ($t['teacher_id'] == $student['teacher_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($t['first_name'] . ' ' . $t['last_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="actions">
        <button type="button" class="button back" onclick="history.back()">ย้อนกลับ</button>
        <button type="submit" class="button save">บันทึก</button>
    </div>
</form>

</body>
</html>
