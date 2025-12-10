<?php
// Starter session til håndtering af login-status
session_start();

// Kører kun når loginformularen er sendt
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Henter brugernavn og password fra formularen
    $user = $_POST["username"];
    $pass = $_POST["password"];

    // Simpelt login-tjek med faste værdier
    if ($user === "guest" && $pass === "1234") {

        // Markerer brugeren som logget ind
        $_SESSION["loggedin"] = true;

        // Sender brugeren videre til næste side
        header("Location: contact.php");
        exit;

    } else {
        // Fejllogin → send til fejlbesked
        header("Location: error.php");
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <title>Spejter Sport - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Spejter Sport</h1>
    <div class="login-box">
        <form method="POST">
            <label>Brugernavn:</label><br>
            <input type="text" name="username" required><br><br>

            <label>Password:</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>