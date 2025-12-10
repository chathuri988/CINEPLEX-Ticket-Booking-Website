 


<?php 
    $id = $_GET['id'];
    $link = mysqli_connect("localhost", "root", "", "cineplex");

    $sql = "DELETE FROM book WHERE book_id = $id"; 

    if ($link->query($sql) === TRUE) {
        header('Location: admin.php');
        exit;
    } else {
        echo "Error deleting record: " . $link->error;
    }
?>