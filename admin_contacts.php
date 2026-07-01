<?php

include("db.php");

// حذف الرسالة

if(isset($_GET['delete']))
{

$id = $_GET['delete'];

$stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_contacts.php");

}

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>رسائل التواصل</title>

<style>

body{

margin:0;
padding:0;
font-family:Tahoma;
background:#f3f7f4;

}

/* الهيدر */

.header{

background:#1f4d3a;
padding:25px;
text-align:center;
color:white;

}



/* الجدول */

.table-box{

width:95%;

margin:40px auto;

background:white;

padding:25px;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,0.08);

overflow-x:auto;/*شريط التمرير الأفقي*/

}

table{

width:100%;

border-collapse:collapse;/*تتحكم في شكل الحدود*/

}

table th{

background:#1f4d3a;

color:white;

padding:15px;

}

table td{

padding:15px;

text-align:center;

border:1px solid #ddd;

line-height:1.8;

}

/* زر الحذف */

.delete-btn{

background:#c62828;

color:white;

padding:10px 15px;

text-decoration:none;

border-radius:8px;

}

.delete-btn:hover{

background:#a61c1c;

}

</style>

</head>

<body>



<div class="header">

<h1>📨 رسائل التواصل</h1>

</div>

<div class="table-box">

<table>

<tr>
<th>الرقم</th>  <th>الاسم</th>  <th>البريد الإلكتروني</th>

<th>الرسالة</th> <th>حذف</th>
</tr>

<?php

$contacts = mysqli_query($conn,
"SELECT * FROM contacts");

while($row = mysqli_fetch_assoc($contacts))/*بسحب سطر واحد (صف) من البيانات في كل مرة وتحويله إلى "مصفوفة ترابطية"*/
{

?>

<tr>

<td> <?php echo $row['id']; ?> </td>

<td> <?php echo $row['fullname']; ?> </td>

<td> <?php echo $row['email']; ?> </td>

<td> <?php echo $row['message']; ?> </td>

<td> <a class="delete-btn"

href="admin_contacts.php?delete=<?php echo $row['id']; ?>">

حذف </a> </td> </tr>

<?php
}

?>

</table>

</div>



</body>

</html>