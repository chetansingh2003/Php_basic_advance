<?php
// If needed, you can write PHP logic here
// Example: session start
// echo "<h1>Welcome to Home Page!</h1>";
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>

    <style>
        /* body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            overflow: hidden;
        } */

        .container {
            text-align: center;
            color: white;
            opacity: 0;
            transform: translateY(30px);
            transition: 1s ease;
        }

        .container.show {
            opacity: 1;
            transform: translateY(0px);
        }

        h1 {
            font-size: 55px;
            margin-bottom: 10px;
            letter-spacing: 2px;
            animation: glow 2s infinite ease-in-out;
        }

        @keyframes glow {
            0%, 100% { text-shadow: 0 0 10px white; }
            50% { text-shadow: 0 0 25px white; }
        }

        p {
            font-size: 20px;
            margin-bottom: 25px;
        }

        .btn {
            font-size: 18px;
            padding: 12px 30px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            background: white;
            color: #2575fc;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #ddd;
            transform: scale(1.05);
        }

        .wave {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 150px;
            background: url('testimonials.jpg');
            background-size: cover;
            animation: wave 6s infinite linear;
        }

        @keyframes wave {
            0%   { background-position-x: 0px; }
            100% { background-position-x: 1000px; }
        }
    </style>
</head>
<body>

    

    <div class="wave">
        <div class="container" id="welcomeBox">
        <h1>Welcome!</h1>
        <p>Your journey starts here. Let's begin together!</p>
        <button class="btn" onclick="startPage()">Get Started</button>
    </div>
    </div>

    <script>
        // Fade-in animation
        window.onload = () => {
            document.getElementById("welcomeBox").classList.add("show");
        };

        // Button Action
        function startPage() {
            alert("Welcome to our website!");
            // You can redirect like this ↓
            // window.location.href = "home.html";
        }
    </script>

</body>
</html>

