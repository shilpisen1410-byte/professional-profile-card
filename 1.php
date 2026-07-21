<<?php

// Sister's details
$sisterName = "My Beautiful Sister";
$birthdayMessage = "Wishing you a birthday filled with happiness, love, laughter, and all the beautiful moments you deserve.";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Happy Birthday <?php echo $sisterName; ?></title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="birthday-card">

        <!-- Decorative Elements -->
        <div class="balloon balloon-one">🎈</div>
        <div class="balloon balloon-two">🎈</div>
        <div class="balloon balloon-three">🎈</div>

        <div class="sparkle sparkle-one">✨</div>
        <div class="sparkle sparkle-two">✨</div>

        <!-- Birthday Content -->
        <div class="card-content">

            <p class="small-title">🎉 A Special Day For A Special Person 🎉</p>

            <h1>Happy Birthday</h1>

            <h2>
                <?php echo $Akansha; ?> 💖
            </h2>

            <!-- Sister's Photo -->
            <div class="photo-container">
                <img src="blob:https://web.whatsapp.com/79ff586d-61d9-4dbd-8f6c-2996845fa5da" alt="My Sister's Photo">
            </div>

            <p class="message">
                <?php echo $birthdayMessage; ?>
            </p>

            <div class="wish-box">
                🌸 Keep smiling, keep shining, and keep being the amazing person you are! 🌸
            </div>

            <p class="love-message">
                With lots of love ❤️
            </p>

            <button onclick="showMessage()">
                🎁 Open Your Surprise
            </button>

            <p id="surprise-message"></p>

        </div>

    </div>

    <script>

        function showMessage() {

            document.getElementById("surprise-message").innerHTML =
                "You are not just my sister, you are my best friend and my biggest blessing! 💕🎂✨";

        }

    </script>

</body>

</html>