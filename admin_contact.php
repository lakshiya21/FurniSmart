<?php
include("db.php");

$result = mysqli_query($conn,"SELECT * FROM contact ORDER BY contact_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Messages</title>
<style>
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    border:1px solid #000;
    padding:10px;
    text-align:center;
}
th{
    background:#8B4513;
    color:white;
}
</style>
</head>
<body>
<a href="adminsamp.php">BACK TO DASHBOARD</a>
<h2>Contact Messages</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Subject</th>
<th>Message</th>
<th>Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>
<tr>
<td><?php echo $row['contact_id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['message']; ?></td>
<td><?php echo $row['created_at']; ?></td>
</tr>
<?php
}
?>
</table>
</body>
</html>