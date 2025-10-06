<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);


$host = 'localhost';
$dbname = 'nada_db';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['news_id_delete'])) {
    $news_id = intval($_GET['news_id_delete']); 
   
  $sql = "UPDATE news SET deleted = 1 WHERE id = $news_id";
   //echo $news_id;
    if ($conn->query($sql) === TRUE) {
     header("Location: view_news.php"); 
     exit();
    } else {
     echo "خطأ في الحذف: " . $conn->error;
    }
} else {
    echo "معرف الخبر مفقود!";
}

$conn->close();
?>