<?php
    include_once "../dbconnect.php";

    // Retrieve data from the POST request
    $m_id = $_POST['movie_id'];
    $m_name = $_POST['name'];
    $m_desc = $_POST['description'];
    $t_price = $_POST['ticket_price'];
    $category = $_POST['category_id'];

    // Check if a new image file has been uploaded
    if(isset($_FILES['newImage'])) {
        $location = "uploads/";
        $img = $_FILES['newImage']['name'];
        $tmp = $_FILES['newImage']['tmp_name'];
        $dir = 'uploads/';
        $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
        $valid_extensions = array('jpeg', 'jpg', 'png', 'gif', 'webp');
        $image = rand(1000,1000000) . "." . $ext;
        $final_image = $location . $image;
        
        // Check if the file extension is valid
        if (in_array($ext, $valid_extensions)) {
            move_uploaded_file($tmp, $dir . $image);
        }
    } else {
        // If no new image is uploaded, use the existing image URL
        $final_image = $_POST['existingImage'];
    }

    // Update movie details in the database
    $updateItem = mysqli_query($con, "UPDATE movie SET 
        name = '$m_name', 
        description = '$m_desc', 
        ticket_price = '$t_price',
        category_id = '$category',
        image_url = '$final_image'
        WHERE movie_id = '$m_id'"
    );

    // Check if the update was successful
    if($updateItem) {
        echo "true";
    } else {
        echo "Error: " . mysqli_error($con);
    }
?>
