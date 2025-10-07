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


if(isset($_POST["submit"]) ){
//&& isset($_POST["title"]) && isset($_POST["content"]) && isset($_POST["category"]) ){
  
  $category = $_POST['category'];
  
  $sql = "INSERT INTO news_category(cat_name) 
  VALUES ('$category')";
  replace: 
  $query=mysqli_query($con,$sql);
    if($query){
        echo "<script type='text/javascript'>alert('تم اضافة فئة جديدة بنجاح');</script>";
    }else{
      echo mysqli_error($con);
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
        <h1> اضافة الفئات  </h1>
        <form action="#" method="POST" enctype="multipart/form-data"  dir="rtl">
            <label for="title">اسم الفئة :</label>
            <input type="text" id="category" name="category" required>

            
            <button type="submit" id="submit" name="submit">اضافة فئة</button>
        </form>
    </div>
</body>
</html>