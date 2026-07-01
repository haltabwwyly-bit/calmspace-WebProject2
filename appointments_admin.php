<?php 
include("db.php"); 

// تأكد أن الحذف يتم عندما يضغط المسؤول على رابط الحذف
if(isset($_GET['delete'])) { 
    
    // تحويل القيمة الرقمية إلى عدد صحيح لحماية الموقع
    $id = intval($_GET['delete']); 
    
    // استخدام الـ Prepared Statements لحذف الموعد المحدد فقط
    $sql = "DELETE FROM appointments WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $result = $stmt->execute();
    
    if($result) {
        // إعادة التوجيه الفورية إلى نفس اسم الصفحة الحالية لتحديث الجدول
        header("Location: appointments_admin.php?msg=" . urlencode("تم حذف الموعد بنجاح"));
        exit();
    } else {
        die("فشل الحذف من قاعدة البيانات: " . $conn->error);
    }
} 
?>

<!DOCTYPE html> 
<html lang="ar" dir="rtl"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>إدارة الحجوزات</title> 
    <style> 
        body{ margin:0; padding:0; font-family:Tahoma; background:#f3f7f4; } 
        .header{ background:#1f4d3a; padding:25px; text-align:center; color:white; } 
        .table-box{ width:95%; margin:40px auto; background:white; padding:25px; border-radius:18px; box-shadow:0 5px 15px rgba(0,0,0,0.08); overflow-x:auto; } 
        table{ width:100%; border-collapse:collapse; } 
        table th{ background:#1f4d3a; color:white; padding:15px; } 
        table td{ padding:15px; text-align:center; border-bottom:1px solid #ddd; } 
        .delete-btn{ background:#c62828; color:white; padding:10px 15px; text-decoration:none; border-radius:8px; } 
        .delete-btn:hover{ background:#8e0000; } 
        .back{ text-align:center; margin:40px 0; } 
        .back a{ background:#1f4d3a; color:white; padding:14px 25px; text-decoration:none; border-radius:10px; font-size:17px; font-weight:bold; } 
        .alert-msg { width: 95%; margin: 20px auto 0 auto; padding: 15px; background: #d4edda; color: #155724; border-radius: 8px; text-align: center; font-weight: bold; }
    </style> 
</head> 
<body> 
    <div class="header"> 
        <h1>📋 حجوزات المرضى</h1> 
    </div> 

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert-msg">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div class="table-box"> 
        <table> 
            <tr> 
                <th>رقم الحجز</th> 
                <th>اسم المستخدم</th> 
                <th>تاريخ الموعد</th> 
                <th>الملاحظات</th> 
                <th>حذف</th> 
            </tr> 
            <?php 
            //   جلب البيانات وعرضها فى جدول الادمن
            $sql = "SELECT appointments.id AS app_id, appointments.appointment_date, appointments.notes, users.fullname 
                    FROM appointments 
                    INNER JOIN users ON appointments.user_id = users.id"; 
            
            $result = mysqli_query($conn, $sql); 
            while($row = mysqli_fetch_assoc($result)) { 
            ?> 
            <tr> 
                <td> <?php echo $row['app_id']; ?> </td> 
                <td> <?php echo $row['fullname']; ?> </td> 
                <td> <?php echo date("d / m / Y", strtotime($row['appointment_date'])); ?> </td> 
                <td> <?php echo $row['notes']; ?> </td> 
                <td> 
                    <a class="delete-btn" onclick="return confirm('هل أنت متأكد من حذف هذا الموعد؟')" href="appointments_admin.php?delete=<?php echo $row['app_id']; ?>"> حذف </a> 
                </td> 
            </tr> 
            <?php } ?> 
        </table> 
    </div> 
    <div class="back"> 
        <a href="admin.php"> ⬅ العودة للرئيسية </a> 
    </div> 
</body> 
</html>