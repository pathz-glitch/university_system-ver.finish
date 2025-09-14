<?php
// login.php
session_start();
require_once 'db.php'; // ไฟล์เชื่อมต่อ DB ของคุณ (มีตัวแปร $conn)

// ถ้าล็อกอินอยู่แล้ว ให้ไปหน้าที่เหมาะสม
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') header('Location: index_admin.php');
    if ($_SESSION['role'] === 'teacher') header('Location: index_teacher.php');
    if ($_SESSION['role'] === 'student') header('Location: index_student.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'กรุณากรอกทั้งชื่อผู้ใช้และรหัสผ่าน';
    } else {
        // ใช้ prepared statement ป้องกัน SQL injection
        $stmt = $conn->prepare("SELECT username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $row = $res->fetch_assoc();
            // เพราะเลือกใช้แบบ plain-text เพื่อทดสอบ ให้เปรียบเทียบตรง ๆ
            if ($password === $row['password']) {
                // ตั้งค่า session
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];

                // ไปหน้าตาม role
                if ($row['role'] === 'admin') {
                    header('Location: index_admin.php');
                } elseif ($row['role'] === 'teacher') {
                    header('Location: index_teacher.php');
                } elseif ($row['role'] === 'student') {
                    header('Location: index_student.php');
                } else {
                    $error = 'สิทธิ์การเข้าถึงไม่ถูกต้อง';
                }
                exit;
            } else {
                $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
            }
        } else {
            $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html> 
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>เข้าสู่ระบบ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            width: 320px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #333; 
        }
        label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
            font-weight: bold;
            color: #555; 
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #aaa;
            border-radius: 6px;
            outline: none;
            transition: 0.3s; 
        }
        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #6c63ff;
            box-shadow: 0 0 5px rgba(108, 99, 255, 0.5);
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-group button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 6px;
            background: #6c63ff;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-group button:hover {
            background: #574bff;
        }
        .error {
            color: #c00;
            margin-bottom: 12px;
            text-align: center;
        }
        /* Responsive */
        @media (max-width: 480px) {
            .login-box {
                padding: 20px;
                width: 100%;
                max-width: 300px;
            }
            h2 {
                font-size: 20px;
            }
            input[type="text"], input[type="password"] {
                font-size: 14px;
                padding: 8px;
            }
            .btn-group button {
                font-size: 15px;
                padding: 9px;
            }
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>ระบบเข้าสู่ระบบ</h2>
        <?php if (!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="post" action="login.php">
            <label>ชื่อผู้ใช้</label>
            <input type="text" name="username" required>
            <label>รหัสผ่าน</label>
            <input type="password" name="password" required>
            <div class="btn-group">
                <button type="button" onclick="window.location.href='index.php'">กลับไปหน้าหลัก</button>
                <button type="submit">เข้าสู่ระบบ</button>
            </div>
        </form>
    </div>
</body>
</html>