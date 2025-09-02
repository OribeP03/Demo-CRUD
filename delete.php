<?php


require_once 'config.php';

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM student_athletes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Athlete</title>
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
        .btn-back {
            display: inline-block;
            background: #aaa;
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
        .btn-back:hover {
            background: #888;
        }
    </style>
</head>
<body>
    <div class="center-form">
        <h1>Athlete Deleted</h1>
        <p>The athlete record has been deleted.</p>
        <a href="index.php" class="btn-back">Back to List</a>
    </div>
</body>
</html>