<?php

include "connect.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>PHP Crud</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-3">
  <h2>Users</h2>
  <a class="btn btn-primary mb-3" href="user.php">Add user</a>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>#</th>
        <th>Email</th>
        <th>Username</th>
        <th>Firstname</th>
        <th>Lastname</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>

        <?php 
        $sql = "SELECT * FROM users";
        $result = mysqli_query($con, $sql);

        if($result){
            while($row = mysqli_fetch_assoc($result)){
                $id = $row['id'];
                $email = $row['email'];
                $username = $row['username'];
                $firstname = $row['firstname'];
                $lastname = $row['lastname'];

                echo "<tr>
                    <td>$id</td>
                    <td>$email</td>
                    <td>$username</td>
                    <td>$firstname</td> 
                    <td>$lastname</td>        
                    <td>
                        <a class='btn btn-primary btn-sm' href='edit.php?id=$id'>Edit</a>
                        <a class='btn btn-danger btn-sm' href='delete.php?id=$id'>Delete</a>
                    </td>
                  </tr>";
            }
        } else {
            die(mysqli_error($con));
        }
        ?>

    </tbody>
  </table>
</div>

</body>
</html>