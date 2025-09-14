<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มรายวิชา</title>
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

<h2>📖 เพิ่มรายวิชา</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['subject_name'];
    $credits = intval($_POST['credits']);
    $teacher_id = intval($_POST['teacher_id']);

    if(!empty($name) && !empty($credits) && !empty($teacher_id)){
        $sql = "INSERT INTO Subject (subject_name, credits, teacher_id) 
                VALUES ('$name', '$credits', '$teacher_id')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<p class='status success'>✅ เพิ่มวิชาสำเร็จ</p>";
        } else {
            echo "<p class='status error'>❌ เกิดข้อผิดพลาด: " . $conn->error . "</p>";
        }
    } else {
        echo "<p class='status error'>⚠️ กรุณากรอกข้อมูลให้ครบทุกช่อง</p>";
    }
}
?>

<form method="post">
    <div class="form-group">
        <label for="subject_name">รายวิชา:</label>
        <input type="text" id="subject_name" name="subject_name" placeholder="เช่น 001-101 Programming" required>
    </div>

    <div class="form-group">
        <label for="credits">หน่วยกิต:</label>
        <input type="number" id="credits" name="credits" min="1" max="8" required>
    </div>

    <div class="form-group">
        <label for="teacher_id">อาจารย์ผู้สอน:</label>
        <select name="teacher_id" id="teacher_id" required>
            <option value="">เลือกอาจารย์</option>
            <?php
            $teacher_sql = "SELECT * FROM Teacher";
            $teacher_result = $conn->query($teacher_sql);
            while ($teacher = $teacher_result->fetch_assoc()) {
                echo "<option value='{$teacher['teacher_id']}'>{$teacher['first_name']} {$teacher['last_name']}</option>";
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
    <button class="button list" onclick="location.href='list_subject.php'">ดูรายชื่อวิชาทั้งหมด</button>
</div>

</body>
</html>
