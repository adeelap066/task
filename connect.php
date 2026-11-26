<?php

$con = new mysqli("localhost", "root", "", "app");

if(!$con){
    die(mysqli_error($con));
}

?>