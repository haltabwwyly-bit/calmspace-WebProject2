<?php
// صفحة معالجة وتحديث بيانات المستخدم أو المريض داخل قاعدة البيانات (Update)

include "db.php"; // الاتصال بقاعدة البيانات 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // استقبال البيانات الأساسية وتنظيفها لحماية قاعدة البيانات
    $id       = intval($_POST['id']);
    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $role     = mysqli_real_escape_string($conn, trim($_POST['role']));
    $password = trim($_POST['password']);

    // 1. استعلام التحديث الأساسي المعتمد على حقول جدولك الفعلي
    $sql = "UPDATE users SET 
            fullname = ?,
            email    = ?,
            role     = ? 
            WHERE id = ?";
 
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $fullname, $email, $role, $id);

    if ($stmt->execute() === TRUE) {
        
        // 2. ميزة ذكية: إذا تم إدخال كلمة مرور جديدة، يتم تشفيرها وتحديثها منفصلة
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $update_password_sql = "UPDATE users SET password = ? WHERE id = ?";
            $password_stmt = $conn->prepare($update_password_sql);
            $password_stmt->bind_param("si", $hashed_password, $id);
            $password_stmt->execute();
        }

        // عند نجاح التحديث، يتم إعادة التوجيه لصفحة الجدول admin.php مع رسالة نجاح بالرابط
        header("location: admin.php?msg=" . urlencode("تم تحديث بيانات المستخدم بنجاح."));       
        exit();
        
    } else {
        // تخزين نص الخطأ ليعرض داخل تصميم الـ HTML بالأسفل
        $error_msg = "فشل تحديث البيانات في السيرفر: " . $conn->error;
    }           
} else {
    // منع الدخول المباشر للصفحة
    header("location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CalmSpace | معالجة التحديث</title>
</head>
<body>

    <!-- الحاوية تظهر في منتصف الشاشة فقط في حالة وجود مشكلة تقنية تمنع التحديث -->
    <div class="error-container">
        <div class="error-icon">⚠️</div>
        <h3>عذراً، تعذر تحديث البيانات</h3>
        <p class="subtitle"><?php echo isset($error_msg) ? $error_msg : 'حدث خطأ غير متوقع أثناء المعالجة.'; ?></p>
        <a href="admin.php" class="btn-back">العودة للوحة الإدارة</a>
    </div>

    <!-- تضمين الـ CSS بتاق مستقل بالأسفل لتنسيق واجهة الخطأ بالوسط تماماً -->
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
            padding: 20px;
            box-sizing: border-box;
        }

        .error-container {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 166px; /* حواف دائرية مريحة */
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            max-width: 450px;
            width: 100%;
            text-align: center;
            border-top: 4px solid #e07a5f; /* لون التنبيه الهادئ */
        }

        .error-icon {
            font-size: 45px;
            color: #e07a5f;
            margin-bottom: 15px;
        }

        .error-container h3 {
            color: #d9534f;
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 22px;
        }

        .error-container .subtitle {
            color: #666666;
            font-size: 14px;
            margin-bottom: 25px;
            background: #fdf2f2;
            padding: 10px;
            border-radius: 6px;
            line-height: 1.5;
        }

        .btn-back {
            display: inline-block;
            padding: 12px 25px;
            background-color: #4a7c59;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .btn-back:hover {
            background-color: #3b6347;
        }
    </style>

</body>
</html>