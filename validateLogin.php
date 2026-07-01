<?php
// صفحة للتحقق من تسجيل الدخول وإرسال الأخطاء عبر الـ URL لتسهيل التتبع
require_once "validation.php";
include "db.php"; // الاتصال بقاعدة البيانات (ويحتوي داخله على session_start)

if (isset($_POST["email"]) && isset($_POST["password"])) {
    
    // استقبال البيانات وتنظيفها لحماية قاعدة البيانات
    $email = $_POST["email"];
    $password = $_POST["password"];

    // التحقق إذا كان حقل البريد الإلكتروني فارغاً وتمرير الخطأ في الـ URL
    if (empty($email)) {
        header("location:login.php?error=Email_is_empty"); 
        exit();
    }
    
    // التحقق إذا كان حقل كلمة المرور فارغاً وتمرير الخطأ في الـ URL
    if (empty($password)) {
        header("location:login.php?error=Password_is_empty");
        exit();
    }
    
    $email =validate_email(validate($_POST["email"])); // تنظيف وتحقق من صحة البريد 
    if (!$email){ //هنا يتم التحقق من صحة الايميل اذا كان غير صحيح يتم ارجاع المستخدم لصفحة التسجيل مع رسالة خطأ
      header("location:login.php?error=invalidEmail");
      exit();
    }
    // استعلام جلب البيانات بناءً على جدول users الخاص بك
    $sql = "SELECT * FROM users WHERE email=?"; 
   $statment =$conn->prepare($sql); //جهزي حالك يا قاعدة البيانات هي الجزء الاول من الكود
    $statment->bind_param('s',$email) ;//ندخل نوع البيانات و القسم 
    $result =$statment->execute(); // نفذ
    $result = $statment->get_result();

    // التحقق إذا وجد حساب مسجل بهذا البريد الإلكتروني
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);    
        
        // مطابقة كلمة المرور المدخلة مع المشفرة في قاعدة البيانات
        if (password_verify($password, $row["password"])) {  
                                                           
            // تخزين البيانات الفعلية لجدولك داخل الجلسة (Session)
            $_SESSION['fullname'] = $row['fullname']; // الحقل الفعلي في جدولك
            $_SESSION['email']    = $row['email'];
            $_SESSION['role']     = $row['role']; 
            $_SESSION['id']       = $row['id']; 
            $_SESSION['Logged']   = TRUE; 
            
            // التوجيه إلى صفحة الملف الشخصي عند النجاح
            header("location:profile.php"); 
            exit();
        } else {
            // كلمة المرور خاطئة -> تمرير الخطأ في الـ URL
            header("location:login.php?error=Wrong_password");
            exit();
        }
    } else {
        // البريد الإلكتروني غير مسجل -> تمرير الخطأ في الـ URL
        header("location:login.php?error=Email_not_registered");
        exit();
    }
} else {
    // محاولة الدخول للصفحة بشكل مباشر
    header("location:login.php?error=Direct_access_denied");
    exit();
}

$conn->close(); // إغلاق الاتصال
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CalmSpace | معالجة الدخول</title>
</head>
<body>

    <!-- حاوية تظهر فقط في حالة حدوث خلل تقني وتكون في منتصف الشاشة -->
    <div class="processing-container">
        <div class="spinner">🌀</div>
        <h3>جاري التحقق من البيانات...</h3>
        <p class="subtitle">نعمل على تأمين اتصالك بمساحتك الآمنة في CalmSpace</p>
    </div>

    <!-- تضمين الـ CSS بتاق منفصل في الأسفل لتنسيق واجهة المعالجة بالوسط -->
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f3;
            color: #2b3a42;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .processing-container {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }

        .spinner {
            font-size: 45px;
            margin-bottom: 15px;
            display: inline-block;
            animation: spin 2s infinite linear;
        }

        .processing-container h3 {
            color: #4a7c59;
            margin-top: 0;
            margin-bottom: 8px;
        }

        .processing-container .subtitle {
            color: #68809a;
            font-size: 14px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

</body>
</html>