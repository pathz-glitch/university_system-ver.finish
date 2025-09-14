<?php
echo "<!DOCTYPE html>
<html lang='th'>
<head>
<meta charset='UTF-8'>
<meta name ='viewport' content = 'width = device - width, initial - scale = 1.0'>
<title>University Management System</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body { 
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        text-align: center;
        background: linear-gradient(to right, #6a11cb, #2575fc);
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
    .students .menu-item { border-left: 4px solid #3498db; }
    .teachers .menu-item { border-left: 4px solid #e74c3c; }
    .admin .menu-item { border-left: 4px solid #408a8fff; }
    
    .students .menu-item:hover { background: rgba(52, 152, 219, 0.05); }
    .teachers .menu-item:hover { background: rgba(231, 76, 60, 0.05); }
    .admin .menu-item:hover { background: rgba(64, 138, 143, 0.05); }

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
                สำหรับนักศึกษา
            </h2>
            <div class='menu-grid'>
                <div class='menu-item'>
                    <a href='index_student.php' class='menu-link'>
                        <span class='menu-icon'>👨‍🎓</span>
                        กดเพื่อเข้าสู่ระบบนักศึกษา
                    </a>
                </div>
            </div>
        </div>

        <!-- จัดการอาจารย์ -->
        <div class='section teachers'>
            <h2 class='section-title'>
                <span class='section-icon'>🏫</span>
                สำหรับอาจารย์
            </h2>
            <div class='menu-grid'>
                <div class='menu-item'>
                    <a href='index_teacher.php' class='menu-link'>
                        <span class='menu-icon'>🧑‍🏫</span>
                        กดเพื่อเข้าสู่ระบบอาจารย์
                    </a>
                </div>
            </div>
        </div>

        <!-- การจัดการทั้งหมด -->
        <div class='section admin'>
            <h2 class='section-title'>
                <span class='section-icon';>👑</span>
                สำหรับเจ้าของระบบ
            </h2>
            <div class='menu-grid'>
                <div class='menu-item'>
                    <a href='index_admin.php' class='menu-link'>
                        <span class='menu-icon'>⚙️</span>
                        กดเพื่อเข้าสู่ระบบเจ้าหน้าที่
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>";
?>