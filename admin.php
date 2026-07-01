<?php 
// صفحة المشرف (لوحة التحكم): يتم من خلالها استرجاع وعرض بيانات مستخدمي ومرضى CalmSpace (Select)

include "db.php";  // هنا يتم الاتصال بقاعدة البيانات

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CalmSpace | إدارة المستخدمين والمرضى</title>
</head>
<body>

    <div class="admin-container">
        
        <h2>لوحة إدارة المستخدمين والمرضى</h2>
        <p class="subtitle">استعراض، تعديل، وحذف بيانات المسجلين في النظام</p>

        <!-- التحقق من وجود رسالة نجاح أو تنبيه في الرابط وعرضها بشكل منسق -->
        <?php
        if(isset($_GET['msg'])) {  
            $msg = htmlspecialchars($_GET['msg']);
            echo "<div class='alert-msg'>" . $msg . "</div>";
        }
        ?>

        <div class="table-responsive">
            <?php
            // استعلام جلب البيانات بناءً على الحقول الفعلية لجدول users الخاص بمشروعك
            $sql = "SELECT id, fullname, email, role FROM users"; 
            $result = $conn->query($sql);  
             
            if($result->num_rows > 0) {   
                echo "<table>";
                echo "<thead>
                        <tr>
                            <th>المعرف (ID)</th>
                            <th>الاسم الكامل (Full Name)</th>
                            <th>البريد الإلكتروني (Email)</th>
                            <th>الصلاحية (Role)</th>
                            <th>تعديل (Edit)</th>
                            <th>حذف (Delete)</th>
                        </tr>
                      </thead>
                      <tbody>";
                
                // حلقة تكرار لتعبئة بيانات كل مستخدم في صف داخل الجدول
                while ($row = $result->fetch_assoc()) { 
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['fullname'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    
                    // تمييز دور المستخدم بلون خاص
                    $role_text = ($row['role'] === 'admin') ? 'مشرف' : 'مستفيد/مريض';
                    $role_class = ($row['role'] === 'admin') ? 'role-admin' : 'role-user';
                    echo "<td><span class='badge $role_class'>" . $role_text . "</span></td>";
                    
                    // روابط التعديل والحذف الموجهة لملفات المستخدمين مع إرسال الـ ID عبر الـ GET
                    echo "<td><a href='editUser.php?id=" . $row['id'] . "' class='btn-action btn-edit'>تعديل</a></td>";
                    echo "<td><a href='deleteUser.php?id=" . $row['id'] . "' class='btn-action btn-delete' onclick='return confirm(\"هل أنت متأكد من حذف هذا المستخدم؟\");'>حذف</a></td>";
                    echo "</tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<div class='no-data'>لا يوجد مستخدمين أو مرضى مسجلين حالياً.</div>";
            }

            $conn->close(); // إغلاق الاتصال بقاعدة البيانات
            ?>
        </div>

        <div class="admin-footer">  
            <a href="index.html" class="btn-back">العودة للوحة الرئيسية</a>
        </div>
    </div>

    <!-- تضمين الـ CSS بتاق لحالها في الأسفل لتنسيق الجدول والصفحة بالوسط -->
    <style>
        /* إعدادات الخلفية والتوسيط الكامل للوحة التحكم */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f3; 
            color: #2b3a42;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start; /* بدء المحاذاة من الأعلى لراحة قراءة الجداول الطويلة */
            min-height: 100vh;
            box-sizing: border-box;
        }

        /* الحاوية الرئيسية للوحة الأدمين */
        .admin-container {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            max-width: 1000px;
            width: 100%;
            box-sizing: border-box;
            text-align: right;
        }

        .admin-container h2 {
            color: #4a7c59; /* لون أخضر الدعم النفسي */
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 26px;
            text-align: center;
        }

        .admin-container .subtitle {
            color: #68809a;
            font-size: 14px;
            margin-bottom: 30px;
            text-align: center;
        }

        /* تنسيق رسائل التنبيه والنجاح القادمة من الرابط */
        .alert-msg {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
        }

        /* تحسين مرونة الجدول على الشاشات المختلفة */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            margin-bottom: 25px;
        }

        /* التنسيق العصري للجدول */
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.02);
        }

        th {
            background-color: #4a7c59; /* استبدال اللون الأزرق بكودك الأصلي بالأخضر المهدئ لمشروعك */
            color: #ffffff;
            padding: 14px 16px;
            font-weight: 600;
            font-size: 15px;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #eef2f1;
            color: #444444;
            font-size: 14px;
        }

        tr:hover {
            background-color: #f8faf9; /* تأثير خفيف عند تمرير الماوس على الصف */
        }

        /* تنسيق مسميات الأدوار (Badges) */
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        .role-admin {
            background-color: #e3f2fd;
            color: #0d47a1;
        }
        .role-user {
            background-color: #e8f5e9;
            color: #1b5e20;
        }

        /* أزرار الإجراءات (تعديل وحذف) داخل الجدول */
        .btn-action {
            display: inline-block;
            padding: 6px 14px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            transition: background-color 0.2s;
            text-align: center;
        }

        .btn-edit {
            background-color: #68809a;
            color: #ffffff;
        }
        .btn-edit:hover {
            background-color: #546a82;
        }

        .btn-delete {
            background-color: #e07a5f;
            color: #ffffff;
        }
        .btn-delete:hover {
            background-color: #c9654a;
        }

        /* رسالة عدم وجود بيانات */
        .no-data {
            text-align: center;
            padding: 30px;
            background-color: #f9f9f9;
            border-radius: 8px;
            color: #777;
            border: 1px dashed #ccc;
        }

        /* زر العودة أسفل اللوحة */
        .admin-footer {
            text-align: center;
            margin-top: 20px;
        }

        .btn-back {
            display: inline-block;
            padding: 12px 25px;
            background-color: #f0f4f3;
            color: #4a7c59;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            border: 1px solid #4a7c59;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background-color: #4a7c59;
            color: #ffffff;
        }
    </style>

</body>
</html>