<?php
// صفحة تعديل بيانات مستخدم أو مريض واسترجاع مدخلاته السابقة داخل الفورم

// تعريف المتغيرات الافتراضية لحقول جدولك الفعلي
$fullname = "";
$email    = "";
$role     = "";
$id       = "";

include "db.php"; // الاتصال بقاعدة البيانات (ويحتوي داخله على session_start)
require_once "validation.php"; // استدعاء ملف التحقق والتنظيف
// استرجاع بيانات المستخدم الحالية من قاعدة البيانات بناءً على الـ ID المرسل في الرابط
if (isset($_GET['id'])) {    
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM users WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();    
        
        // سحب البيانات المتوافقة مع بنية جدولك
        $fullname = validate($row["fullname"]);
        $email    = validate($row["email"]);
        $role     = validate($row["role"]);
    } else {
        echo "<div class='error-msg-top'>عذراً، لم يتم العثور على هذا المستخدم في النظام.</div>";
        exit();
    }
} else {
    echo "<div class='error-msg-top'>وصول غير مصرح، يرجى تحديد المستخدم المراد تعديله أولاً.</div>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CalmSpace | تعديل بيانات المستخدم</title>
</head>
<body>

    <!-- حاوية نموذج التعديل تظهر في منتصف الشاشة تماماً -->
    <div class="form-container">
        <h2>تعديل بيانات الحساب</h2>
        <p class="subtitle">قم بتحديث معلومات المريض أو المشرف الحالية في نظام CalmSpace</p>

        <!-- البيانات تذهب لصفحة تحديث الحساب update.php عبر الـ POST -->
        <form action="update.php" method="post"> 
            
            <!-- حقل مخفي يحمل المعرف الفريد للمستخدم كما في كودك الأصلي تماماً -->
            <input type="hidden" name="id" value="<?php echo $id; ?>"> 

            <div class="form-group">
                <label for="fullname">الاسم الكامل (fullname):</label>
                <input type="text" name="fullname" id="fullname" value="<?php echo htmlspecialchars($fullname); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">البريد الإلكتروني (email):</label>
                <input type="text" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>

            <div class="form-group">
                <label for="password">كلمة المرور الجديدة (password):</label>
                <input type="password" name="password" id="password" placeholder="اتركها فارغة إذا لا ترغب في تغييرها">
                <span class="field-note">* للتأمين والخصوصية، لا يتم عرض كلمة المرور القديمة هنا.</span>
            </div>

            <div class="form-group">
                <label for="role">الصلاحية ونوع الحساب (role):</label>
                <select name="role" id="role">
                    <option value="user" <?php if($role == "user") echo 'selected'; ?>>user (مستفيد / مريض)</option>
                    <option value="admin" <?php if($role == "admin") echo 'selected'; ?>>admin (مشرف النظام)</option>
                </select>
            </div>

            <div class="form-buttons">
                <input type="submit" value="حفظ التعديلات والتحديث">
                <a href="admin.php" class="btn-cancel">إلغاء الأمر</a>
            </div>
        </form>
    </div>

  
    <style>
        /* توسيط المحتوى بالكامل عمودياً وأفقياً في شاشة المتصفح */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f3; 
            color: #2b3a42;
            display: flex;
            justify-content: center; /* توسيط أفقي */
            align-items: center;     /* توسيط عمودي */
            min-height: 100vh;       /* شغل كامل ارتفاع الشاشة */
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        /* حاوية الفورم الدائرية المرتبة */
        .form-container {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            max-width: 480px;
            width: 100%;
            box-sizing: border-box;
            text-align: right; /* محاذاة النص لليمين */
        }

        .form-container h2 {
            color: #4a7c59; /* أخضر الدعم النفسي */
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 26px;
            text-align: center;
        }

        .form-container .subtitle {
            color: #68809a; 
            font-size: 14px;
            margin-bottom: 30px;
            text-align: center;
            line-height: 1.5;
        }

        /* ترتيب العناصر الرأسية للمدخلات */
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

        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccd5ae; 
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus, 
        .form-group select:focus {
            border-color: #4a7c59;
            box-shadow: 0 0 5px rgba(74, 124, 89, 0.2);
        }

        /* ملاحظة أسفل الحقول */
        .field-note {
            font-size: 11px;
            color: #e07a5f;
            margin-top: 6px;
        }

        /* أزرار الإجراءات أسفل الصندوق */
        .form-buttons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        input[type="submit"] {
            flex: 2;
            padding: 14px;
            background-color: #4a7c59;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #3b6347;
        }

        .btn-cancel {
            flex: 1;
            padding: 14px;
            background-color: #f0f4f3;
            color: #68809a;
            border: 1px solid #68809a;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            background-color: #68809a;
            color: #ffffff;
        }

        /* رسائل أخطاء الوصول العلوي */
        .error-msg-top {
            background-color: #fdf2f2;
            color: #d9534f;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #f5c2c2;
            text-align: center;
            font-weight: bold;
            margin: 20px auto;
            max-width: 480px;
        }
    </style>

</body>
</html>