<?php
require("includes/common.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied | Authentication Failed</title>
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
            border: 2px solid #dc3545; 
            box-shadow: 0 0 20px rgba(220, 53, 69, 0.5); 
            max-width: 500px; 
            text-align: center; 
        }

        h1 { 
            font-weight: bold; 
            letter-spacing: 4px; 
            text-shadow: 0 0 10px #dc3545; 
            animation: blink 1s infinite; 
            color: #dc3545; 
            font-size: 3rem;
        }

        @keyframes blink { 
            0%, 100% { opacity: 1; } 
            50% { opacity: 0.4; } 
        }

        .btn-entry { 
            background: transparent; 
            color: #dc3545; 
            border: 2px solid #dc3545; 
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
            background: #dc3545; 
            color: #fff; 
            box-shadow: 0 0 15px #dc3545; 
        }
        
        .text-white { color: #ffffff !important; }
        hr { border-color: #dc3545; opacity: 1; }
    </style>
</head>
<body>

<audio id="deniedAudio">
    <source src="accessdenied.wav" type="audio/wav">
</audio>

<div class="container">
    <h1>ACCESS DENIED</h1>
    <hr>
    <h3 class="text-white mb-4">AUTHENTICATION FAILED</h3>
    
    <button onclick="playAndRedirect()" class="btn-entry">RETRY</button>
</div>

<script>
    function playAndRedirect() {
        var audio = document.getElementById("deniedAudio");
        
        // Play the sound
        audio.play(); 
        
        // Wait for 1.2 seconds so the user hears the sound before redirecting
        setTimeout(function() {
            window.location.href = "index.php";
        }, 1200);
    }

    // Try to autoplay on load (will only work if browser settings allow it)
    window.onload = function() {
        var audio = document.getElementById("deniedAudio");
        audio.play().catch(function(error) {
            console.log("Autoplay blocked. Sound will play when Retry is clicked.");
        });
    }
</script>

</body>
</html>