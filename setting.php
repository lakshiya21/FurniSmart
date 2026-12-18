<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login1.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Settings</title>
    <style>
body{
    background:#f4f4f4;
    color:black;
    transition:0.3s;
    margin:0;
    font-family:Arial,sans-serif;
}
        }

body.dark{
    background:#1b1b1b;
    color:white;
}

.container.dark{
    background:#2c2c2c;
}

/* Toggle Switch */
.switch{
    position:relative;
    display:inline-block;
    width:60px;
    height:34px;
}

.switch input{
    display:none;
}

.slider{
    position:absolute;
    cursor:pointer;
    top:0;
    left:0;
    right:0;
    bottom:0;
    background:#ccc;
    border-radius:34px;
    transition:.4s;
}

.slider:before{
    position:absolute;
    content:"";
    height:26px;
    width:26px;
    left:4px;
    bottom:4px;
    background:white;
    border-radius:50%;
    transition:.4s;
}

input:checked + .slider{
    background:#2196F3;
}

input:checked + .slider:before{
    transform:translateX(26px);
}
        .container{
            width:80%;
            margin:40px auto;
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.2);
        }

        h2{
            color:#333;
        }

        .option{
            padding:15px;
            margin:15px 0;
            background:#f7f7f7;
            border-radius:8px;
            cursor:pointer;
        }

        .option:hover{
            background:#e6e6e6;
        }

        a{
            text-decoration:none;
            color:black;
        }

        .back{
            display:inline-block;
            margin-top:20px;
            padding:10px 20px;
            background:#1e3a8a;
            color:white;
            border-radius:5px;
        }
    </style>
</head>

<body>

<div class="container">

<h2>Settings</h2>

<div class="option"><a href="profile.php">👤 Edit Profile</a></div>
<div class="option">🔒 Change Password</div>
<div class="option">🌙 <h3>Dark Mode</h3>

<label class="switch">
    <input type="checkbox" id="darkToggle">
    <span class="slider"></span>
</label></div>
<div class="option">🔔 Notifications</div>

<a href="dash.php" class="back">← Back to Home</a>

</div>
<script>
const toggle = document.getElementById("darkToggle");
const container = document.querySelector(".container");
if(localStorage.getItem("theme") === "dark"){
    document.body.classList.add("dark");
    container.classList.add("dark");
    toggle.checked = true;
}

toggle.addEventListener("change", function(){

    document.body.classList.toggle("dark");
    container.classList.toggle("dark");

    if(toggle.checked){
        localStorage.setItem("theme","dark");
    }else{
        localStorage.setItem("theme","light");
    }

});
</script>

</body>
</html>
</body>
</html>