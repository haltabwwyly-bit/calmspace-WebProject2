<?php        
// صفحة حذف مستخدم أو مريض من قاعدة البيانات بناءً على المعرف (Delete)

include "db.php";  

if (isset($_GET['id'])) {        

    $id = intval($_GET['id']);
    
    // 1. حذف كافة المواعيد المرتبطة بهذا المستخدم أولاً من جدول appointments
    $sql_appointments = "DELETE FROM appointments WHERE user_id=?";
    $stmt_app = $conn->prepare($sql_appointments);
    $stmt_app->bind_param('i', $id);
    $stmt_app->execute();

    // 2. الآن نقوم بحذف المستخدم نفسه بأمان من جدول users
    $sql = "DELETE FROM users WHERE id=?";   
    $statment =$conn->prepare($sql); 
    $statment->bind_param('i',$id) ;
    $result =$statment->execute(); 

    if ($result === TRUE) {        
        header("Location: admin.php?msg=" . urlencode("تم حذف المستخدم وكافة مواعيده بنجاح."));  
        exit();
    } else {
        $error_msg = "فشل الحذف من قاعدة البيانات: " . $conn->error;
    }
} else {
    header("Location: admin.php");
    exit();
}                                    
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CalmSpace | معالجة الحذف</title>
</head>
<body>

    <!-- حاوية تظهر في منتصف الشاشة فقط في حال حدوث خطأ تقني يمنع الحذف -->
    <div class="error-container">
        <div class="error-icon">⚠️</div>
        <h3>عذراً، تعذر إتمام عملية الحذف</h3>
        <p class="subtitle"><?php echo isset($error_msg) ? $error_msg : 'لم يتم تحديد مستخدم لحذفه.'; ?></p>
        <a href="admin.php" class="btn-back">العودة للوحة التحكم</a>
    </div>

    <!-- تضمين الـ CSS بتاق منفصل في الأسفل لتنسيق واجهة الخطأ بالوسط -->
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
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            max-width: 420px;
            width: 100%;
            text-align: center;
            border-top: 4px solid #e07a5f;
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
        }

        .btn-back {
            display: inline-block; /*يجعل الزر يظهر كعنصر مستقل في الصف*/
            padding: 12px 25px;
            background-color: #4a7c59;
            color: #ffffff;
            text-decoration: none; /*يحذف الخط التلقائي */
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            transition: background-color 0.3s ease;  /*يجعل لون الزر يتغير بنعومة وسلاسة*/
        }

        .btn-back:hover {
            background-color: #3b6347;
        }
    </style>
</body>
</html>