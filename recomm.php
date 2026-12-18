<!DOCTYPE html>
<html>
<head>
<title>Recommendation</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 align="center">Furniture Recommendation</h1>

<form action="recommend_result.php" method="post">

<label>Room Type</label>
<select name="room_type">
<option>Living Room</option>
<option>Bedroom</option>
<option>Dining Room</option>
<option>Office</option>
</select>

<br><br>

<label>Room Size</label>
<input type="text" name="room_size">

<br><br>

<label>Budget</label>
<input type="number" name="budget">

<br><br>

<input type="submit" value="Recommend">

</form>

</body>
</html>