<?php
include "db.php"

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CalmSpace | الملف الشخصي</title>
</head>
<body>

    <!-- حاوية الملف الشخصي في منتصف الشاشة -->
    <div class="profile-container">
        
        <!-- الأيقونة التعبيرية للمستخدم -->
        <div class="profile-avatar">👤</div>
        
        <h2>مرحباً بك في مساحتك الآمنة</h2>
        <p class="subtitle">بيانات الحساب الشخصي على CalmSpace</p>

        <!-- عرض بيانات المستخدم القادمة من الجلسة (Session) -->
        <div class="profile-info">
            <div class="info-row">
                <span class="label">الاسم الكامل:</span>
                <span class="value"><?php echo isset($_SESSION['fullname']) ? $_SESSION['fullname'] : 'غير محدد'; ?></span>
            </div>
            
            <div class="info-row">
                <span class="label">البريد الإلكتروني:</span>
                <span class="value"><?php echo isset($_SESSION['email']) ? $_SESSION['email'] : 'غير محدد'; ?></span>
            </div>
            
            <div class="info-row">
                <span class="label">نوع الحساب (الصلاحية):</span>
                <span class="value role-badge">
                    <?php 
                    if(isset($_SESSION['role'])) {
                        echo $_SESSION['role'] === 'admin' ? 'مشرف النظام' : 'مستفيد / مريض';
                    } else {
                        echo 'غير محدد';
                    }
                    ?>
                </span>
            </div>
        </div>

        <!-- قائمة التحكم والروابط ومن ضمنها تسجيل الخروج المتواجد بكودك الأصلي -->
        <ul class="profile-actions">
            <li><a href="index.html" class="btn-home">العودة للرئيسية</a></li>
            <li><a href="logout.php" class="btn-logout">تسجيل الخروج (logout)</a></li>
        </ul>

    </div>

    <!-- تضمين الـ CSS بتاق منفصل في أسفل الصفحة بناءً على طلبك -->
    <style>
        /* إعدادات الخلفية والتوسيط الكامل */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f3;
            color: #2b3a42;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        /* حاوية البروفايل الدائرية المريحة */
        .profile-container {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            max-width: 480px;
            width: 100%;
            box-sizing: border-box;
            text-align: center;
        }

        /* الأيقونة العلوية */
        .profile-avatar {
            font-size: 60px;
            background-color: #e8f0ec;
            width: 100px;
            height: 100px;
            line-height: 100px;
            border-radius: 50%;
            margin: 0 auto 20px auto;
            color: #4a7c59;
        }

        .profile-container h2 {
            color: #4a7c59;
            margin-top: 0;
            margin-bottom: 5px;
            font-size: 24px;
        }

        .profile-container .subtitle {
            color: #68809a;
            font-size: 14px;
            margin-bottom: 30px;
        }

        /* صندوق عرض البيانات */
        .profile-info {
            background-color: #f8faf9;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 30px;
            text-align: right;
            border: 1px solid #e0ebd5;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eedec;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-row .label {
            font-weight: 600;
            color: #555555;
            font-size: 14px;
        }

        .info-row .value {
            color: #2b3a42;
            font-size: 15px;
        }

        /* تمييز نوع الحساب بلون مختلف */
        .role-badge {
            background-color: #4a7c59;
            color: #ffffff !important;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px !important;
            font-weight: bold;
        }

        /* أزرار التنقل والتحكم المحدثة من القائمة */
        .profile-actions {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .profile-actions li {
            flex: 1;
        }

        .profile-actions a {
            display: block;
            padding: 12px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn-home {
            background-color: #68809a;
            color: #ffffff;
        }

        .btn-home:hover {
            background-color: #546a82;
        }

        .btn-logout {
            background-color: #e07a5f;
            color: #ffffff;
        }

        .btn-logout:hover {
            background-color: #c9654a;
        }
    </style>

</body>
</html>