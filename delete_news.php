<?php 
$host='127.0.0.1:3366';
$username='root';
$password='';
$dbname='news';
$con=mysqli_connect($host,$username,$password);

mysqli_select_db($con,$dbname); 
//To select the database

session_start(); 
/***********************************************************/

// Check if the request method is POST (or GET if you used GET in AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Access data sent from the AJAX request
    $news_id = $_POST['news_id'];

    $sql="update news_tb set deleted=1 where id='$news_id';";
    if (mysqli_query($con, $sql)) {
        $result="تم حذف الخبر بنجاح";
        } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }

    // Execute your PHP code here
    // For example, perform a database operation, file manipulation, etc.

    // Send a response back to the client-side JavaScript
    echo $result;
} else {
    echo "Invalid request method.";
}
?>