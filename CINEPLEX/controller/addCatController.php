<?php
include_once "../dbconnect.php";


if(isset($_POST['record'])) {
    $c_id = $_POST['record'];
    
    // Add a WHERE clause to specify which category to delete
    $query = "DELETE FROM movie_category WHERE category_id = '$c_id'";
    $data = mysqli_query($con, $query);

    if($data) {
        echo "Category Item Deleted";
    } else {
        echo "Error: " . mysqli_error($con); // Print MySQL error message
    }
} else {
    echo "Record parameter not set";
}
?>
