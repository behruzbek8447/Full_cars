<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $model = $_POST['model'];
    $number = $_POST['number'];
    $seriya = $_POST['seriya'];

    
    $sql1 = "INSERT INTO drivers (fullname) VALUES ('$fullname')";
    $conn->query($sql1);
    $driver_id = $conn->insert_id;

    
    $sql2 = "INSERT INTO cars (model, number, driver_id) VALUES ('$model', '$number', $driver_id)";
    $conn->query($sql2);
    $car_id = $conn->insert_id;

    $sql3 = "INSERT INTO passports (seriya, car_id) VALUES ('$seriya', $car_id)";
    $conn->query($sql3);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New</title>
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
        .crud-form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 500px;
            margin: 20px auto;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn {
            background: #3498db;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background: #2980b9;
        }
        .btn-secondary {
            background: #95a5a6;
            margin-left: 10px;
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
        <h2>Create New Entry</h2>
        <form class="crud-form" action="" method="POST">
            <div class="form-group">
                <label for="fullname">Driver Fullname:</label>
                <input type="text" id="fullname" name="fullname" required>
            </div>
            <div class="form-group">
                <label for="model">Car Model:</label>
                <input type="text" id="model" name="model" required>
            </div>
            <div class="form-group">
                <label for="number">Car Number:</label>
                <input type="text" id="number" name="number" required>
            </div>
            <div class="form-group">
                <label for="seriya">Passport Seriya:</label>
                <input type="text" id="seriya" name="seriya" required>
            </div>
            <input type="submit" value="Create" class="btn">
            <a href="index.php" class="btn btn-secondary">Back to List</a>
        </form>
    </div>
</body>
</html>