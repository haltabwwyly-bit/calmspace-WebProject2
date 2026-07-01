<?php

include("db.php");

$success = "";
require_once "validation.php";


// إضافة موعد

if(isset($_POST['add_appointment']))
{

$user_id = validate($_POST['user_id']);

$appointment_date = validate($_POST['appointment_date']);

$notes = validate($_POST['notes']);

$sql = "INSERT INTO appointments (user_id,appointment_date,notes)
VALUES (?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $user_id, $appointment_date, $notes);
$stmt->execute();

$success = "✅ تم حجز الموعد بنجاح";

}

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>حجز موعد</title>

<style>

body{

margin:0;
padding:0;

font-family:'Segoe UI',
Tahoma,
Geneva,
Verdana,
sans-serif;

background:#f3f7f4;

}



/* الهيدر */

.header{

background:#1f4d3a;

padding:25px;

text-align:center;

color:white;

}



/* الفورم */

.form-box{

width:90%;

max-width:600px;

margin:40px auto;

background:white;

padding:30px;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,0.08);

}



.form-box h2{

text-align:center;

color:#1f4d3a;

margin-bottom:25px;

}



/* الحقول */

.form-box input,
.form-box textarea,
.form-box select{

width:100%;

padding:14px;

margin-bottom:18px;

border:1px solid #ccc;

border-radius:10px;

box-sizing:border-box;

font-size:15px;

}



input[type="date"]{

direction:rtl;

text-align:right;

}



textarea{

height:120px;

resize:none;

}



/* الزر */

.form-box button{

width:100%;

padding:14px;

border:none;

background:#1f4d3a;

color:white;

font-size:17px;

border-radius:10px;

cursor:pointer;

}



.form-box button:hover{

background:#16382a;

}



/* النجاح */

.success{

background:#d4edda;

color:#155724;

padding:15px;

border-radius:10px;

margin-bottom:20px;

text-align:center;

}



/* العودة */

.back{

text-align:center;

margin:40px 0;

}



.back a{

background:#1f4d3a;

color:white;

padding:14px 25px;

text-decoration:none;

border-radius:10px;

font-size:17px;

font-weight:bold;

}

</style>

</head>

<body>



<div class="header">

<h1>📅 حجز موعد</h1>

</div>

<div class="form-box">

<h2>احجز موعدك الآن</h2>



<?php

if($success != "")
{

?>

<div class="success">

<?php echo $success; ?>

</div>

<?php

}

?>

<form method="POST">

<select name="user_id" required>

<option value="">اختر المستخدم</option>

<?php

$users = mysqli_query($conn,"SELECT * FROM users");

while($user = mysqli_fetch_assoc($users))
{

?>

<option value="<?php echo $user['id']; ?>">

<?php echo $user['fullname']; ?>

</option>

<?php

}

?>

</select>





<input type="date" name="appointment_date" required>
<?php if (isset($_GET['error'])) echo validate($_GET['error']) . "<br>" ; ?>

<textarea name="notes" placeholder="ملاحظات الموعد"></textarea>


<button type="submit"
name="add_appointment"> تأكيد الحجز

</button>

</form>

</div>


<div class="back">

<a href="index.html"> ⬅ العودة للرئيسية

</a>

</div>

</body>

</html>