<?php
session_start();
include 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$sql = "SELECT c.id as car_id, d.fullname, c.model, c.number, p.seriya
        FROM drivers d
        JOIN cars c ON d.id = c.driver_id
        JOIN passports p ON c.id = p.car_id
        ORDER BY d.id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boshqaruv Paneli</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
        }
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
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #3498db;
            color: white;
        }
        .error {
            color: red;
        }
        .btn {
            background: #3498db;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            display: inline-block;
            margin: 2px;
        }
        .btn:hover {
            background: #2980b9;
        }
        .btn-delete {
            background: #e74c3c;
        }
        .btn-delete:hover {
            background: #c0392b;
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
    <h2>📋 Haydovchilar va Mashinalar</h2>
    <a href="create.php" class="btn">Create New</a>

    <?php if ($result->num_rows > 0): ?>
    <table>
        <tr>
            <th>Haydovchi</th>
            <th>Mashina</th>
            <th>Raqam</th>
            <th>Passport</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
            <td><?php echo htmlspecialchars($row['model']); ?></td>
            <td><?php echo htmlspecialchars($row['number']); ?></td>
            <td><?php echo htmlspecialchars($row['seriya']); ?></td>
            <td><a href='update.php?id=<?php echo $row['car_id']; ?>' class='btn'>Update</a> <a href='delete.php?id=<?php echo $row['car_id']; ?>' class='btn btn-delete'>Delete</a></td>
        </tr>
        <?php } ?>

    </table>

    <?php else: ?>
        <p class="error">Ma'lumot topilmadi!</p>
    <?php endif; ?>

</div>

</body>
</html>

<?php $conn->close(); ?>