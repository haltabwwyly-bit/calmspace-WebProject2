<?php

include("db.php");
require_once "validation.php";
$success = "";


// إضافة الرسالة للداتا بيز

if(isset($_POST['send_message']))
{

$fullname = validate($_POST['fullname']);

$email = validate_email($_POST['email']);
if (!$email){ //هنا يتم التحقق من صحة الايميل اذا كان غير صحيح يتم ارجاع المستخدم لصفحة التسجيل مع رسالة خطأ
      header("location:contacts.php?error=invalidEmail");
      exit();
     }

$message = validate($_POST['message']);

$sql = "INSERT INTO contacts
(fullname,email,message) VALUES (?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $fullname, $email, $message);
$stmt->execute();

$success = "✅ تم إرسال رسالتك بنجاح، سيتم التواصل معك قريباً.";

}

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>اتصل بنا | CalmSpace</title>


<style>

body{

margin:0; 
padding:0;

font-family:'Segoe UI', Tahoma ,Geneva ,Verdana, sans-serif;

background:#f3f7f4;

}



/* الهيدر */

.header{

background:#1f4d3a;

padding:25px;

text-align:center;

color:white;

}

.header h1{

margin:0;

font-size:38px;

}

/* العنوان */

.top-title{

text-align:center;

padding:50px 20px 20px;

}

.top-title h2{

font-size:42px;

color:#1f4d3a;

margin-bottom:10px;

}

.top-title p{

font-size:18px;
color:#555;
line-height:2;

}


/* الحاوية */

.contact-container{

width:90%;

max-width:1200px;

margin:40px auto;

display:grid;

grid-template-columns: /*تفعيل نظام الشبكة الحديث
 تقسيم الحاوية إلى أعمدة وصفوف لترتيب العناصر الداخلية*/
repeat(auto-fit,minmax(350px,1fr)); /*الترتيب التلقائي*/

gap:30px;/*مسافة  بمقدار 30 بكسل بين الأعمدة*/

align-items:start;/*تبدأ جميع العناصر من أعلى نقطة في الصف ولا تتمدد بشكل إجباري*/

}

/* الفورم */

.form-box{

background:white;

padding:30px;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,0.08);

}

.form-box h3{

margin-top:0;

color:#1f4d3a;

font-size:28px;

text-align:center;

margin-bottom:20px;

}

.form-box input,
.form-box textarea{

width:100%;

padding:14px;

margin-bottom:18px;

border:1px solid #ccc;

border-radius:10px;

box-sizing:border-box;

font-size:15px;

outline:none; /*بإخفاء الإطار الخارجي*/

transition:0.3s;/*مسؤولة عن النعومة والحركة (الأنيميشن).*/

}

.form-box input:focus,
.form-box textarea:focus{

border-color:#1f4d3a;

box-shadow:0 0 8px rgba(31,77,58,0.2);

}

textarea{

height:170px;
resize:none;

}

.form-box button{

width:100%;

padding:14px;

border:none;

background:#1f4d3a;

color:white;

font-size:18px;

border-radius:10px;

cursor:pointer;

transition:0.3s;

}

.form-box button:hover{

background:#16382a;

}

/* رسالة النجاح */

.success{

background:#d4edda;

color:#155724;

padding:15px;

border-radius:10px;

margin-bottom:20px;

text-align:center;

font-size:16px;

}

/* كلاس رسالة الخطأ الجديد */
.invalidEmail {
    background-color: #f77e8b; /* خلفية حمراء */
    color: #ffffff;            /* نص أبيض */
    padding: 8px 15px;         /* مسافات داخلية متناسقة */
    border-radius: 10px;       /* حواف دائرية نفس ستايل الموقع */
    font-size: 20px;           /* حجم الخط */
    display: block;            /* لتأخذ السطر بالكامل */
    margin-bottom: 15px;       /* مسافة بينها وبين الحقل الأسفل منها */
    text-align: center;        /* محاذاة النص في المنتصف */
    
}

/* معلومات التواصل */

.info-box{

display:flex; /*الصندوق المرن ترتيب وتوزيع العناصر التي بداخلها بسهولة*/

flex-direction:column;/*بترتيب العناصر مرتبة عموديًا (فوق بعضها البعض)*/

gap:20px;/*يحدد المسافة أو الفراغ بين العناصر*/

}

/* الكروت */

.info-card{

background:white;

padding:25px;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,0.08);

transition:0.3s;

}

.info-card:hover{

transform:translateY(-5px);

}



.info-card h4{

margin-top:0;

font-size:24px;

color:#1f4d3a;

margin-bottom:10px;

}

.info-card p{

margin:0;

font-size:17px;

color:#555;

line-height:2;

}



/* الفوتر */

.footer{

margin-top:50px;

background:#1f4d3a;

color:white;

text-align:center;

padding:18px;

font-size:15px;

}

</style>

</head>

<body>

<div class="header">

<h1>📩 اتصل بنا</h1>

</div>


<div class="top-title">

<h2>نحن هنا للاستماع إليك</h2>

<p>
إذا كان لديك أي استفسار أو تحتاج إلى دعم نفسي أو اجتماعي، يمكنك التواصل معنا بكل خصوصية وأمان.
</p>

</div>

<div class="contact-container">
<div class="form-box">

<h3>إرسال رسالة</h3>


<?php

if($success != "") /* إذا كان المتغير $success يحتوي على نص
                      عرض رسالة نجاح للمستخدم*/
{

?>

<div class="success">

<?php echo $success; ?>

</div>

<?php

}

?>



<form method="POST">
<?php 
if (isset($_GET['error'])) {
    // تم وضع نص الخطأ داخل div يحمل كلاس الجمالية والتنسيق الأحمر
    echo '<div class="invalidEmail">' . validate($_GET['error']) . '</div>'; 
} 
?>

<input type="text" name="fullname" placeholder="الاسم الكامل"
required>

<input type="text" name="email" placeholder="البريد الإلكتروني"
required>

<textarea
name="message" placeholder="اكتب رسالتك هنا..." required></textarea>

<button type="submit" name="send_message">

إرسال الرسالة

</button>

</form>
</div>

<div class="info-box">

<div class="info-card">

<h4>📍 العنوان</h4>

<p>
فلسطين - غزة   
مركز CalmSpace للدعم النفسي والاجتماعي
</p>
</div>


<div class="info-card">

<h4>📧 البريد الإلكتروني</h4>

<p>calmspace@gmail.com </p>

</div>

<div class="info-card">

<h4>📞 رقم التواصل</h4>

<p> 0597531051 </p>

</div>


<div class="info-card">

<h4>⏰ ساعات العمل</h4>

<p>
من السبت إلى الخميس  
من الساعة 9 صباحاً حتى 5 مساءً
</p>

</div>
</div>

</div>

<div style="text-align:center;
 margin:40px 0;">

<a href="index.html" 
style="
background:#1f4d3a;
color:white;
padding:14px 25px;
text-decoration:none;
border-radius:10px;
font-size:17px;
font-weight:bold;
transition:0.3s;
">

⬅   العودة للرئيسية

</a>

</div>

<div class="footer">

جميع الحقوق محفوظة © CalmSpace 2026

</div>




</body>

</html>