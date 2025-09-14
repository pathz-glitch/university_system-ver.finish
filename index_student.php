<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang='th'>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width, initial-scale=1.0'>
<title>ระบบนักศึกษา</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body { 
        font-family: 'apple-system', 'BlinkMacSystemFont', 'Segoe UI', sans-serif;
        text-align: center;
        background: linear-gradient(to right, #36d1dc, #5b86e5);
        color: #fff;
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
    .registration .menu-item { border-left: 4px solid #27ae60; }
    .out .menu-item { border-left: 4px solid #7f8c8d; }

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
        <h1>👨‍🎓 ยินดีต้อนรับนักศึกษา</h1>
        
        <!-- ระบบลงทะเบียน -->
        <div class='section registration'>
            <h2 class='section-title'>
                <span class='section-icon'>📝</span>
                ระบบลงทะเบียนเรียน
            </h2>
            <div class='menu-grid'>
                <div class='menu-item'>
                    <a href='add_registration.php' class='menu-link'>
                        <span class='menu-icon'>✏️</span>
                        เพิ่มการลงทะเบียนเรียน
                    </a>
                </div>
                <div class='menu-item'>
                    <a href='list_subject.php' class='menu-link'>
                        <span class='menu-icon'>📚</span>
                        ดูรายวิชาที่เปิดสอน
                    </a>
                </div>
                <div class='menu-item'>
                    <a href='list_registration.php' class='menu-link'>
                        <span class='menu-icon'>📄</span>
                        รายการลงทะเบียนเรียน
                    </a>
                </div>
            </div>
        </div>

        <!-- ออกไปหน้าหลัก -->
        <div class='section out'>
            <h2 class='section-title'>
                <span class='section-icon'>🏫</span>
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