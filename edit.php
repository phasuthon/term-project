<?php
include 'connect.php';

$id = $_GET['id'];

$sql = "SELECT * FROM players WHERE ID=$id";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>

<div class="container">

<h2>แก้ไขข้อมูลผู้เล่น</h2>

<form action="update.php" method="post">

<input type="hidden" name="id" value="<?php echo $row['ID']; ?>">

<label>Name</label>
<input type="text" name="player_name" value="<?php echo $row['player_name']; ?>">

<label>Username</label>
<input type="text" name="username" value="<?php echo $row['username']; ?>">

<label>Rank</label>
<select name="rank">

<option value="Iron" <?php if($row['rank']=="Iron") echo "selected"; ?>>Iron</option>

<option value="Bronze" <?php if($row['rank']=="Bronze") echo "selected"; ?>>Bronze</option>

<option value="Silver" <?php if($row['rank']=="Silver") echo "selected"; ?>>Silver</option>

<option value="Gold" <?php if($row['rank']=="Gold") echo "selected"; ?>>Gold</option>

<option value="Platinum" <?php if($row['rank']=="Platinum") echo "selected"; ?>>Platinum</option>

<option value="Diamond" <?php if($row['rank']=="Diamond") echo "selected"; ?>>Diamond</option>

<option value="Ascendant" <?php if($row['rank']=="Ascendant") echo "selected"; ?>>Ascendant</option>

<option value="Immortal" <?php if($row['rank']=="Immortal") echo "selected"; ?>>Immortal</option>

<option value="Radiant" <?php if($row['rank']=="Radiant") echo "selected"; ?>>Radiant</option>

</select>

<label>Favorite Agent</label>
<select name="favorite_agent">

<option value="Jett" <?php if($row['favorite_agent']=="Jett") echo "selected"; ?>>Jett</option>

<option value="Reyna" <?php if($row['favorite_agent']=="Reyna") echo "selected"; ?>>Reyna</option>

<option value="Sage" <?php if($row['favorite_agent']=="Sage") echo "selected"; ?>>Sage</option>

<option value="Phoenix" <?php if($row['favorite_agent']=="Phoenix") echo "selected"; ?>>Phoenix</option>

<option value="Omen" <?php if($row['favorite_agent']=="Omen") echo "selected"; ?>>Omen</option>

<option value="Sova" <?php if($row['favorite_agent']=="Sova") echo "selected"; ?>>Sova</option>

<option value="Killjoy" <?php if($row['favorite_agent']=="Killjoy") echo "selected"; ?>>Killjoy</option>

<option value="Cypher" <?php if($row['favorite_agent']=="Cypher") echo "selected"; ?>>Cypher</option>

<option value="Raze" <?php if($row['favorite_agent']=="Raze") echo "selected"; ?>>Raze</option>

</select>

<label>Email</label>
<input type="email" name="email" value="<?php echo $row['email']; ?>">

<label>Phone</label>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>">

<label>Gender</label>
<select name="gender">
<option value="Male" <?php if($row['gender']=="Male") echo "selected"; ?>>Male</option>
<option value="Female" <?php if($row['gender']=="Female") echo "selected"; ?>>Female</option>
</select>

<label>Age</label>
<input type="number" name="age" value="<?php echo $row['age']; ?>">

<label>Country</label>
<input type="text" name="country" value="<?php echo $row['country']; ?>">

<label>Win Rate</label>
<input type="number" name="win_rate" value="<?php echo $row['win_rate']; ?>">

<label>Status</label>
<select name="status">

<option value="Pro Player" <?php if($row['status']=="Pro Player") echo "selected"; ?>>
Pro Player
</option>

<option value="Normal Player" <?php if($row['status']=="Normal Player") echo "selected"; ?>>
Normal Player
</option>

<option value="Inactive" <?php if($row['status']=="Inactive") echo "selected"; ?>>
Inactive
</option>
</select>

<label>Play Time (Hours)</label>
<input type="number" name="play_time" value="<?php echo $row['play_time']; ?>">

<label>Join Date</label>
<input type="date" name="join_date" value="<?php echo $row['join_date']; ?>">

<label>Agent</label>
<input type="text" name="agent" value="<?php echo $row['agent']; ?>">

<label>Region</label>
<input type="text" name="region" value="<?php echo $row['region']; ?>">

<label>Matches</label>
<input type="number" name="matches" value="<?php echo $row['matches']; ?>">

<label>Kills</label>
<input type="number" name="kills" value="<?php echo $row['kills']; ?>">

<label>HS Rate</label>
<input type="number" name="headshot_rate" value="<?php echo $row['headshot_rate']; ?>">

<button type="submit">Update</button>
</form>

<style>
body{
background:#0f1923;
font-family:Arial;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
margin:0;
}

.container{
background:#1f2733;
padding:30px;
border-radius:12px;
width:700px;
box-shadow:0 0 20px rgba(0,0,0,0.5);
color:white;
}

h2{
text-align:center;
color:#ff4655;
margin-bottom:20px;
}

label{
display:block;
margin-top:10px;
}

input{
width:100%;
padding:8px;
margin-top:5px;
border-radius:6px;
border:none;
}

button{
margin-top:15px;
width:100%;
padding:10px;
background:#ff4655;
border:none;
border-radius:8px;
color:white;
font-weight:bold;
cursor:pointer;
}

button:hover{
background:#ff2a3c;
}

select{
width:100%;
padding:8px;
margin-top:5px;
border-radius:6px;
border:none;
}

select{
width:100%;
padding:8px;
margin-top:5px;
border-radius:6px;
border:none;
}

body{
    background-image: url("images/45d00d4103c900ef27ac2d99722ec71c.gif");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

form{
display:grid;
grid-template-columns:1fr 1fr;
gap:10px 20px;
}

button{
grid-column:span 2;
}

.container{
max-height:90vh;
overflow-y:auto;
}

</style>
</form>
</div>