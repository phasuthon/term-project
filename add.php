<div class="container">

<h2>เพิ่มผู้เล่น</h2>

<form action="insert.php" method="post">

Name : <input type="text" name="player_name"><br><br>
Username : <input type="text" name="username"><br><br>
Password : <input type="password" name="password"><br><br>
Email : <input type="text" name="email"><br><br>
Phone : <input type="text" name="phone"><br><br>
Gender : <input type="text" name="gender"><br><br>
Age : <input type="number" name="age"><br><br>
Country : <input type="text" name="country"><br><br>
<label>Agent</label>
<input type="text" name="agent">

<label>Region</label>
<input type="text" name="region">

<label>Matches</label>
<input type="number" name="matches">

<label>Kills</label>
<input type="number" name="kills">

<label>Headshot Rate</label>
<input type="number" name="headshot_rate">
Favorite Agent :
<select name="favorite_agent">
<option value="Jett">Jett</option>
<option value="Reyna">Reyna</option>
<option value="Sage">Sage</option>
<option value="Phoenix">Phoenix</option>
<option value="Sova">Sova</option>
<option value="Raze">Raze</option>
<option value="Omen">Omen</option>
</select><br><br>
Rank :
<select name="rank">
<option>Iron</option>
<option>Bronze</option>
<option>Silver</option>
<option>Gold</option>
<option>Platinum</option>
<option>Diamond</option>
<option>Ascendant</option>
<option>Immortal</option>
<option>Radiant</option>
</select><br><br>
Win Rate : <input type="number" name="win_rate"><br><br>
Play Time : <input type="number" name="play_time"><br><br>
Join Date : <input type="date" name="join_date"><br><br>
Status :
<select name="status">
<option>Active</option>
<option>Inactive</option>
<option>Banned</option>
</select><br><br>

<input type="submit" value="Save">

</form>

</div>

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
    width:420px;
    border-radius:12px;
    box-shadow:0 0 20px rgba(0,0,0,0.5);
    color:white;

    max-height:90vh;
    overflow-y:auto;
}

h2{
    text-align:center;
    color:#ff4655;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:none;
    border-radius:6px;
}

button{
    width:100%;
    padding:12px;
    background:#ff4655;
    border:none;
    border-radius:6px;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#ff2a3c;
}

label{
    font-size:14px;
}

input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:none;
    border-radius:6px;
}

button{
    width:100%;
    padding:12px;
    background:#ff4655;
    border:none;
    border-radius:6px;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#ff2a3c;
}

select{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:6px;
    border:none;
}

body{
    background-image: url("images/60aa6068bf1a7d43e7ca06b489ca9614.gif");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

</style>