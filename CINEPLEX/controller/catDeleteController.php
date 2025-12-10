<?php
/*
    include_once "dbconnect.php";
    
    $c_id=$_POST['record'];
    $query="DELETE FROM movie_category where category_id='$c_id'";

    $data=mysqli_query($con,$query);

    if($data){
        echo"Category Item Deleted";
    }
    else{
        echo"Not able to delete";
    }
    */
 ?>

<?php
include_once "dbconnect.php";

if(isset($_POST['record'])) {
    $c_id = $_POST['record'];
    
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
 

