<?php
session_start();
include("db.php");

if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin')
{
    header("Location: loginphp.php");
    exit();
}

$query = mysqli_query($conn, "SELECT * FROM users WHERE role='user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Users - FurniSmart Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f1ed;
            color: #333;
        }

        .container {
            width: 90%;
            margin: 40px auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            color: #5d4037;
        }

        .back-btn {
            text-decoration: none;
            background: #6d4c41;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
        }

        .back-btn:hover {
            background: #4e342e;
        }

        .table-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #6d4c41;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f8f5f2;
        }

        .role {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: bold;
        }

        .no-users {
            text-align: center;
            padding: 30px;
            color: #888;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Registered Users</h1>
            <p>FurniSmart User Management</p>
        </div>
        <a href="adminsamp.php" class="back-btn">
            ← Back to Dashboard
        </a>
</div>
    <div class="table-box">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
            </tr>
            <?php
            if(mysqli_num_rows($query) > 0)
            {
                while($row = mysqli_fetch_assoc($query))
                {
            ?>
            <tr>
                <td>
                    <?php echo $row['id']; ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['fullname']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['email']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['phone']); ?>
                </td>
                <td>
                    <span class="role">
                        <?php echo htmlspecialchars($row['role']); ?>
                    </span>
                </td>
            </tr>
            <?php
                }
            }
            else
            {
            ?>
            <tr>
                <td colspan="5" class="no-users">
                    No registered users found.
                </td>
            </tr>
            <?php
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>