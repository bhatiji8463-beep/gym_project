<?php
session_start();

/* ===============================
   LOGIN CHECK
=============================== */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/* ===============================
   DATABASE CONNECTION
=============================== */
$conn = mysqli_connect("localhost", "root", "", "gym");
if (!$conn) {
    die("Database connection failed");
}

$user_id = $_SESSION['user_id'];

/* ===============================
   FETCH USER + MEMBERSHIP DATA
=============================== */
$sql = "
SELECT 
    user.name,
    user.email,
    
    memberships.membership_type,
    memberships.start_date,
    
    memberships.fees
FROM user
INNER JOIN memberships ON memberships.user_id = user.id
WHERE user.id = '$user_id'
";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>

    <style>
        body{
            margin:0;
            font-family: Arial, Helvetica, sans-serif;
            background:#f2f2f2;
        }

        /* NAVBAR */
        .navbar{
            background:#111;
            padding:15px;
            text-align:center;
        }
        .navbar a{
            color:#fff;
            text-decoration:none;
            margin:0 20px;
            font-weight:bold;
        }
        .navbar a:hover{
            color:#ff4d4d;
        }

        /* PROFILE CARD */
        .profile-card{
            background:#fff;
            width:400px;
            margin:40px auto;
            padding:25px;
            border-radius:10px;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }

        .profile-card h2{
            text-align:center;
            margin-bottom:25px;
        }

        .row{
            display:flex;
            justify-content:space-between;
            margin-bottom:15px;
            border-bottom:1px solid #eee;
            padding-bottom:5px;
        }

        .label{
            font-weight:bold;
            color:#555;
        }

        .value{
            color:#222;
        }

        @media(max-width:500px){
            .profile-card{
                width:90%;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php">Home</a>
    <a href=
