<?php
include("db.php");

$result = mysqli_query($conn,"SELECT * FROM feedback ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback</title>

<style>
table{
    width:90%;
    margin:auto;
    border-collapse:collapse;
}
th,td{
    border:1px solid black;
    padding:10px;
    text-align:center;
}
th{
    background:#6c63ff;
    color:white;
}
</style>

</head>
<body>
<a href="adminsamp.php">Back to Dashboard</a>
<h2 align="center">User Feedback</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Feedback</th>
    <th>Rating</th>
    <th>Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>
<tr>
    <td><?php echo $row['feedback_id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo $row['rating'];?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php
}
?>

</table>

</body>
</html>