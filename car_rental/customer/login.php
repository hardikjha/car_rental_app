<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM customers WHERE email='$email'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);

    if($row && password_verify($password,$row['password'])){
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_type'] = "customer";
        header("Location: ../available_cars.php");
    }else{
        echo "Invalid Login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Customer Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

<div class="container mt-5">
 <div class="row justify-content-center">
  <div class="col-md-5">

   <div class="card shadow p-4">
    <h3 class="text-center mb-4">Customer Login</h3>

    <form method="POST">

      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <button name="login" class="btn btn-primary w-100">
        Login
      </button>

    </form>

   </div>

  </div>
 </div>
</div>

</body>
</html>
