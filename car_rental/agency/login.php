<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM agencies WHERE email='$email'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);

    if($row && password_verify($password,$row['password'])){
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_type'] = "agency";
        header("Location: add_car.php");
    }else{
        echo "Invalid Login!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Agency Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container page-center">
  <div class="col-md-5">

    <div class="card shadow p-4">

      <h3 class="text-center text-success mb-4">Agency Login</h3>

      <form method="POST">

        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>

        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button name="login" class="btn btn-success w-100">
          Login
        </button>

      </form>

    </div>

  </div>
</div>

</body>
</html>

