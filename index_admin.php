<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang='th'>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width, initial-scale=1.0'>
<title>University Management System</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body { 
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 20px;
    }
    
    .container {
        max-width: 800px;
        margin: 0 auto;
    }
    
    h1 { 
        background: rgba(255, 255, 255, 0.95);
        color: #2c3e50; 
        padding: 30px; 
        margin-bottom: 30px; 
        text-align: center;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        font-weight: 500;
        font-size: 28px;
    }
    
    .section {
        margin-bottom: 30px;
    }
    
    .section-title {
        color: white;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        padding-left: 10px;
        display: flex;
        align-items: center;
    }
    
    .section-icon {
        margin-right: 8px;
        font-size: 20px;
    }
    
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 15px;
    }
    
    .menu-item {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .menu-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .menu-link { 
        display: flex;
        align-items: center;
        padding: 20px; 
        color: #333;
        text-decoration: none; 
        font-size: 16px;
        font-weight: 500;
    }
    
    .menu-icon {
        font-size: 24px;
        margin-right: 15px;
        width: 30px;
    }
    
    /* สีประจำหมวดหมู่ */
    .students .menu-item { border-left: 4px solid #3498db; }
    .teachers .menu-item { border-left: 4px solid #e74c3c; }
    .subjects .menu-item { border-left: 4px solid #f39c12; }
    .registration .menu-item { border-left: 4px solid #27ae60; }
    .out .menu-item { border-left: 4px solid #7f8c8d; }
    
    .students .menu-item:hover { background: rgba(52, 152, 219, 0.05); }
    .teachers .menu-item:hover { background: rgba(231, 76, 60, 0.05); }
    .subjects .menu-item:hover { background: rgba(243, 156, 18, 0.05); }
    .registration .menu-item:hover { background: rgba(39, 174, 96, 0.05); }
    .out .menu-item:hover { background: rgba(127, 140, 141, 0.05); }

    @media (max-width: 768px) {
        .container {
            padding: 15px;
        }
        
        h1 {
            padding: 25px 20px;
            font-size: 24px;
        }
        
        .menu-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        
        .menu-link {
            padding: 16px;
        }
        
        .section-title {
            font-size: 16px;
        }
    }
</style>
</head>
<body>
    <div class='container'>
        <h1>🎓 ระบบจัดการมหาวิทยาลัย</h1>
        
        <!-- จัดการนักศึกษา -->
        <div class='section students'>
            <h2 class='section-title'>
                <span class='section-icon'>👥</span>
                จัดการนักศึกษา
            </h2>
            <div class='menu-grid'>
                <div class='menu-item'>
                    <a href='add_student.php' class='menu-link'>
                        <span class='menu-icon'>👨‍🎓</span>
                        เพิ่มรายชื่อนักศึกษา
                    </a>
                </div>
                <div class='menu-item'>
                    <a href='list_student.php' class='menu-link'>
                        <span class='menu-icon'>📋</span>
                        รายชื่อนักเรียนทั้งหมด
                    </a>
                </div>
            </div>
        </div>
        
        <!-- จัดการอาจารย์ -->
        <div class='section teachers'>
            <h2 class='section-title'>
                <span class='section-icon'>🏫</span>
                จัดการอาจารย์
            </h2>
            <div class='menu-grid'>
                <div class='menu-item'>
                    <a href='add_teacher.php' class='menu-link'>
                        <span class='menu-icon'>🧑‍🏫</span>
                        เพิ่มรายชื่ออาจารย์
                    </a>
                </div>
                <div class='menu-item'>
                    <a href='list_teacher.php' class='menu-link'>
                        <span class='menu-icon'>📋</span>
                        รายชื่ออาจารย์ทั้งหมด
                    </a>
                </div>
            </div>
        </div>
        
        <!-- จัดการรายวิชา -->
        <div class='section subjects'>
            <h2 class='section-title'>
                <span class='section-icon'>📚</span>
                จัดการรายวิชา
            </h2>
            <div class='menu-grid'>
                <div class='menu-item'>
                    <a href='add_subject.php' class='menu-link'>
                        <span class='menu-icon'>📖</span>
                        เพิ่มรายวิชา
                    </a>
                </div>
                <div class='menu-item'>
                    <a href='list_subject.php' class='menu-link'>
                        <span class='menu-icon'>📚</span>
                        รายชื่อรายวิชาที่เปิดสอน
                    </a>
                </div>
            </div>
        </div>
        
        <!-- ระบบลงทะเบียน -->
        <div class='section registration'>
            <h2 class='section-title'>
                <span class='section-icon'>📝</span>
                ระบบลงทะเบียน
            </h2>
            <div class='menu-grid'>
                <div class='menu-item'>
                    <a href='add_registration.php' class='menu-link'>
                        <span class='menu-icon'>✏️</span>
                        เพิ่มการลงทะเบียน
                    </a>
                </div>
                <div class='menu-item'>
                    <a href='list_registration.php' class='menu-link'>
                        <span class='menu-icon'>📊</span>
                        รายการลงทะเบียนเรียนทั้งหมด
                    </a>
                </div>
            </div>
        </div>

        <!-- ออกไปหน้าหลัก -->
        <div class='section out'>
            <h2 class='section-title'>
                <span class='section-icon';>🏫</span>
                ออกสู่หน้าหลัก
            </h2>
            <div class='menu-grid'>
                <div class='menu-item'>
                    <a href='logout.php' class='menu-link'>
                        <span class='menu-icon'>🔙</span>
                        ออกจากระบบ
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>