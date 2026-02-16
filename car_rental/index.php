<!DOCTYPE html>
<html>
<head>
<title>Car Rental System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Car Rental Agency System</h1>
        <p class="text-muted">Rent cars easily or manage your rental business</p>
    </div>

    <div class="row justify-content-center">

        
        <div class="col-md-4">
            <div class="card shadow p-4 text-center">
                <h4>Customer</h4>
                <p>Register or login to rent cars</p>

                <a href="customer/register.php" class="btn btn-primary w-100 mb-2">Register</a>
                <a href="customer/login.php" class="btn btn-outline-primary w-100">Login</a>
            </div>
        </div>

        
        <div class="col-md-4">
            <div class="card shadow p-4 text-center">
                <h4>Car Rental Agency</h4>
                <p>Manage cars and view bookings</p>

                <a href="agency/register.php" class="btn btn-success w-100 mb-2">Register</a>
                <a href="agency/login.php" class="btn btn-outline-success w-100">Login</a>
            </div>
        </div>

    </div>

</div>

</body>
</html>
