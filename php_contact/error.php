<?php
// Automatisk redirect tilbage til login efter 5 sekunder
header("Refresh:5; url=index.php");
?>

<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <title>Forkert login</title>
    <link rel="stylesheet" href="style.css">
    <script>
        // Starter countdown fra 5 sekunder
        let seconds = 5;

        function countdown() {
            // Finder HTML-elementet hvor tallet skal vises
            const counter = document.getElementById("counter");

            // Hvis der stadig er sekunder tilbage
            if (seconds > 0) {
                // Opdaterer tallet på skærmen
                counter.textContent = seconds;
                // Trækker ét sekund fra variablen
                seconds--;
                // Kører funktionen igen efter 1 sekund (1000 ms)
                setTimeout(countdown, 1000);
            } else {
                // Hvis tiden er gået → vis "0" som slutpunkt
                counter.textContent = "0";
            }
        }

        // Starter countdown når siden indlæses
        window.onload = countdown;
    </script>
</head>
<body>
    <h1>Forkert brugernavn eller password!</h1>
    <p>Du bliver returneret til login-siden om <span id="counter">5</span> sekunder...</p>
</body>
</html>
