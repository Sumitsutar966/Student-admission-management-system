<?php
session_start();
include 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Check if username already exists
    $check = $conn->prepare("SELECT id FROM admin WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "❌ Username already exists";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashedPassword);

        if ($stmt->execute()) {
            $message = "✅ Admin created successfully";
        } else {
            $message = "❌ Error creating admin: " . $stmt->error;
        }

        $stmt->close();
    }

    $check->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create Admin</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}

body{
    background:#f5f7fa;
}

.container{
    width:450px;
    margin:80px auto;
    background:#fff;
    padding:30px 40px;
    border-radius:10px;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#2874f0;
    margin-bottom:25px;
}

label{
    font-weight:bold;
    display:block;
    margin-bottom:5px;
}

input{
    width:100%;
    height:40px;
    padding:0 10px;
    margin-bottom:20px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:12px;
    background:#2874f0;
    color:#fff;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#1a4ed8;
}

.message{
    text-align:center;
    margin-bottom:15px;
    font-weight:bold;
}
.success{color:green;}
.error{color:red;}
</style>
</head>

<body>

<div class="container">
    <h2>Create New Admin</h2>

    <?php if($message): ?>
        <div class="message <?= strpos($message,'✅') !== false ? 'success' : 'error' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Create Admin</button>
    </form>
</div>

</body>
</html>
