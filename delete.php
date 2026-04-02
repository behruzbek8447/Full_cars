<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

if (isset($_POST['confirm'])) {
    $sql = "SELECT driver_id FROM cars WHERE id = $id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $driver_id = $row['driver_id'];

    $conn->query("DELETE FROM passports WHERE car_id = $id");
    $conn->query("DELETE FROM cars WHERE id = $id");
    $conn->query("DELETE FROM drivers WHERE id = $driver_id");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Entry</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .navbar {
            display: flex;
            justify-content: space-between;
            background: #2c3e50;
            color: white;
            padding: 15px;
        }
        .container {
            width: 80%;
            margin: 20px auto;
        }
        .delete-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 500px;
            margin: 20px auto;
            text-align: center;
        }
        .btn {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }
        .btn:hover {
            background: #c0392b;
        }
        .btn-secondary {
            background: #95a5a6;
        }
        .btn-secondary:hover {
            background: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>🚗 Admin Panel</h2>
        <div>
            👤 <?php echo htmlspecialchars($_SESSION['username']); ?> |
            <a href="logout.php" style="color:white;">Chiqish</a>
        </div>
    </div>

    <div class="container">
        <h2>Delete Entry</h2>
        <div class="delete-card">
            <p>Are you sure you want to delete this entry?</p>
            <form action="" method="POST">
                <input type="submit" name="confirm" value="Yes, Delete" class="btn">
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>