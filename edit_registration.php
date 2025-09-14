<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header('Location: list_registration.php');
    exit();
}

$id = intval($_GET['id']);

$students = $conn->query('SELECT student_id, first_name, last_name FROM Student');
$subjects = $conn->query('SELECT subject_id, subject_name FROM Subject');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id'] ?? 0);
    $subject_id = intval($_POST['subject_id'] ?? 0);
    $semester = $conn->real_escape_string($_POST['semester'] ?? '');
    $year = intval($_POST['year'] ?? 0);

    $sql = "UPDATE Registration SET student_id = $student_id, subject_id = $subject_id, semester = '$semester', year = $year WHERE registration_id = $id";
    $conn->query($sql);

    header('Location: list_registration.php');
    exit();
}

$stmt = $conn->prepare('SELECT * FROM Registration WHERE registration_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$reg = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>แก้ไขการลงทะเบียน</title>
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

    .form-group select {
        flex: 1;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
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
    .reset { background-color: #f39c12; }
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

<h2>📘 แก้ไขการลงทะเบียน</h2>

<form method="post">
    <div class="form-group">
        <label for="student_id">นักศึกษา:</label>
        <select name="student_id" id="student_id" required>
            <?php
            // รีเซ็ต pointer ผลลัพธ์ก่อน loop ใหม่
            $students->data_seek(0);
            while ($s = $students->fetch_assoc()) {
                $sel = ($s['student_id'] == $reg['student_id']) ? 'selected' : '';
                echo "<option value=\"{$s['student_id']}\" $sel>{$s['first_name']} {$s['last_name']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="subject_id">วิชา:</label>
        <select name="subject_id" id="subject_id" required>
            <?php
            $subjects->data_seek(0);
            while ($su = $subjects->fetch_assoc()) {
                $sel = ($su['subject_id'] == $reg['subject_id']) ? 'selected' : '';
                echo "<option value=\"{$su['subject_id']}\" $sel>{$su['subject_name']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="semester">เทอม:</label>
        <select name="semester" id="semester" required>
            <option value="1" <?= ($reg['semester'] == 1) ? 'selected' : '' ?>>1</option>
            <option value="2" <?= ($reg['semester'] == 2) ? 'selected' : '' ?>>2</option>
            <option value="Summer" <?= ($reg['semester'] == 'Summer') ? 'selected' : '' ?>>Summer</option>
        </select>
    </div>

    <div class="form-group">
        <label for="year">ปีการศึกษา:</label>
        <select name="year" id="year" required>
            <option value="">เลือกปีการศึกษา</option>
            <?php
            $thisYear = date("Y");
            for ($i = $thisYear; $i >= $thisYear - 10; $i--) {
                $buddhistYear = $i + 543;
                $selected = ($i == $reg['year']) ? 'selected' : '';
                echo "<option value='$i' $selected>$buddhistYear</option>";
            }
            ?>
        </select>
    </div>

    <div class="actions">
        <button type="button" class="button back" onclick="history.back()">ย้อนกลับ</button>
        <button type="submit" class="button save">บันทึก</button>
    </div>
</form>

</body>
</html>
