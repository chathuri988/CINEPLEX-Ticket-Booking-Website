<?php
if(isset($_POST['submit']))
{
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbName="cineplex";
        $link = new mysqli($servername, $username, $password, $dbName);
        $sql = "INSERT INTO booking_details (  movie_name,
                                            bookingUsername,
                                            bookingPNumber,
                                            quantity,
                                            ticket_price,
                                            booking_date,
                                            booking_time)
                VALUES ('".$_POST["m_name"]."',
                        '".$_POST["user_name"]."',
                        '".$_POST["pNumber"]."',
                        '".$_POST["qty"]."',
                        '".$_POST["price"]."',
                        '".$_POST["date"]."',
                        '".$_POST["time"]."' )";
                        }
        mysqli_close($link);
?>