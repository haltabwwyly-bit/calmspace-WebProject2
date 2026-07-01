<?php
// استدعاء ملف الاتصال بقاعدة البيانات والبدء بالجلسة تلقائياً
include "db.php"; 
require_once "validation.php"; 
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CalmSpace | تسجيل الدخول</title>
</head>
<body>

    <div class="login-container">
        <h2>مرحباً بك مجدداً</h2>
        <p class="subtitle">سجل دخولك لمتابعة رحلتك في CalmSpace</p>

        <?php 
        if (isset($_SESSION['error'])) {
            echo "<div class='alert alert-danger'>" . $_SESSION['error'] . "</div>";
            unset($_SESSION['error']); // حذف الرسالة بعد عرضها لكي لا تكرر
        }
        ?>

        <form action="validatelogin.php" method="post"> 
             
             <?php 
             if (isset($_GET['error'])) {
                 if ($_GET['error'] == 'Wrong_password') {
                     echo '<div class="invalidError">⚠️ invalid Password</div>';
                 } elseif ($_GET['error'] == 'invalidEmail') {
                     echo '<div class="invalidError">⚠️ invalid Email</div>';
                 } else {
                     echo '<div class="invalidError">' . validate($_GET['error']) . '</div>';
                 }
             } 
             ?>
        
        <div class="form-group"> 
            
            <div class="form-group">
                <label for="email">البريد الإلكتروني (Email):</label>
                <input type="text" id="email" name="email" placeholder="example@mail.com" required>
            </div>
            
            <div class="form-group">
                <label for="password">كلمة المرور (Password):</label>
                <input type="password" id="password" name="password" placeholder="أدخل كلمة المرور" required>
            </div>
            
            <input type="submit" value="تسجيل الدخول (Log In)">
        </form>

        <div class="form-footer">
            ليس لديك حساب بعد؟ <a href="signup.php">إنشاء حساب جديد</a>
        </div>
    </div>

    <style>
        /* توسيط المحتوى بالكامل في وسط شاشة العرض */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f3; /* لون هادئ ومريح للعين */
            color: #2b3a42;
            display: flex;
            justify-content: center; /* توسيط أفقي */
            align-items: center;     /* توسيط عمودي */
            min-height: 100vh;       /* شغل كامل ارتفاع الشاشة */
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        /* صندوق النموذج المرتب */
        .login-container {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            max-width: 420px;
            width: 100%;
            box-sizing: border-box;
            text-align: right; /* محاذاة النص لليمين للغة العربية */
        }

        .login-container h2 {
            color: #4a7c59; /* لون أخضر الدعم النفسي الهادئ */
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 26px;
            text-align: center;
        }

        .login-container .subtitle {
            color: #68809a; /* أزرق رمادي مريح */
            font-size: 14px;
            margin-bottom: 30px;
            text-align: center;
        }

        /* تنسيق وترتيب مجموعات الإدخال بشكل عامودي وبسيط */
        .form-group {
            margin-bottom: 22px;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #333333;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccd5ae; 
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        /* تفتيح الحدود عند التركيز على الحقل */
        .form-group input:focus {
            border-color: #4a7c59;
            box-shadow: 0 0 5px rgba(74, 124, 89, 0.2);
        }

        /* تنسيق زر تسجيل الدخول */
        input[type="submit"] {
            width: 100%;
            padding: 14px;
            background-color: #4a7c59;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #3b6347;
        }

        /* رابط أسفل الصندوق للتحويل لإنشاء حساب */
        .form-footer {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #666;
        }

        .form-footer a {
            color: #4a7c59;
            text-decoration: none;
            font-weight: bold;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        /* تنسيق رسالة الخطأ للمدخلات الخاطئة */
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }

        /* تنسيق رسائل الخطأ الجديدة للإيميل الخاطئ وكلمة المرور */
        .invalidError {
            background-color: #f77e8b; /* اللون الأحمر الناعم المتناسق مع ستايل موقعك */
            color: #ffffff;            /* نص باللون الأبيض الناصع */
            padding: 10px 15px;        /* مسافات داخلية تعطي الصندوق مظهراً مريحاً */
            border-radius: 10px;       /* حواف دائرية بنفس انحناء حقول الإدخال */
            font-size: 15px;           /* حجم خط متناسق وسهل القراءة */
            display: block;            /* لتأخذ الرسالة السطر بالكامل وتدفع الحقول للأسفل */
            margin-bottom: 20px;       /* مسافة أمان كافية بين الصندوق والحقول */
            text-align: center;        /* وضع النص في المنتصف تماماً */
            font-weight: 500;          /* جعل الخط شبه سميك ليبرز التحذير */
            box-shadow: 0 4px 12px rgba(247, 126, 139, 0.15); /* ظل خفيف وناعم خلف الصندوق */
        }
    </style>

</body>
</html>