<?php
$host='127.0.0.1:3366';
$username='root';
$password='';
$dbname='news';
$con=mysqli_connect($host,$username,$password);

mysqli_select_db($con,$dbname); 
//To select the database

session_start(); //To start the session
/***********************************************/
$news_label="";
$news_detail="";
$news_category="";
$news_image="";

if (isset($_GET['news_id'])) {
  //echo 'get '.$_GET['news_id'];
  $news_id=$_GET['news_id'];

  $stmt = "SELECT * FROM news_tb WHERE id='$news_id';";
  $result=mysqli_query($con,$stmt); 
  while($row = mysqli_fetch_array($result)){
    $news_label=$row['news_label'];
     $news_detail=$row['news_detail'];
     $news_category=$row['news_category'];
     $news_image=$row['news_image'];

  }

}
if(isset($_POST["submit"]) ){
//&& isset($_POST["title"]) && isset($_POST["content"]) && isset($_POST["category"]) ){
 
$title = $_POST['title'];
$content = $_POST['content'];
$news_cat='1';
$n_image='images/'.$_FILES["image"]["name"];
$add_user=1;
$deleted=0;

if(isset($_POST["news_id"]) && isset($_GET['news_id'])){
  $news_id=$_GET['news_id'];

  echo "update ";
  $sql=" UPDATE news_tb SET news_category='$news_cat',
         news_label='$title',
         news_detail='$content',
         news_image='$n_image'
         WHERE id='$news_id';";

           $query=mysqli_query($con,$sql);
    if($query){
      echo "<script type='text/javascript'>alert('تم حفظ خبر  بنجاح');</script>";
    }else{
      echo mysqli_error($con);
    }

}
else{

  
  $sql = "INSERT INTO news_tb(news_category, news_label, news_detail, news_image, add_user, deleted) 
  VALUES ('$news_cat','$title','$content','$n_image','$add_user','$deleted')";
  replace: 
  $query=mysqli_query($con,$sql);
    if($query){
      echo "<script type='text/javascript'>alert('تم اضافة خبر جديد بنجاح');</script>";
    }else{
      echo mysqli_error($con);
    }
  }
  /*
  if ($stmt = mysqli_prepare($con, $sql)) {
    mysqli_stmt_bind_param($stmt, types: $news_cat,$title,$content,$n_image,
    $add_user,$deleted);
} else {
    echo "Error preparing statement: " . mysqli_error($con);
}

  if (mysqli_stmt_execute($stmt)) {
    echo "New record created successfully";
} else {
    echo "Error: " . mysqli_error($conn);
}*/

}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New News Article</title>
    <style>
        .navbar {
  overflow: hidden;
  background-color: #333;
  font-family: Arial, Helvetica, sans-serif;
  
}
.navbar a {
  float: right;
  font-size: 16px;
  color: white;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
}
.navbar a:hover, .dropdown:hover .dropbtn, .dropbtn:focus {
  background-color: red;
}
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: auto;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"],
        textarea,
        input[type="file"],
        input[type="date"] {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
            min-height: 150px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="navbar" dir="rtl"  align="right">
  <a href="Dashborad.php">الرئيسة</a>
  <a href="add_category.php">اضافة فئة</a>
  <a href="show_category.php">عرض الفئات</a>
  <a href="add_news.php">اضافة خبر</a>
  <a href="show_news.php">عرض الأخبار</a>
  <a href="show_deleted_news.php">عرض الأخبار المحذوفة </a>

</div>
    <div class="container">
        <h1> اضافة خبر جديد </h1>
        <form action="#" method="POST" enctype="multipart/form-data"  dir="rtl">
            <label for="title">عنوان الخبر:</label>
            <input type="text" id="title" name="title" required value="<?php echo $news_label;?>">

            <label for="content">تفاصيل الخبر:</label>
            <textarea id="content" name="content" required  ><?php echo $news_detail;?></textarea>

            <label for="author">فئة الخبر:</label>
            <input type="text" id="category" name="category" required value="<?php echo $news_category;?>">


            <label for="image">صورة الخبر:</label>
            <input type="file" id="image" name="image" accept="image/*">
<input type="hidden" name="news_id" id="news_id" value="<?php echo $news_id;?>">

            <button type="submit" id="submit" name="submit"> حفظ</button>
        </form>
    </div>
</body>
</html>