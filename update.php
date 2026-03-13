<?php

include "connect.php";

$id = $_POST['id'];
$player_name = $_POST['player_name'];
$username = $_POST['username'];
$rank = $_POST['rank'];
$favorite_agent = $_POST['favorite_agent'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$age = $_POST['age'];
$country = $_POST['country'];
$win_rate = $_POST['win_rate'];
$status = $_POST['status'];
$play_time = $_POST['play_time'];
$join_date = $_POST['join_date'];
$agent = $_POST['agent'];
$region = $_POST['region'];
$matches = $_POST['matches'];
$kills = $_POST['kills'];
$headshot_rate = $_POST['headshot_rate'];

$sql = "UPDATE players SET
player_name='$player_name',
username='$username',
rank='$rank',
favorite_agent='$favorite_agent',
email='$email',
phone='$phone',
gender='$gender',
age='$age',
country='$country',
win_rate='$win_rate',
status='$status',
play_time='$play_time',
join_date='$join_date',
agent='$agent',
region='$region',
matches='$matches',
kills='$kills',
headshot_rate='$headshot_rate'
WHERE ID='$id'";

$result = mysqli_query($conn,$sql);

if($result){
    header("Location:index.php");
    exit();
}else{
    echo "Update Error : " . mysqli_error($conn);
}

?>