<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);


$conn = new mysqli('localhost', 'root', '', 'nada_db');


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $news_id = intval($_POST['news_id']);  
    $title = $conn->real_escape_string($_POST['title']);  
    $category = $conn->real_escape_string($_POST['category']);
    $details = $conn->real_escape_string($_POST['details']);

    
    if (empty($title) || empty($category) || empty($details)) {
        echo "جميع الحقول يجب أن تكون مملوءة!";
        exit();
    }

    
    $sql = "UPDATE news SET title = '$title', category = '$category', details = '$details' WHERE id = $news_id";

    
    if ($conn->query($sql) === TRUE) {
       
        header("Location: view_news.php");
        exit();  
    } else {
        echo "حدث خطأ أثناء التحديث: " . $conn->error;
    }
}


$conn->close();
?>
<form method="POST" action="update_news.php">
    <input type="hidden" name="news_id" value="<?php echo $row['id']; ?>" />
    <!-- باقي الحقول هنا -->
</form>
<?php

echo '<pre>';
var_dump($_POST);
echo '</pre>';