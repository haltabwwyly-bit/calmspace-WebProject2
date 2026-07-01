<?php
// استدعاء ملف الاتصال الخاص بك للتأكد من اختفاء الخطأ تماماً
include "db.php"; 
require_once "validation.php"; // تضمين ملف التحقق من البيانات (validate)
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CalmSpace | إضافة مستخدم</title>
</head>
<body>

  <div class="form-container">
      <h2>إضافة مستخدم جديد</h2>
      <p class="subtitle">أدخل بيانات العضو أو المشرف الجديد للنظام</p>

      <form action="adduser.php" method="post"> 
         
         <?php 
         if (isset($_GET['error'])) {
             if ($_GET['error'] == 'invalidEmail') {
                 echo '<div class="invalidError">⚠️ invalid Email</div>';
             } elseif ($_GET['error'] == 'invalidPassword') {
                 echo '<div class="invalidError">⚠️ invalid Password</div>';
             } else {
                 echo '<div class="invalidError">' . validate($_GET['error']) . '</div>';
             }
         } 
         ?>
        
        <div class="form-group">
            <label for="fullname">الاسم الكامل (fullname):</label>
            <input type="text" name="fullname" id="fullname" placeholder="أدخل الاسم الثلاثي" required>
        </div>

        <div class="form-group">
            <label for="email">البريد الإلكتروني (email):</label>
            <input type="text" name="email" id="email" placeholder="example@mail.com" required>
        </div>

        <div class="form-group">
            <label for="password">كلمة المرور (password):</label>
            <input type="password" name="password" id="password" placeholder="أدخل كلمة المرور" required>
        </div>

        <div class="form-group">
            <label for="role">الصلاحية (role):</label>
            <select name="role" id="role">
              <option value="user">user (مريض / مستخدم)</option>
              <option value="admin">admin (مشرف)</option>
            </select>
        </div>

        <input type="submit" value="إرسال البيانات">
      </form>
  </div>

  <style>
      /* جعل محاذاة الصفحة بالكامل في المنتصف عمودياً وأفقياً */
      body {
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
          background-color: #f0f4f3; 
          color: #2b3a42;
          display: flex;     /*توسيط العناصر المتقدم (Flexbox)*/
          justify-content: center; /* توسيط أفقي */
          align-items: center;     /* توسيط عمودي */
          min-height: 100vh;       /* ملء كامل ارتفاع الشاشة */
          margin: 0;
          padding: 20px;
          box-sizing: border-box;
      }

      /* حاوية الفورم */
      .form-container {
          background-color: #ffffff;
          padding: 40px 30px;
          border-radius: 16px;
          box-shadow: 0 10px 30px rgba(0,0,0,0.06);
          max-width: 450px;
          width: 100%;
          box-sizing: border-box;
          text-align: right; /* محاذاة النص لليمين للغة العربية */
      }

      .form-container h2 {
          color: #4a7c59; 
          margin-top: 0;
          margin-bottom: 8px;
          font-size: 26px;
          text-align: center; /* جعل العنوان في المنتصف داخلياً */
      }

      .form-container .subtitle {
          color: #68809a; 
          font-size: 14px;
          margin-bottom: 30px;
          text-align: center; /* جعل الوصف في المنتصف داخلياً */
      }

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

      .form-group input, .form-group select {
          width: 100%;
          padding: 12px 15px;
          border: 1px solid #ccd5ae; 
          border-radius: 8px;
          font-size: 15px;
          outline: none;
          box-sizing: border-box;
          transition: border-color 0.3s ease, box-shadow 0.3s ease;
      }

      .form-group input:focus, .form-group select:focus {
          border-color: #4a7c59;
          box-shadow: 0 0 5px rgba(74, 124, 89, 0.2);
      }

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
      /* تنسيق رسائل الخطأ للإيميل وكلمة المرور */
.invalidError {
    background-color: #f77e8b; /* اللون الأحمر الناعم المتناسق مع ستايل موقعك */
    color: #ffffff;            /* نص باللون الأبيض الناصع */
    padding: 10px 15px;        /* مسافات داخلية تعطي الصندوق مظهراً مريحاً */
    border-radius: 10px;       /* حواف دائرية بنفس انحناء حقول الإدخال */
    font-size: 15px;           /* حجم خط متناسق وسهل القراءة */
    display: block;            /* لتأخذ الرسالة السطر بالكامل وتدفع الحقول للأسفل */
    margin-bottom: 20px;       /* مسافة أمان كافية بين الصندوق وحقل الاسم */
    text-align: center;        /* وضع النص في المنتصف تماماً */
    font-weight: 500;          /* جعل الخط شبه سميك ليبرز التحذير */
    box-shadow: 0 4px 12px rgba(247, 126, 139, 0.15); /* ظل خفيف وناعم خلف الصندوق */
}
  </style>

</body>
</html>