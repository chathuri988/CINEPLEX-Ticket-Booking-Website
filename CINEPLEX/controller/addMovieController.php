<?php
include_once "../dbconnect.php";

if(isset($_POST['upload'])) {
    // Retrieve form data
    $movieName = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['ticket_price'];
    $category = $_POST['category_id'];
    
    // File upload
    $name = $_FILES['file']['name'];
    $temp = $_FILES['file']['tmp_name'];
    $location = "../uploads/";
    $image = $location . $name;
    
    // Move uploaded file to destination folder
    $target_dir = "../uploads/";
    $finalImage = $target_dir . $name;
    move_uploaded_file($temp, $finalImage);

    // Insert data into database
    $insert = mysqli_query($con, "INSERT INTO movie (name, description, image_url, ticket_price, category_id) 
                VALUES ('$movieName', '$desc', '$image', '$price', '$category')");
 
    if(!$insert) {
        // Display error message
        echo "Error: " . mysqli_error($con);
    } else {
        // Display success message
        echo "Records added successfully.";
    }
}
?>
