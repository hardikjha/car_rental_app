<?php
session_start();
include("config/db.php");

$result = mysqli_query($conn,"SELECT * FROM cars");
?>

<!DOCTYPE html>
<html>

<head>
<title>Available Cars</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-dark bg-dark px-4">
  <span class="navbar-brand">Car Rental System</span>

  <div>
    <?php if(isset($_SESSION['user_type'])){ ?>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    <?php } ?>
  </div>
</nav>

<div class="container mt-5">

<h3 class="text-center text-primary mb-4">Available Cars</h3>

<div class="card shadow p-3">

<table class="table table-bordered table-hover align-middle">

<tr class="table-primary">
  <th>Model</th>
  <th>Number</th>
  <th>Seats</th>
  <th>Rent / Day</th>
  <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>

<td><?php echo $row['vehicle_model']; ?></td>
<td><?php echo $row['vehicle_number']; ?></td>
<td><?php echo $row['seating_capacity']; ?></td>
<td>₹<?php echo $row['rent_per_day']; ?></td>

<td>

<?php if(isset($_SESSION['user_type']) && $_SESSION['user_type']=="customer"){ ?>

<form method="POST" action="rent_car.php" class="d-flex gap-2">

<input type="hidden" name="car_id" value="<?php echo $row['id']; ?>">

<input type="date" name="start_date" class="form-control" required>

<select name="days" class="form-select">
<?php for($i=1;$i<=10;$i++){ ?>
<option value="<?php echo $i; ?>"><?php echo $i; ?> Days</option>
<?php } ?>
</select>

<button name="rent" class="btn btn-success">
Rent
</button>

</form>

<?php } elseif(!isset($_SESSION['user_type'])) { ?>

<a href="customer/login.php" class="btn btn-primary btn-sm">
Login to Rent
</a>

<?php } else { ?>

<span class="text-danger fw-semibold">
Agencies cannot rent cars
</span>

<?php } ?>

</td>

</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>
