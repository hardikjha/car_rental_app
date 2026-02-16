<?php
session_start();
include("config/db.php");

if($_SESSION['user_type']!="customer"){
    header("Location: available_cars.php");
}

if(isset($_POST['rent'])){
    $car_id = $_POST['car_id'];
    $customer_id = $_SESSION['user_id'];
    $start_date = $_POST['start_date'];
    $days = $_POST['days'];

    $sql = "INSERT INTO bookings
            (car_id,customer_id,start_date,number_of_days)
            VALUES
            ('$car_id','$customer_id','$start_date','$days')";

    if(mysqli_query($conn,$sql)){
        echo "Car Booked Successfully! <a href='available_cars.php'>Back</a>";
    }else{
        echo "Booking Failed";
    }
}
?>
