<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>แก้ไขรายวิชา</title>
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

<h2>📘 แก้ไขรายวิชา</h2>

<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] === 'student') {
    die("❌ คุณไม่มีสิทธิ์เข้าถึงหน้านี้");
}

include 'db.php';

if (!isset($_GET['id'])) {
    header('Location: list_subject.php');
    exit();
}

$id = intval($_GET['id']);

// ดึงรายชื่ออาจารย์
$teachers = $conn->query('SELECT teacher_id, first_name, last_name FROM Teacher');

// อัปเดตเมื่อส่งฟอร์ม
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['subject_name'] ?? '';
    $credits = intval($_POST['credits'] ?? 0);
    $teacher_id = intval($_POST['teacher_id'] ?? 0);

    if (!empty($name) && $credits && $teacher_id) {
        $stmt = $conn->prepare('UPDATE Subject SET subject_name = ?, credits = ?, teacher_id = ? WHERE subject_id = ?');
        $stmt->bind_param('siii', $name, $credits, $teacher_id, $id);
        if ($stmt->execute()) {
            echo "<p class='status success'>✅ แก้ไขข้อมูลวิชาเรียบร้อยแล้ว</p>";
        } else {
            echo "<p class='status error'>❌ เกิดข้อผิดพลาดในการแก้ไข: " . $stmt->error . "</p>";
        }
    } else {
        echo "<p class='status error'>⚠️ กรุณากรอกข้อมูลให้ครบทุกช่อง</p>";
    }
}

// ดึงข้อมูลวิชาเดิม
$stmt = $conn->prepare('SELECT * FROM Subject WHERE subject_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$subject = $result->fetch_assoc();

if (!$subject) {
    echo "<p class='status error'>ไม่พบวิชาที่ต้องการแก้ไข</p>";
    exit();
}
?>

<form method="post">
    <div class="form-group">
        <label for="subject_name">รายวิชา:</label>
        <input type="text" id="subject_name" name="subject_name"
               value="<?= htmlspecialchars($subject['subject_name']) ?>"
               required placeholder="เช่น 001-101 Programming"
               pattern="\d{3}-\d{3}\s.+" title="รูปแบบ: 000-000 ชื่อวิชา เช่น 001-101 Programming">
    </div>

    <div class="form-group">
        <label for="credits">หน่วยกิต:</label>
        <input type="number" id="credits" name="credits"
               value="<?= htmlspecialchars($subject['credits']) ?>" min="1" max="8" required>
    </div>

    <div class="form-group">
        <label for="teacher_id">อาจารย์ผู้สอน:</label>
        <select name="teacher_id" id="teacher_id" required>
            <option value="">เลือกอาจารย์</option>
            <?php while ($t = $teachers->fetch_assoc()): ?>
                <option value="<?= $t['teacher_id'] ?>" <?= $t['teacher_id'] == $subject['teacher_id'] ? 'selected' : '' ?>>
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
