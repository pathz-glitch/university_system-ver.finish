<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มการลงทะเบียน</title>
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
        }
        /* ปุ่ม */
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
        .list { background-color: #2196F3; }
        .button:hover {
            opacity: 0.9;
            transform: scale(1.03);
        }
        .status {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .success { color: green; }
        .error { color: red; }
        .actions {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h2>✏️ เพิ่มการลงทะเบียน</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $subject_id = $_POST['subject_id'];
    $semester = $_POST['semester'];
    $year = $_POST['year'];

    if (!empty($student_id) && !empty($subject_id) && !empty($semester) && !empty($year)) {
        $stmt = $conn->prepare("INSERT INTO Registration (student_id, subject_id, semester, year) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $student_id, $subject_id, $semester, $year);
        
        if ($stmt->execute()) {
            echo "<p class='status success'>✅ เพิ่มการลงทะเบียนสำเร็จ</p>";
        } else {
            echo "<p class='status error'>❌ เกิดข้อผิดพลาด: " . $stmt->error . "</p>";
        }

        $stmt->close();
    } else {
        echo "<p class='status error'>⚠️ กรุณากรอกข้อมูลให้ครบทุกช่อง</p>";
    }
}
?>

<form method="post">
    <div class="form-group">
        <label for="student_id">นักเรียน:</label>
        <select id="student_id" name="student_id" required>
            <option value="">เลือกนักเรียน</option>
            <?php
            $student_sql = "SELECT * FROM Student";
            $student_result = $conn->query($student_sql);
            while ($student = $student_result->fetch_assoc()) {
                echo "<option value='{$student['student_id']}'>{$student['first_name']} {$student['last_name']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="subject_id">รหัสวิชา:</label>
        <select id="subject_id" name="subject_id" required>
            <option value="">เลือกวิชา</option>
            <?php
            $subject_sql = "SELECT * FROM Subject";
            $subject_result = $conn->query($subject_sql);
            while ($subject = $subject_result->fetch_assoc()) {
                echo "<option value='{$subject['subject_id']}'>{$subject['subject_name']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="semester">ภาคเรียนที่:</label>
        <select id="semester" name="semester" required>
            <option value="">เลือกภาคเรียน</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="Summer">Summer</option>
        </select>
    </div>

    <div class="form-group">
        <label for="year">ปีการศึกษา:</label>
        <select id="year" name="year" required>
            <option value="">เลือกปีการศึกษา</option>
            <?php
            $thisYear = date("Y");
            for ($i = $thisYear; $i >= $thisYear - 10; $i--) {
                $buddhistYear = $i + 543; // แปลงเป็น พ.ศ.
                echo "<option value='$i'>$buddhistYear</option>";
            }
            ?>
        </select>
    </div>

    <div class="actions">
        <input type="submit" class="button save" value="บันทึก">
        <input type="reset" class="button reset" value="รีเซ็ต">
    </div>
</form>

<div class="actions">
    <button class="button back" onclick="history.back()">ย้อนกลับ</button>
    <button class="button list" onclick="location.href='list_registration.php'">ดูรายชื่อการลงทะเบียนทั้งหมด</button>
</div>

</body>
</html>
