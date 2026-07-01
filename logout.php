<?php
// تضمين ملف الاتصال الخاص بك 
include "db.php";  

// تفريغ وتدمير الجلسة 
session_unset();
session_destroy();


?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- توجيه تلقائي احتياطي بعد 3 ثوانٍ إلى صفحة تسجيل الدخول إن تعطل الجافاسكريبت -->
    <meta http-equiv="refresh" content="3;url=login.php">
    <title>CalmSpace | تسجيل الخروج</title>
</head>
<body>

    <!-- حاوية رسالة تسجيل الخروج تظهر الآن في منتصف الشاشة بنجاح -->
    <div class="logout-container">
        <div class="loading-icon">🔒</div>
        <h2>تم تسجيل الخروج بنجاح</h2>
        <p class="subtitle">شكراً لزيارتك CalmSpace، نتمنى لك يوماً ملؤه السلام الداخلي.</p>
        <p style="font-size: 13px; color: #999; margin-bottom: 15px;">جاري تحويلك تلقائياً إلى صفحة الدخول خلال ثوانٍ...</p>
        
        <!-- زر التوجيه اليدوي -->
        <a href="login.php" class="btn-redirect">اضغط هنا للانتقال الفوري</a>
    </div>

    <!-- كود JavaScript للتحويل التلقائي الذكي بعد 3 ثوانٍ -->
    <script>
        setTimeout(function() {
            window.location.href = "login.php";
        }, 3000); // 3000 مللي ثانية تعني 3 ثوانٍ كاملة
    </script>

    <!-- تضمين الـ CSS بتاق لحالها في الأسفل لتنسيق الصفحة بالوسط -->
    <style>
        /* جعل محاذاة الصفحة بالكامل في المنتصف عمودياً وأفقياً */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f3; 
            color: #2b3a42;
            display: flex;
            justify-content: center; /* توسيط أفقي */
            align-items: center;     /* توسيط عمودي */
            min-height: 100vh;       /* ملء كامل ارتفاع الشاشة */
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        /* حاوية الرسالة في المنتصف */
        .logout-container {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            max-width: 450px;
            width: 100%;
            box-sizing: border-box;
            text-align: center;
        }

        /* أيقونة القفل المتحركة بشكل خفيف */
        .loading-icon {
            font-size: 50px;
            margin-bottom: 20px;
            color: #68809a;
            animation: pulse 1.5s infinite ease-in-out;
            display: inline-block;
        }

        .logout-container h2 {
            color: #4a7c59; 
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 24px;
        }

        .logout-container .subtitle {
            color: #68809a; 
            font-size: 14px;
            margin-bottom: 20px;
        }

        /* زر التوجيه اليدوي */
        .btn-redirect {
            display: inline-block;
            padding: 12px 20px;
            background-color: #4a7c59;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .btn-redirect:hover {
            background-color: #3b6347;
        }

        /* حركة نبض بسيطة للأيقونة */
        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(1); opacity: 0.8; }
        }
    </style>

</body>
</html>