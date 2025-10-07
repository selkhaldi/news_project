<?php

//echo 'dashboard';

$host='127.0.0.1:3366';
$username='root';
$password='';
$dbname='news';
$con=mysqli_connect($host,$username,$password);

mysqli_select_db($con,$dbname); 
//To select the database

session_start(); 
/***********************************************************/
 


?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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

.dropdown {
  float: left;
  overflow: hidden;
}

.dropdown .dropbtn {
  cursor: pointer;
  font-size: 16px;  
  border: none;
  outline: none;
  color: white;
  padding: 14px 16px;
  background-color: inherit;
  font-family: inherit;
  margin: 0;
}

.navbar a:hover, .dropdown:hover .dropbtn, .dropbtn:focus {
  background-color: red;
}

.dropdown-content {
  display: none;
  position:absolute;
  background-color: #f9f9f9;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

.dropdown-content a {
  float: none;
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
  text-align: left;
}

.dropdown-content a:hover {
  background-color: #ddd;
}

.show {
  display: block;
}
table, th, td {
  border: 1px solid black;
}
</style>
</head>
<body style="background-color:white;" dir="rtl">

<div class="navbar" dir="rtl"  align="right">
  <a href="Dashborad.php">الرئيسة</a>
  <a href="add_category.php">اضافة فئة</a>
  <a href="show_category.php">عرض الفئات</a>
  <a href="add_news.php">اضافة خبر</a>
  <a href="show_news.php">عرض الأخبار</a>
  <a href="show_deleted_news.php">عرض الأخبار المحذوفة </a>

</div>

<h1 align="center"> عرض الأخبار المحذوفة  </h1>

<div id="resault" dir="center">
    <?php 
$stmt = "SELECT * FROM news_tb where deleted=1 ";

$result=mysqli_query($con,$stmt); 


  if($result ){
    if(mysqli_num_rows($result) > 0){
        echo "<table style='width:100%'> ";
            echo "<tr>";
                echo "<th>الرقم </th>";
                echo "<th>عنوان الخبر  </th>";
                echo "<th>تفاصيل الخبر  </th>";
                echo "<th>صورة الخبر  </th>";
                echo "<th>حذف الخبر  </th>";
                echo "<th>تعديل الخبر  </th>";


            echo "</tr>";
        while($row = mysqli_fetch_array($result)){
            echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['news_label'] . "</td>";
                echo "<td>" . $row['news_detail'] . "</td>";
                echo "<td>" . $row['news_image'] . "</td>";
                echo "<td> حذف   </td>";
                echo "<td> تعديل  </td>";

            echo "</tr>";
        }
        echo "</table>";
        // Free result set
        mysqli_free_result($result);
    } else{
        echo "No records matching your query were found.";
    }
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
}
    ?>
</div>


<script>
/* When the user clicks on the button, 
toggle between hiding and showing the dropdown content */
function myFunction() {
  document.getElementById("myDropdown").classList.toggle("show");
}

// Close the dropdown if the user clicks outside of it
window.onclick = function(e) {
  if (!e.target.matches('.dropbtn')) {
  var myDropdown = document.getElementById("myDropdown");
    if (myDropdown.classList.contains('show')) {
      myDropdown.classList.remove('show');
    }
  }
}
</script>
</body>
</html>
