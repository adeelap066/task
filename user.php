<?php

include "connect.php";

if(isset($_POST["submit"])){
    $email = $_POST["email"];
    $username = $_POST["username"];
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];

    $sql = "INSERT INTO users (email, username, firstname, lastname) VALUES ('$email', '$username', '$firstname', '$lastname')";   

    $result = mysqli_query($con, $sql);


    if($result){
        // die("user Inserted");

        header("location: index.php");

    }else{ 
        die(mysqli_error($con));
    }

}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <title>PHP Crud</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-4" style="max-width: 500px;">
  <h2 class="mb-3">Add User</h2>
  <form action="" method="POST">
    <div class="mb-3">
      <label for="email" class="form-label">Email:</label>
      <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" required>
    </div>

    <div class="mb-3">
      <label for="username" class="form-label">Username:</label>

      <input type="text" class="form-control" id="username" placeholder="Enter username" name="username" required>
    </div>

    <div class="mb-3">
      <label for="firstname" class="form-label">First Name:</label>

      <input type="text" class="form-control" id="firstname" placeholder="Enter first name" name="firstname" required>
    </div>

    <div class="mb-3">
      <label for="lastname" class="form-label">Last Name:</label>

      <input type="text" class="form-control" id="lastname" placeholder="Enter last name" name="lastname" required>
    </div>

    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
  </form>
</div>

</body>
</html>