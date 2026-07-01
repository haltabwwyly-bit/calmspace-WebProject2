<?php
include("db.php");
require_once "validation.php";

// إضافة خدمة
if(isset($_POST['add_service']))
{
    $service_name = validate($_POST['service_name']);
    $description = validate($_POST['description']);
    $image = $_FILES['image']['name']; /*الاسم الأصلي للصورة*/
    $tmp_name = $_FILES['image']['tmp_name']; /*المسار المؤقت*/

    move_uploaded_file($tmp_name,"uploads/".$image); /*نقل الملف من المكان المؤقت إلى المكان الدائم*/

    $sql = "INSERT INTO services (service_name,description,image) VALUES (?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $service_name, $description, $image);
    $stmt->execute();

    header("Location: services.php");
    exit();
}

// حذف خدمة
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];
    $delete_image = $conn->prepare("SELECT * FROM services WHERE id = ?");
    $delete_image->bind_param("i", $id);
    $delete_image->execute();
    $data = $delete_image->get_result()->fetch_assoc();

    unlink("uploads/".$data['image']);

    $delete = $conn->prepare("DELETE FROM services WHERE id = ?");
    $delete->bind_param("i", $id);
    $delete->execute();

    header("Location: services.php");
    exit();
}

// جلب بيانات التعديل
$edit_data = null;
if(isset($_GET['edit']))
{
    $edit_id = intval($_GET['edit']);
    $edit_query = $conn->prepare("SELECT * FROM services WHERE id = ?");
    $edit_query->bind_param("i", $edit_id);
    $edit_query->execute();
    $edit_data = $edit_query->get_result()->fetch_assoc();
}

// تحديث الخدمة
// نتعامل مع الصورة بشكل اختياري
// إذا اختار المستخدم صورة جديدة او لا بختار نحدث البيانت
if(isset($_POST['update_service']))
{
    $id = validate($_POST['id']);
    $service_name = validate($_POST['service_name']);
    $description = validate($_POST['description']);

    // فحص هل قام المستخدم برفع صورة جديدة؟
    if($_FILES['image']['name'] != "")
    {
        $image = $_FILES['image']['name']; // اسم الصورة
        $tmp_name = $_FILES['image']['tmp_name']; // مسار الصورة
        move_uploaded_file($tmp_name,"uploads/".$image);

        $update = $conn->prepare("UPDATE services SET service_name = ?, description = ?, image = ? WHERE id = ?");
        $update->bind_param("sssi", $service_name, $description, $image, $id);
    }
    else
    {
        $update = $conn->prepare("UPDATE services SET service_name = ?, description = ? WHERE id = ?");
        // "ssi" لتطابق المتغيرات الثلاثة الممررة فقط
        $update->bind_param("ssi", $service_name, $description, $id);
    }

    $update->execute();
    header("Location: services.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الخدمات العلاجية</title>

    <style>
        body{
            margin:0;
            padding:0;
            font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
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
            font-size:32px;
        }

        /* المقدمة */
        .services-intro{
            text-align:center;
            padding:40px 20px;
        }

        .services-intro h2{
            color:#1f4d3a;
            font-size:30px;
            margin-bottom:15px;
        }

        .services-intro p{
            color:#555;
            font-size:17px;
            line-height:2;
            max-width:850px;
            margin:auto;
        }

        /* الفورم */
        .form-box{
            width:90%;
            max-width:650px;
            margin:30px auto;
            background:white;
            padding:30px;
            border-radius:16px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .form-box h2{
            text-align:center;
            color:#1f4d3a;
            margin-bottom:20px;
        }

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

        textarea{
            height:120px;
            resize:none; /*منع المستخدم من تكبير أو تصغير الصندوق*/
        }

        .form-box button{
            width:100%;
            padding:14px;
            border:none;
            background:#1f4d3a;
            color:white;
            font-size:17px;
            border-radius:10px;
            cursor:pointer;
            transition:0.3s;
        }

        .form-box button:hover{
            background:#16382a;
        }

        /* الكروت */
        .cards{
            width:95%;
            margin:40px auto;
            display:grid; /* تقسيم الحاوية إلى أعمدة وصفوف لترتيب العناصر الداخلية*/
            /*تفعيل نظام الشبكة الحديث*/
            grid-template-columns: /*لتحديد عدد الأعمدة وعرض كل عمود في شبكة الـ Grid.*/
            repeat(auto-fit,minmax(300px,1fr)); /*هناك مساحة زائدة بعد توزيع الأعمدة، فإن العناصر ستتمدد بالتساوي لتأخذ هذه المساحة وتملأ الشاشة تماماً بدلاً من ترك فراغ في الجانب.*/
            gap:25px;
        }

        .card{
            background:white;
            border-radius:16px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card img{
            width:100%;
            height:230px;
            object-fit:cover;
        }

        .card-content{
            padding:20px;
        }

        .card-content h3{
            margin-top:0;
            color:#1f4d3a;
            font-size:22px;
        }

        .card-content p{
            color:#555;
            line-height:1.9;
            font-size:15px;
        }

        /* زر اقرأ المزيد */
        .more-btn{
            display:block;
            margin-top:15px;
            background:#1f4d3a;
            color:white;
            padding:10px;
            text-align:center;
            text-decoration:none;
            border-radius:8px;
            transition:0.3s;
        }

        .more-btn:hover{
            background:#16382a;
        }

        /* أزرار */
        .buttons{
            display:flex;
            gap:10px;
            margin-top:15px;
        }

        .edit-btn{
            flex:1;
            background:#2e7d32;
            color:white;
            padding:10px;
            text-align:center;
            text-decoration:none;
            border-radius:8px;
        }

        .delete-btn{
            flex:1;
            background:#c62828;
            color:white;
            padding:10px;
            text-align:center;
            text-decoration:none;
            border-radius:8px;
        }

        /* FAQ */
        .faq-section{
            width:90%;
            margin:60px auto;
        }

        .faq-section h2{
            text-align:center;
            color:#1f4d3a;
            margin-bottom:30px;
            font-size:30px;
        }

        .faq-box{
            background:white;
            padding:20px;
            margin-bottom:20px;
            border-radius:14px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .faq-box h3{
            color:#1f4d3a;
            margin-bottom:10px;
        }

        .faq-box p{
            color:#555;
            line-height:1.8;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>🌱 الخدمات العلاجية</h1>
</div>

<div class="services-intro">
    <h2>الدعم النفسي والاجتماعي</h2>
    <p>
        نقدم مجموعة من الخدمات النفسية والاجتماعية التي تساعد الأفراد على تحسين صحتهم النفسية وتعزيز الاستقرار العاطفي والاجتماعي.
    </p>
</div>

<div class="form-box">
    <h2>
        <?php
        /*اما تعديل خدمة او إضافة خدمة جديدة*/
        if($edit_data)
        {
            echo "تعديل الخدمة";
        }
        else
        {
            echo "إضافة خدمة علاجية";
        }
        ?>
    </h2>

    <form method="POST" enctype="multipart/form-data">
        <?php
        if($edit_data)
        {
        ?>
            <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
        <?php
        }
        ?>

        <select name="service_name" required>
            <option value="">اختر الخدمة</option>
            <option value="الاستشارة النفسية الأولية">الاستشارة النفسية الأولية</option>
            <option value="التوعية بالصحة النفسية">التوعية بالصحة النفسية</option>
            <option value="الدعم الاجتماعي">الدعم الاجتماعي</option>
            <option value="استشر المختصين">استشر المختصين</option>
        </select>

        <textarea name="description" placeholder="وصف الخدمة"><?php if($edit_data) 
            { echo $edit_data['description']; } ?></textarea>

        <input type="file" name="image" <?php if(!$edit_data) { echo "required"; } ?> >

        <?php /* اما تحديث خدمة او اضافة خدمة */ 
        if($edit_data)
        {
        ?>
            <button type="submit" name="update_service">تحديث الخدمة</button>
        <?php
        }
        else
        {
        ?>
            <button type="submit" name="add_service">إضافة الخدمة</button>
        <?php
        }
        ?>
    </form>
</div>

<div class="cards">
    <?php
    $services = mysqli_query($conn, "SELECT * FROM services");
    while($row = mysqli_fetch_assoc($services))
    {
    ?>
        <div class="card">
            <img src="uploads/<?php echo $row['image']; ?>">
            <div class="card-content">
                <h3>🌿 <?php echo $row['service_name']; ?> </h3>
                <p> <?php echo $row['description']; ?> </p>
                <a class="more-btn" href="#">اقرأ المزيد </a>
                <div class="buttons">
                    <a class="edit-btn" href="services.php?edit=<?php echo $row['id']; ?>">تعديل </a>
                    <a class="delete-btn" href="services.php?delete=<?php echo $row['id']; ?>"> حذف </a>
                </div>
            </div>
        </div>
    <?php
    }
    ?>
</div>

<div class="faq-section">
    <h2>❓ الأسئلة الأكثر شيوعاً</h2>
    <div class="faq-box">
        <h3>متى يجب طلب المساعدة النفسية؟</h3>
        <p>عندما تؤثر المشاعر السلبية على الحياة اليومية لفترة طويلة أو تسبب ضغوطاً نفسية مستمرة.</p>
    </div>

    <div class="faq-box">
        <h3>هل الدعم النفسي مهم؟</h3>
        <p>نعم، الدعم النفسي يساعد على تحسين جودة الحياة والتعامل مع الضغوط والمشكلات اليومية.</p>
    </div>

    <div class="faq-box">
        <h3>كيف أتعامل مع القلق والتوتر؟</h3>
        <p>من خلال ممارسة تمارين الاسترخاء، والتنفس العميق، وطلب الدعم عند الحاجة.</p>
    </div>
</div>

<div style="text-align:center; margin:40px 0;">
    <a href="index.html" style="background:#1f4d3a; color:white; padding:14px 25px; text-decoration:none; border-radius:10px; font-size:17px; font-weight:bold; transition:0.3s;">
        ⬅ العودة للرئيسية
    </a> 
</div>

</body>
</html>