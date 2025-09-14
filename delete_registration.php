<head>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff3f3;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #d32f2f;
        }
        .confirm-box {
            max-width: 400px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        button {
            padding: 10px 16px;
            margin: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .delete-btn {
            background: #f44336;
            color: white;
        }
        .cancel-btn {
            background: #9e9e9e;
            color: white;
        }
    </style>
</head>
<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header('Location: list_registration.php');
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare('DELETE FROM Registration WHERE registration_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();

header('Location: list_registration.php');
exit();
?>