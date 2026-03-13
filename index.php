<?php
include 'connect.php';
if(isset($_GET['search'])){
$search = $_GET['search'];
$sql = "SELECT * FROM players WHERE player_name LIKE '%$search%'";
}else{
$sql = "SELECT * FROM players";
}
$result = mysqli_query($conn,$sql);
?>
<head>
<title>Valorant Player System</title>
<link rel="stylesheet" href="style.css">
</head>
<?php

// นับจำนวนผู้เล่นทั้งหมด
$total_sql = "SELECT COUNT(*) as total FROM players";
$total_result = mysqli_query($conn,$total_sql);
$total_row = mysqli_fetch_assoc($total_result);
$total_players = $total_row['total'];

// นับ Pro Player
$pro_sql = "SELECT COUNT(*) as pro FROM players WHERE rank='Radiant'";
$pro_result = mysqli_query($conn,$pro_sql);
$pro_row = mysqli_fetch_assoc($pro_result);
$pro_players = $pro_row['pro'];

// ค่า Win Rate เฉลี่ย
$avg_sql = "SELECT AVG(win_rate) as avg_win FROM players";
$avg_result = mysqli_query($conn,$avg_sql);
$avg_row = mysqli_fetch_assoc($avg_result);
$avg_win = round($avg_row['avg_win']);

?>

<h2>Valorant  Player System</h2>

<div class="dashboard">

<div class="card">
<h3>Total Players</h3>
<p><?php echo $total_players; ?></p>
</div>

<div class="card">
<h3>Pro Players</h3>
<p><?php echo $pro_players; ?></p>
</div>

<div class="card">
<h3>Average Win Rate</h3>
<p><?php echo $avg_win; ?>%</p>
</div>

</div>

<style>
body{
    background-color:#0f1923;
    color:white;
    font-family:Arial;
}

table{
margin-top:15px;
}

h2{
    color:#ff4655;
}

table{
    border-collapse:collapse;
    width:80%;
    background:#1f2733;
}

th{
    background:#ff4655;
    color:white;
}

td,th{
    padding:10px;
    text-align:center;
    border:1px solid #444;
}

tr:hover{
    background:#2c3440;
}

a{
    color:#ff4655;
    text-decoration:none;
}

a:hover{
    text-decoration:underline;
}

.add-btn{
    display:inline-block;
    margin-bottom:15px;
}

.search-box{
    margin-bottom:15px;
}

.fire{
    color:orange;
    font-weight:bold;
}

.win-bar{
    width:100%;
    background:#2a2a2a;
    border-radius:8px;
    overflow:hidden;
}

.win-fill{
    height:20px;
    background:#ff4655;
    text-align:center;
    color:white;
    font-size:12px;
    line-height:20px;
}

.dashboard{
display:flex;
gap:20px;
margin:20px 0;
}

.card{
background:#1f2733;
padding:20px;
border-radius:10px;
color:white;
width:200px;
text-align:center;
box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

.card h3{
color:#ff4655;
margin-bottom:10px;
}

.card p{
font-size:24px;
font-weight:bold;
}

body{
    background-image: url("images/tumblr_209d69fb39e3db46adba91b897bdb035_264813f7_540.webp");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

</style>

<a href="add.php" class="add-btn"style="background:#ff4655;padding:8px 15px;border-radius:5px;color:white;">
➕ เพิ่มผู้เล่น
</a>
<form method="GET">
<input type="text" name="search" placeholder="ค้นหาผู้เล่น..."
style="padding:6px;border-radius:5px;border:none;">
<button type="submit">ค้นหา</button>
</form>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Username</th>
<th>Rank</th>
<th>Win Rate</th>
<th>Status</th>
<th>Agent</th>
<th>Region</th>
<th>Matches</th>
<th>Kills</th>
<th>K/D</th>
<th>HS Rate</th>
<th>Action</th>
</tr>

<?php
$i = 1;
while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $i++; ?></td>
<td><?php echo $row['player_name']; ?></td>
<td><?php echo $row['username']; ?></td>
<td>
<?php

$rank = $row['rank'];

if($rank == "Iron"){
    echo "<span style='color:gray;'>Iron</span>";
}
elseif($rank == "Bronze"){
    echo "<span style='color:#cd7f32;'>Bronze</span>";
}
elseif($rank == "Silver"){
    echo "<span style='color:silver;'>Silver</span>";
}
elseif($rank == "Gold"){
    echo "<span style='color:gold;'>Gold</span>";
}
elseif($rank == "Platinum"){
    echo "<span style='color:#00ffff;'>Platinum</span>";
}
elseif($rank == "Diamond"){
    echo "<span style='color:#4dd0e1;'>Diamond</span>";
}
elseif($rank == "Ascendant"){
    echo "<span style='color:#66ff66;'>Ascendant</span>";
}
elseif($rank == "Immortal"){
    echo "<span style='color:#ff4da6;'>Immortal</span>";
}
elseif($rank == "Radiant"){
    echo "<span style='color:#ff4655;font-weight:bold;'>Radiant 🔥</span>";
}
else{
    echo $rank;
}

?>
</td>

<td>
<div class="win-bar">
    <div class="win-fill" style="width:<?php echo $row['win_rate']; ?>%">
        <?php echo $row['win_rate']; ?>%
    </div>
</div>

</td>

<td>
<?php
if($row['rank']=="Radiant"){
echo "<span style='color:#00ff9d;font-weight:bold;'>● Pro Player</span>";
}else{
echo "<span style='color:white;'>● Normal Player</span>";
}
?>
</td>
<td><?php echo $row['agent']; ?></td>
<td><?php echo $row['region']; ?></td>
<td><?php echo $row['matches']; ?></td>
<td><?php echo $row['kills']; ?></td>

<td>
<?php
if($row['matches'] > 0){
    echo number_format($row['kills'] / $row['matches'],2);
}else{
    echo "0";
}
?>
</td>

<td><?php echo $row['headshot_rate']; ?>%</td>

<td>
<a href="edit.php?id=<?php echo $row['ID']; ?>">✏ Edit</a>
|
<a href="delete.php?id=<?php echo $row['ID']; ?>">🗑 Delete</a>
</td>

</tr>

<?php } ?>

</table>