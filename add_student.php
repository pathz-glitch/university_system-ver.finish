<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มนักศึกษา</title>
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
            width: 120px;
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

<h2>👨‍🎓 เพิ่มชื่อนักศึกษา</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $birth = $_POST['birth'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $teacher_id = $_POST['teacher_id'];

    if (!empty($first) && !empty($last) && !empty($birth) && !empty($email) && !empty($phone) && !empty($address) && !empty($teacher_id)) {
        $sql = "INSERT INTO Student (first_name, last_name, birth, email, phone, address, teacher_id) 
                VALUES ('$first','$last','$birth','$email','$phone','$address','$teacher_id')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<p class='status success'>✅ เพิ่มนักเรียนสำเร็จ</p>";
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
        <label for="first_name">ชื่อ:</label>
        <input type="text" id="first_name" name="first_name" required>
    </div>

    <div class="form-group">
        <label for="last_name">นามสกุล:</label>
        <input type="text" id="last_name" name="last_name" required>
    </div>

    <div class="form-group">
        <label for="birth">วันเกิด:</label>
        <input type="date" id="birth" name="birth" required>
    </div>

    <div class="form-group">
        <label for="email">อีเมล:</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div class="form-group">
        <label for="phone">เบอร์:</label>
        <input type="text" id="phone" name="phone" required>
    </div>

    <div class="form-group">
        <label for="address">ที่อยู่:</label>
        <input type="text" id="address" name="address" required>
    </div>

    <div class="form-group">
        <label for="teacher_id">ที่ปรึกษา:</label>
        <select id="teacher_id" name="teacher_id" required>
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
    <button class="button list" onclick="location.href='list_student.php'">ดูรายชื่อนักศึกษา</button>
</div>

</body>
</html>
