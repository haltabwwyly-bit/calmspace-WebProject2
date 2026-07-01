<?php

// إبقاء عمليات الباك آند والتوجيه في أعلى الصفحة تماماً قبل أي كود HTML أو مساحات فارغة

include "db.php";  

//لتضمين صفحة التحقق ولا يتم تنفيذ الكود ان لم يجد الصفحة وتستدعى مرة وحدة

require_once "validation.php";

// التحقق من أن الطلب جاء من نموذج POST وليس GET

//// حارس أمان يضمن تشغيل الكود فقط عند الضغط على زر إرسال الفورم (POST)

//  ويمنع الدخول المباشر بالرابط.



if ($_SERVER["REQUEST_METHOD"] == "POST") {

   

    // استقبال البيانات وتنظيفها

    $fullname = validate($_POST["fullname"]);

    $role     = validate($_POST["role"]);

   

    // التحقق من صحة الإيميل

    $email = validate_email(validate($_POST["email"]));

    if (!$email){

        header("location: signup.php?error=invalidEmail");

        exit(); // إجباري لإيقاف السكريبت فوراً منعاً لاستمرار الكود

    }

   

    // استقبال الباسورد وفحصه

    $plain_password = $_POST["password"];

    if (!validate_password($plain_password)){

        header("location: signup.php?error=invalidPassword");

        exit();

    } else {

        // تشفير الباسورد الأصلي بشكل آمن قبل إدخاله لقاعدة البيانات Calm-Spase

        $password = password_hash($plain_password, PASSWORD_DEFAULT);

    }

    //ثغرة حقن الاكواد  sql عند انشاء كويري

    //اقسم الاستعلام ع مرحلتين الاولى تخبر قاعدة البيانات انك سترسلي بيانات

    //مرحلة التانية ارسل البيانات وادمجها مع الاستعلام الكويري هنا نتعامل مع البيانات كنص لا يتنفذ

    // استعلام الإدخال

    $sql = "INSERT INTO users (fullname, email, password, role)  

            VALUES (?, ?, ?, ?)";

    $statment =$conn->prepare($sql); //جهزي حالك يا قاعدة البيانات هي الجزء الاول من الكود

    $statment->bind_param('ssss',$fullname,$email,$password,$role) ;//ندخل نوع البيانات و القسم

    $result =$statment->execute(); // نفذ

    if ($result === TRUE) {    

       

        // تخزين بيانات الجلسة (Session)

        $_SESSION['fullname'] = $fullname;

        $_SESSION['email']    = $email;

        $_SESSION['role']     = $role;

        $_SESSION['id']       = $conn->insert_id;

        $_SESSION['Logged']   = TRUE;

       

        // التوجيه فوراً وإغلاق السكريبت (هكذا لن يظهر أي خطأ في الـ Header)

        header("location: profile.php");

        exit();

       

    } else {

        // في حال الخطأ فقط، يتم تفعيل صندوق الخطأ المنسق بالأسفل

        $error_message = $conn->error;

    }

}

?>



<?php if (isset($error_message)): ?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>خطأ في المعالجة</title>

    <style>

        body {

            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

            background-color: #f0f4f3;

            display: flex;

            justify-content: center;

            align-items: center;

            min-height: 100vh;

            margin: 0;

            direction: rtl;

        }

        .error-box {

            background-color: #ffffff;

            padding: 30px;

            border-radius: 12px;

            box-shadow: 0 8px 24px rgba(0,0,0,0.05);

            text-align: center;

            max-width: 400px;

            width: 100%;

            border-top: 4px solid #e07a5f;

        }

        .error-box h3 { color: #d9534f; margin-top: 0; margin-bottom: 10px; }

        .error-box p { color: #666; font-size: 14px; margin-bottom: 20px; background: #fdf2f2; padding: 10px; border-radius: 6px; word-break: break-all; }

        .error-box a { display: inline-block; padding: 10px 20px; background-color: #4a7c59; color: #ffffff; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 14px; transition: background-color 0.3s; }

        .error-box a:hover { background-color: #3b6347; }

    </style>

</head>

<body>

    <div class='error-box'>

        <h3>عذراً، حدث خطأ أثناء المعالجة</h3>

        <p><?php echo $error_message; ?></p>

        <a href='signup.php'>العودة لصفحة الإدخال</a>

    </div>

</body>

</html>

<?php

endif;

if (isset($conn)) { $conn->close(); }
?>