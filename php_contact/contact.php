<?php
// Tjekker login-status via session og sender til index ved fejl
session_start();
if (!isset($_SESSION["loggedin"])) {
    header("Location: index.php");
    exit;
}

// Variabler til senere brug
$filename = "messages.txt";
$message = "";
$allMessages = "";

// Håndtering af formularens forskellige inputs
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Gemmer en ny besked
    if (isset($_POST["save"])) {
        
        // Felttjek: alle skal være udfyldt
        if (empty($_POST["name"]) || empty($_POST["email"]) ||
            empty($_POST["message"]) || empty($_POST["address"]) || 
            empty($_POST["phone"])) {
            
            $message = "Alle felter skal udfyldes!";
            
        } else {
            // Opbygger tekst der skal skrives til fil
            $entry = date("l jS \of F Y h:i:s A") . "\n \n";
            $entry .= "Navn: " . htmlspecialchars($_POST["name"]) . "\n";
            $entry .= "E-mail: " . htmlspecialchars($_POST["email"]) . "\n";
            $entry .= "Adresse: " . htmlspecialchars($_POST["address"]) . "\n";
            $entry .= "Tel.: " . htmlspecialchars($_POST["phone"]) . "\n \n";
            $entry .= "Besked: " . htmlspecialchars($_POST["message"]) . "\n";
            $entry .= "-----------------------------------------\n";

            // Tilføjer beskeden til tekstfilen
            file_put_contents($filename, $entry, FILE_APPEND);
            $message = "Data added!";
        }
    
    // Sletter alle beskeder
    } elseif (isset($_POST["delete"])) {
        file_put_contents($filename, "");
        $message = "Data deleted!";
        
    // Læser beskeder
    } elseif (isset($_POST["read"])) {
        $message = "Data loaded!";
        
        // Hvis ingen fil findes eller filen er tom, udskriv besked
        if (!file_exists($filename) || filesize($filename) === 0) {
            $allMessages = "Ingen beskeder gemt endnu.";
        } else {
            // Konverterer linjeskift til <br> og gemmer txt-fil til variablen
            $allMessages = nl2br(file_get_contents($filename));
        }
        
    // Logger brugeren ud
    } elseif (isset($_POST["logout"])) {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <title>Kontaktinformation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Kontaktinformation</h1>
    <form method="POST">
        <label>Navn:</label><br>
        <input type="text" name="name"><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email"><br><br>

        <label>Adresse:</label><br>
        <input type="text" name="address"><br><br>

        <label>Telefon:</label><br>
        <input type="text" name="phone"><br><br>

        <label>Besked:</label><br>
        <textarea name="message" rows="4" cols="40"></textarea><br><br>
        
        <div class="buttons">
            <button type="submit" name="save">Save</button>
            <button type="reset">Reset</button>
            <button type="submit" name="delete">Delete all messages</button>
            <button type="submit" name="read">Read all messages</button>
            <button type="submit" name="logout">Logout</button>
        </div>
    </form>

    <p class="info"><?= $message ?></p>

    <hr>
    <h2>Aflæste beskeder</h2>
    <div class="messages">
        <?= $allMessages ?>
    </div>
</body>
</html>
