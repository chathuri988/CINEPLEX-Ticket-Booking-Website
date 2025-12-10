<?php

    include_once "../dbconnect.php";
    
    $m_id=$_POST['record'];
    $query="DELETE FROM movie where id='$m_id'";

    $data=mysqli_query($con,$query);

    if($data){
        echo"movie Deleted";
    }
    else{
        echo"Not able to delete";
    }
    
?>