<?php
session_start();
include("../config/db.php");

if($_SESSION['user_type'] != "agency"){
    header("Location: ../index.php");
}

$agency_id = $_SESSION['user_id'];

$sql = "SELECT customers.name,
               cars.vehicle_model,
               cars.vehicle_number,
               bookings.start_date,
               bookings.number_of_days
        FROM bookings
        JOIN customers ON bookings.customer_id = customers.id
        JOIN cars ON bookings.car_id = cars.id
        WHERE cars.agency_id = '$agency_id'";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>

<head>
<title>View Bookings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-dark bg-dark px-4">
  <span class="navbar-brand">Agency Panel</span>

  <div>
    <a href="add_car.php" class="btn btn-success btn-sm">Add Car</a>
    <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-5">

<h3 class="text-center text-success mb-4">My Car Bookings</h3>

<div class="card shadow p-3">

<table class="table table-bordered table-hover">

<tr class="table-dark">
  <th>Customer Name</th>
  <th>Car Model</th>
  <th>Car Number</th>
  <th>Start Date</th>
  <th>Days</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
  <td><?php echo $row['name']; ?></td>
  <td><?php echo $row['vehicle_model']; ?></td>
  <td><?php echo $row['vehicle_number']; ?></td>
  <td><?php echo $row['start_date']; ?></td>
  <td><?php echo $row['number_of_days']; ?></td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>
