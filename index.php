<?php


require_once 'config.php';

$result = $conn->query("SELECT * FROM student_athletes");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Athletes</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #e0eafc 0%, #cfdef3 100%);
        }
        .center-container {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 40px 30px;
        }
        h1 {
            color: #2d3e50;
            margin-bottom: 20px;
            text-align: center;
        }
        .btn {
            display: inline-block;
            background: #3498db;
            color: #fff;
            padding: 8px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            margin: 2px;
            transition: background 0.2s;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #217dbb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }
        th {
            background: #f0f4f8;
            color: #2d3e50;
        }
    </style>
</head>
<body>
    <div class="center-container">
        <h1>Student Athletes List</h1>
        <a href="create.php" class="btn">Add New Athlete</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Sport</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['sport']) ?></td>
                <td><?= htmlspecialchars($row['age']) ?></td>
                <td>
                    <a href="update.php?id=<?= $row['id'] ?>" class="btn">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn" onclick="return confirm('Delete this record?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>