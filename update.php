<?php

require_once 'config.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM student_athletes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$athlete = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $sport = $_POST['sport'];
    $age = $_POST['age'];

    $stmt = $conn->prepare("UPDATE student_athletes SET name=?, sport=?, age=? WHERE id=?");
    $stmt->bind_param("ssii", $name, $sport, $age, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Athlete</title>
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #e0eafc 0%, #cfdef3 100%);
        }
        .center-form {
            max-width: 400px;
            margin: 80px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 30px 25px;
            text-align: center;
        }
        h1 {
            color: #2d3e50;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin: 12px 0 6px;
            color: #333;
            text-align: left;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn, .btn-back {
            display: inline-block;
            background: #3498db;
            color: #fff;
            padding: 8px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            margin: 6px 2px;
            border: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn:hover, .btn-back:hover {
            background: #217dbb;
        }
        .btn-back {
            background: #aaa;
        }
    </style>
</head>
<body>
    <div class="center-form">
        <h1>Edit Athlete</h1>
        <form method="post">
            <label>Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($athlete['name']) ?>" required>
            <label>Sport:</label>
            <input type="text" name="sport" value="<?= htmlspecialchars($athlete['sport']) ?>" required>
            <label>Age:</label>
            <input type="number" name="age" value="<?= htmlspecialchars($athlete['age']) ?>" required>
            <button type="submit" class="btn">Update</button>
        </form>
        <a href="index.php" class="btn-back">Back</a>
    </div>
</body>
</html>