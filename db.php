 
 <?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$user = "root";
$pass = ""; 
$dbname="cooking_db";
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("<div style='color:red; font-family:sans-serif;'>
            <h3>عفواً! فشل الاتصال بقاعدة البيانات:</h3>" . $conn->connect_error . "
         </div>");
}

$conn->set_charset("utf8mb4");
?>