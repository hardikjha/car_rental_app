<?php
include("../config/db.php");

if(isset($_POST['register'])){
    $name = $_POST['agency_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO agencies (agency_name,email,password)
            VALUES ('$name','$email','$password')";

    if(mysqli_query($conn,$sql)){
        echo "Agency Registered Successfully. <a href='login.php'>Login</a>";
    }else{
        echo "Email already exists!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Agency Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container page-center">
  <div class="col-md-5">

    <div class="card shadow p-4">

      <h3 class="text-center text-success mb-4">Agency Registration</h3>

      <form method="POST">

        <div class="mb-3">
          <input type="text" name="agency_name" class="form-control" placeholder="Agency Name" required>
        </div>

        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>

        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button type="submit" name="register" class="btn btn-success w-100">
          Register
        </button>

      </form>

    </div>

  </div>
</div>

</body>
</html>

