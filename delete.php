<?php
include 'connect.php';

$id = $_GET['id'];

$sql = "DELETE FROM players WHERE ID=$id";

mysqli_query($conn,$sql);

header("Location:index.php");
?>