<?php
require("includes/common.php");

if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}

$redirectPage = ($_SESSION['role'] === 'admin') ? "admin_dashboard.php" : "officer_dashboard.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Granted | Security Portal</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <style>
        body { 
            background-color: #0d1117; 
            font-family: 'Courier New', monospace; 
            overflow: hidden; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            margin: 0; 
        }
        
        .container { 
            background: rgba(0, 0, 0, 0.6); 
            padding: 50px; 
            border-radius: 10px; 
            border: 2px solid #28a745; 
            box-shadow: 0 0 20px rgba(40, 167, 69, 0.5); 
            max-width: 500px; 
            text-align: center; 
        }

        h1 { 
            font-weight: bold; 
            letter-spacing: 4px; 
            text-shadow: 0 0 10px #28a745; 
            animation: blink 1s infinite; 
            color: #28a745; 
            font-size: 3rem;
        }

        @keyframes blink { 
            0%, 100% { opacity: 1; } 
            50% { opacity: 0.4; } 
        }

        .btn-entry { 
            background: transparent; 
            color: #28a745; 
            border: 2px solid #28a745; 
            padding: 10px 40px; 
            font-size: 1.5rem; 
            transition: 0.3s; 
            text-decoration: none; 
            display: inline-block; 
            margin-top: 20px; 
            cursor: pointer; 
            font-weight: bold;
        }

        .btn-entry:hover { 
            background: #28a745; 
            color: #fff; 
            box-shadow: 0 0 15px #28a745; 
        }
        
        .text-white { color: #ffffff !important; }
        hr { border-color: #28a745; opacity: 1; }
    </style>
</head>
<body>

<audio id="myAudio">
    <source src="accessgranted.wav" type="audio/wav">
</audio>

<div class="container">
    <h1>ACCESS GRANTED</h1>
    <hr>
    <h3 class="text-white mb-4">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h3>
    
    <button onclick="playAndRedirect()" class="btn-entry">ENTRY</button>
</div>

<script>
    function playAndRedirect() {
        var audio = document.getElementById("myAudio");
        
        // Play audio
        audio.play(); 
        
        // Redirect after a short delay so the user hears the sound
        setTimeout(function() {
            window.location.href = "<?php echo $redirectPage; ?>";
        }, 1200);
    }

    // Attempt to play immediately (Works if user has interacted with previous login page)
    window.onload = function() {
        var audio = document.getElementById("myAudio");
        audio.play().catch(function(error) {
            console.log("Autoplay prevented. Audio will play on button click.");
        });
    }
</script>

</body>
</html>