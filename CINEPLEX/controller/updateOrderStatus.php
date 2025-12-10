<?php

    include_once "dbconnect.php";
   
    $book_id=$_POST['record'];
    //echo $book_id;
    $sql = "SELECT book_status from book where book_id='$book_id'"; 
    $result=$con-> query($sql);
  //  echo $result;

    $row=$result-> fetch_assoc();
    
   // echo $row["pay_status"];
    
    if($row["book_status"]==0){
         $update = mysqli_query($con,"UPDATE book SET book_status=1 where book_id='$book_id'");
    }
    else if($row["book_status"]==1){
         $update = mysqli_query($con,"UPDATE book SET book_status=0 where book_id='$book_id'");
    }
    
        
 
    // if($update){
    //     echo"success";
    // }
    // else{
    //     echo"error";
    // }
    
?>