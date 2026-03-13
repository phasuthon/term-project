<?php
include 'connect.php';

$name = $_POST['player_name'];
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$age = $_POST['age'];
$country = $_POST['country'];
$agent = $_POST['favorite_agent'];
$rank = $_POST['rank'];
$win = $_POST['win_rate'];
$time = $_POST['play_time'];
$date = $_POST['join_date'];
$status = $_POST['status'];
$agent = $_POST['agent'];
$region = $_POST['region'];
$matches = $_POST['matches'];
$kills = $_POST['kills'];
$headshot_rate = $_POST['headshot_rate'];

$sql = "INSERT INTO players 
(player_name,username,rank,win_rate,status,agent,region,matches,kills,headshot_rate)

VALUES
('$name','$username','$rank','$win_rate','$status','$agent','$region','$matches','$kills','$headshot_rate')";
mysqli_query($conn,$sql);

header("Location:index.php");
?>