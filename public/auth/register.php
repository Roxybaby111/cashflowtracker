<?php
require_once "../../config/db.php";


$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];


    if (empty($name) || empty($email) || empty($password)) {
        $message = "All fileds are required to fill";
    }else {
        $hashedpassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO  users (name, email, password) values (?, ?, ?)");
        try{
            $stmt -> execute ([$name, $email, $hashedpassword]);
            $message = "You have successful registered!!!";
        
        } catch (pDOException $e) {
            $message = "Email already exists!!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

    <h2>Register</h2>
    <p><?= $message ?></p>
    <form method="post">
        <input type="text" name="name" placeholder="full name"><br><br>
        <input type="email" name="email" placeholder="email"><br><br>
        <input type="password" name="password" placeholder="password"><br><br>
        <button type="submit">Register</button>
    </form>

    
</body>
</html>