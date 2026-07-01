
<?php

include("db.php");

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>المقالات والتوعية النفسية</title>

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
padding:30px;
text-align:center;
color:white;

}



.header h1{

margin:0;
font-size:35px;

}



/* المقدمة */

.intro{

text-align:center;
padding:40px 20px;

}



.intro h2{

color:#1f4d3a;
font-size:30px;

}



.intro p{

color:#555;
line-height:2;
max-width:850px;
margin:auto;
font-size:17px;

}



/* الكروت */

.cards{

width:95%;
margin:40px auto;

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(320px,1fr));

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
height:240px;
object-fit:cover;

}



.card-content{

padding:20px;

}



.card-content h3{

color:#1f4d3a;
margin-top:0;
font-size:24px;

}



.short-text{

color:#555;
line-height:1.9;
font-size:15px;

}



.full-text{

display:none;

margin-top:15px;

color:#444;

line-height:2.2;

font-size:15px;

text-align:justify;

}



/* الزر */

.read-btn{

margin-top:15px;

background:#1f4d3a;

color:white;

padding:12px 18px;

border:none;

border-radius:8px;

cursor:pointer;

font-size:15px;

}



.read-btn:hover{

background:#16382a;

}

</style>

</head>

<body>





<div class="header">

<h1>📝 المقالات والتوعية النفسية</h1>

</div>





<div class="intro">

<h2>مقالات تساعدك على فهم نفسك أكثر</h2>

<p>

نقدم مجموعة من المقالات التوعوية
التي تساعد على تعزيز الصحة النفسية
وتحسين جودة الحياة والتعامل مع الضغوط.

</p>

</div>








<div class="cards">





<?php

$articles = [

[

"title"=>"كيف تتعامل مع القلق والتوتر؟",

"image"=>"images/img1.pg.jpg",

"short"=>"القلق والتوتر من أكثر المشاعر المنتشرة في الحياة اليومية...",

"full"=>"القلق شعور طبيعي قد يمر به أي شخص نتيجة الضغوط اليومية أو التفكير المستمر بالمستقبل. 
لكن عندما يزداد القلق بشكل مبالغ فيه فإنه يؤثر على النوم والتركيز والحياة اليومية.
يمكن التخفيف من القلق من خلال تنظيم الوقت، وممارسة الرياضة، والابتعاد عن التفكير السلبي.
كما يساعد التنفس العميق والاسترخاء على تهدئة الجسم والعقل.
من المهم أيضاً التحدث مع شخص تثق به وعدم كبت المشاعر.
الحفاظ على نمط حياة صحي يساعد بشكل كبير على تحسين الحالة النفسية والتقليل من التوتر اليومي.
وفي حال استمرار القلق لفترة طويلة يجب استشارة مختص نفسي للحصول على المساعدة المناسبة."

],



[

"title"=>"أهمية الصحة النفسية",

"image"=>"images/img2.jpg.jpg",

"short"=>"الصحة النفسية تؤثر على طريقة التفكير والتعامل مع الآخرين...",

"full"=>"الصحة النفسية جزء أساسي من حياة الإنسان ولا تقل أهمية عن الصحة الجسدية.
فعندما يكون الإنسان مستقراً نفسياً يستطيع التعامل مع الضغوط والمشكلات بطريقة أفضل.
كما تساعد الصحة النفسية الجيدة على بناء علاقات اجتماعية ناجحة وزيادة الثقة بالنفس.
ومن الأمور التي تساعد على تحسين الصحة النفسية:
النوم الجيد، والتغذية الصحية، وممارسة الرياضة، والابتعاد عن مصادر التوتر.
كما أن التعبير عن المشاعر وعدم كبتها يساعد على الشعور بالراحة والاستقرار.
الاهتمام بالنفس وتخصيص وقت للراحة والهوايات يساهم بشكل كبير في تحسين المزاج والشعور بالسعادة."

],



[

"title"=>"كيف تتغلب على الضغوط اليومية؟",

"image"=>"images/close-up-businessmen-gathering-hands.jpg",

"short"=>"الضغوط اليومية قد تؤثر على الراحة النفسية والجسدية...",

"full"=>"يواجه الإنسان ضغوطاً يومية متعددة سواء في الدراسة أو العمل أو الحياة الاجتماعية.
ومع تراكم هذه الضغوط قد يشعر الشخص بالإرهاق والتعب النفسي.
لذلك من المهم تعلم طرق التعامل الصحيحة مع الضغوط.
يمكن البدء بتنظيم الوقت ووضع أولويات واضحة للمهام اليومية.
كما أن أخذ فترات راحة قصيرة خلال اليوم يساعد على استعادة النشاط.
ممارسة الهوايات المحببة والجلوس مع العائلة والأصدقاء يساعد أيضاً على تحسين المزاج.
ومن المهم عدم تحميل النفس فوق طاقتها وتجنب التفكير الزائد بالمشكلات.
كلما تعلم الشخص إدارة الضغوط بشكل جيد أصبح أكثر هدوءاً واستقراراً."

],



[

"title"=>"متى يجب زيارة مختص نفسي؟",

"image"=>"images/man-reading-contract-near-agent.jpg",

"short"=>"في بعض الأحيان يحتاج الإنسان إلى طلب المساعدة النفسية...",

"full"=>"زيارة المختص النفسي ليست أمراً مخيفاً كما يعتقد البعض،
بل هي خطوة مهمة للحفاظ على الصحة النفسية.
عندما تستمر مشاعر الحزن أو القلق لفترة طويلة وتؤثر على الحياة اليومية،
فمن الأفضل التحدث مع مختص نفسي.
كما أن فقدان الرغبة بالحياة أو الانعزال المستمر أو صعوبة النوم من العلامات التي تستدعي طلب المساعدة.
المختص النفسي يساعد الشخص على فهم مشاعره والتعامل معها بطريقة صحية.
طلب المساعدة يدل على الوعي والقوة وليس الضعف.
وكلما حصل الشخص على الدعم المناسب بشكل مبكر كانت النتائج أفضل وأسرع."

]

];





foreach($articles as $article)
{

?>





<div class="card">

<img src="<?php echo $article['image']; ?>">



<div class="card-content">

<h3>

<?php echo $article['title']; ?>

</h3>





<p class="short-text">

<?php echo $article['short']; ?>

</p>





<div class="full-text">

<?php echo $article['full']; ?>

</div>





<button class="read-btn"
onclick="toggleText(this)">

اقرأ المزيد

</button>



</div>

</div>





<?php

}

?>

</div>







<script>

function toggleText(button)
{

let text =
button.previousElementSibling;

if(text.style.display === "block")
{

text.style.display = "none";

button.innerHTML = "اقرأ المزيد";

}

else
{

text.style.display = "block";

button.innerHTML = "إخفاء";

}

}

</script>

<!-- 
نهاية كل صفحة لرجوع لصفحة الرئيسة للموقع للتنقل -->
<div style="text-align:center; margin:40px 0;">

<a href="index.html" style="
background:#1f4d3a;
color:white;
padding:14px 25px;
text-decoration:none;
border-radius:10px;
font-size:17px;
font-weight:bold;
transition:0.3s;
">

⬅ العودة للرئيسية


</a>

</div>



</body>

</html>

