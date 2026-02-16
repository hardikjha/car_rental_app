<?php
session_start();
include("../config/db.php");

if($_SESSION['user_type'] != "agency"){
    header("Location: ../index.php");
}

if(isset($_POST['add_car'])){
    $model = $_POST['model'];
    $number = $_POST['number'];
    $seats = $_POST['seats'];
    $rent = $_POST['rent'];
    $agency_id = $_SESSION['user_id'];

    $sql = "INSERT INTO cars 
            (agency_id,vehicle_model,vehicle_number,seating_capacity,rent_per_day)
            VALUES
            ('$agency_id','$model','$number','$seats','$rent')";

    if(mysqli_query($conn,$sql)){
        echo "Car Added Successfully!";
    }else{
        echo "Error Adding Car";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Add New Car</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-dark bg-dark px-4">
  <span class="navbar-brand">Agency Panel</span>
  <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
</nav>

<div class="container page-center">

  <div class="col-md-6">

    <div class="card shadow p-4">

      <h3 class="text-center text-success mb-4">Add New Car</h3>

      <form method="POST">

        <div class="mb-3">
          <input type="text" name="model" class="form-control" placeholder="Vehicle Model" required>
        </div>

        <div class="mb-3">
          <input type="text" name="number" class="form-control" placeholder="Vehicle Number" required>
        </div>

        <div class="mb-3">
          <input type="number" name="seats" class="form-control" placeholder="Seating Capacity" required>
        </div>

        <div class="mb-3">
          <input type="number" name="rent" class="form-control" placeholder="Rent Per Day" required>
        </div>

        <button name="add_car" class="btn btn-success w-100">
          Add Car
        </button>

      </form>

    </div>

  </div>

</div>

</body>
</html>
